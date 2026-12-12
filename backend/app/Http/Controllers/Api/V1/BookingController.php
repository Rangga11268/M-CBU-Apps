<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::with(['schedule.route', 'schedule.bus', 'seats', 'pickupStop', 'dropoffStop'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['data' => $bookings]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'pickup_stop_id' => ['required', 'integer', 'exists:route_stops,id'],
            'dropoff_stop_id' => ['required', 'integer', 'exists:route_stops,id'],
            'payment_method' => ['nullable', 'string', 'in:qris,va_bca,va_mandiri,va_bri'],
            'promo_code' => ['nullable', 'string', 'max:30'],
            'seats' => ['required', 'array', 'min:1', 'max:4'],
            'seats.*.seat_number' => ['required', 'string', 'max:10'],
            'seats.*.passenger_name' => ['required', 'string', 'max:120'],
            'seats.*.passenger_phone' => ['required', 'string', 'max:25'],
            'seats.*.passenger_gender' => ['nullable', 'string', 'in:L,P'],
        ]);

        $seatNumbers = collect($validated['seats'])->pluck('seat_number')->unique()->values();
        if ($seatNumbers->count() !== count($validated['seats'])) {
            return response()->json(['message' => 'Nomor kursi tidak boleh duplikat.'], 422);
        }

        return DB::transaction(function () use ($request, $validated, $seatNumbers) {
            $schedule = Schedule::with('bus')->where('id', $validated['schedule_id'])->lockForUpdate()->firstOrFail();

            if ($schedule->departure_at->isPast() || $schedule->status !== 'scheduled') {
                return response()->json([
                    'message' => 'Bus sudah berangkat atau jadwal tidak tersedia.',
                ], 422);
            }

            $alreadyTaken = BookingSeat::where('schedule_id', $schedule->id)
                ->whereIn('seat_number', $seatNumbers)
                ->whereHas('booking', function ($q) {
                    $q->whereIn('status', ['paid', 'checked_in'])
                        ->orWhere(fn ($p) => $p->where('status', 'pending_payment')->where('locked_until', '>', now()));
                })
                ->pluck('seat_number');

            if ($alreadyTaken->isNotEmpty()) {
                return response()->json([
                    'message' => 'Kursi sudah dipesan atau sedang dikunci: ' . $alreadyTaken->implode(', '),
                ], 409);
            }

            $baseAmount = $schedule->price * count($validated['seats']);
            $discountAmount = 0;
            if (! empty($validated['promo_code'])) {
                $promo = Promo::where('code', strtoupper(trim($validated['promo_code'])))
                    ->where('is_active', true)
                    ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->first();
                if ($promo) {
                    $discountAmount = (int) round($baseAmount * ($promo->discount_percent / 100));
                }
            }
            $totalAmount = max(0, $baseAmount - $discountAmount);
            $bookingCode = 'CBU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $request->user()->id,
                'schedule_id' => $schedule->id,
                'pickup_stop_id' => $validated['pickup_stop_id'],
                'dropoff_stop_id' => $validated['dropoff_stop_id'],
                'total_amount' => $totalAmount,
                'status' => 'pending_payment',
                'locked_until' => now()->addMinutes(15),
                'qr_token' => hash('sha256', $bookingCode . '|' . Str::uuid()),
            ]);

            foreach ($validated['seats'] as $seat) {
                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'schedule_id' => $schedule->id,
                    'seat_number' => $seat['seat_number'],
                    'passenger_name' => $seat['passenger_name'],
                    'passenger_phone' => $seat['passenger_phone'],
                    'passenger_gender' => $seat['passenger_gender'] ?? 'L',
                ]);
            }

            Payment::create([
                'booking_id' => $booking->id,
                'gateway_reference' => 'SIM-' . strtoupper(Str::random(8)),
                'payment_method' => $validated['payment_method'] ?? 'qris',
                'amount' => $totalAmount,
                'status' => 'pending',
            ]);

            return response()->json([
                'message' => 'Kursi berhasil dikunci selama 15 menit.',
                'data' => $booking->load(['seats', 'payment', 'schedule.route', 'schedule.bus', 'pickupStop', 'dropoffStop']),
            ], 201);
        });
    }

    public function show(Request $request, string $bookingCode): JsonResponse
    {
        $booking = Booking::with(['seats', 'payment', 'schedule.route', 'schedule.bus', 'pickupStop', 'dropoffStop'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return response()->json(['data' => $booking]);
    }

    public function simulatePay(Request $request, string $bookingCode): JsonResponse
    {
        $booking = Booking::with('payment')
            ->where('booking_code', $bookingCode)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($booking->status === 'paid' || $booking->status === 'checked_in') {
            return response()->json(['message' => 'Tiket sudah lunas.', 'data' => $booking]);
        }

        if ($booking->status !== 'pending_payment' || ($booking->locked_until && $booking->locked_until->isPast())) {
            $booking->update(['status' => 'expired']);
            return response()->json(['message' => 'Waktu pembayaran telah habis (expired).'], 422);
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'paid']);
            $booking->payment?->update([
                'status' => 'settlement',
                'paid_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Pembayaran simulasi berhasil. E-Tiket siap digunakan.',
            'data' => $booking->fresh(['seats', 'payment', 'schedule.route', 'schedule.bus', 'pickupStop', 'dropoffStop']),
        ]);
    }
}
