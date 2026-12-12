<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BookingSeat;
use App\Models\Promo;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function cities(): JsonResponse
    {
        $origins = Route::where('is_active', true)->distinct()->pluck('origin_city');
        $destinations = Route::where('is_active', true)->distinct()->pluck('destination_city');

        return response()->json([
            'origins' => $origins->sort()->values(),
            'destinations' => $destinations->sort()->values(),
        ]);
    }

    public function promos(): JsonResponse
    {
        $promos = Promo::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->latest()
            ->get();

        return response()->json(['data' => $promos]);
    }

    public function stops(): JsonResponse
    {
        $stops = \App\Models\RouteStop::with('route:id,origin_city,destination_city,is_active')
            ->whereHas('route', fn ($q) => $q->where('is_active', true))
            ->orderBy('stop_name')
            ->get()
            ->unique('stop_name')
            ->values()
            ->map(fn ($s) => [
                'id' => $s->id,
                'stop_name' => $s->stop_name,
                'stop_type' => $s->stop_type,
                'city' => $s->stop_type === 'pickup' ? $s->route->origin_city : $s->route->destination_city,
            ]);

        return response()->json(['data' => $stops]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $items = [];

        if ($user = $request->user('sanctum')) {
            $bookings = \App\Models\Booking::with('schedule.route')
                ->where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get();

            foreach ($bookings as $b) {
                $route = ($b->schedule?->route?->origin_city ?? '') . ' → ' . ($b->schedule?->route?->destination_city ?? '');
                $title = match ($b->status) {
                    'pending_payment' => 'Menunggu Pembayaran',
                    'paid' => 'E-Tiket Siap Digunakan',
                    'checked_in' => 'Check-in Berhasil',
                    'cancelled' => 'Pesanan Dibatalkan',
                    default => 'Pesanan Kadaluwarsa',
                };
                $items[] = [
                    'id' => 'booking-' . $b->id,
                    'type' => 'booking',
                    'title' => "$title ({$b->booking_code})",
                    'body' => "Rute $route • Total Rp" . number_format($b->total_amount, 0, ',', '.'),
                    'time' => $b->updated_at?->diffForHumans() ?? 'Baru saja',
                ];
            }
        }

        $promos = Promo::where('is_active', true)->latest()->limit(3)->get();
        foreach ($promos as $p) {
            $items[] = [
                'id' => 'promo-' . $p->id,
                'type' => 'promo',
                'title' => "Promo {$p->code}: {$p->title}",
                'body' => $p->subtitle,
                'time' => $p->created_at?->diffForHumans() ?? 'Aktif',
            ];
        }

        return response()->json(['data' => $items]);
    }

    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'origin' => ['nullable', 'string'],
            'destination' => ['nullable', 'string'],
            'date' => ['nullable', 'date'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:4'],
        ]);

        $minSeats = (int) $request->input('seats', 1);

        $query = Schedule::with(['bus', 'route'])
            ->where('status', 'scheduled')
            ->where('departure_at', '>', now())
            ->when($request->filled('origin'), fn ($q) => $q->whereHas('route', fn ($r) => $r->where('origin_city', $request->origin)))
            ->when($request->filled('destination'), fn ($q) => $q->whereHas('route', fn ($r) => $r->where('destination_city', $request->destination)))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('departure_at', $request->date))
            ->orderBy('departure_at');

        $schedules = $query->get()->map(function (Schedule $schedule) {
            $occupiedCount = BookingSeat::where('schedule_id', $schedule->id)
                ->whereHas('booking', function ($q) {
                    $q->whereIn('status', ['paid', 'checked_in'])
                        ->orWhere(fn ($p) => $p->where('status', 'pending_payment')->where('locked_until', '>', now()));
                })
                ->count();

            $availableSeats = max(0, $schedule->bus->total_seats - $occupiedCount);

            return [
                'id' => $schedule->id,
                'departure_at' => $schedule->departure_at->toIso8601String(),
                'arrival_estimate_at' => $schedule->arrival_estimate_at->toIso8601String(),
                'price' => $schedule->price,
                'status' => $schedule->status,
                'available_seats' => $availableSeats,
                'bus' => $schedule->bus,
                'route' => $schedule->route,
            ];
        })->filter(fn ($item) => $item['available_seats'] >= $minSeats)->values();

        return response()->json(['data' => $schedules]);
    }

    public function seats(int $id): JsonResponse
    {
        $schedule = Schedule::with(['bus', 'route.stops'])->findOrFail($id);

        $occupiedSeats = BookingSeat::where('schedule_id', $schedule->id)
            ->whereHas('booking', function ($q) {
                $q->whereIn('status', ['paid', 'checked_in'])
                    ->orWhere(fn ($p) => $p->where('status', 'pending_payment')->where('locked_until', '>', now()));
            })
            ->get(['seat_number', 'passenger_gender']);

        return response()->json([
            'schedule_id' => $schedule->id,
            'price' => $schedule->price,
            'seat_layout' => $schedule->bus->seat_layout,
            'occupied_seats' => $occupiedSeats,
            'stops' => $schedule->route->stops,
        ]);
    }
}
