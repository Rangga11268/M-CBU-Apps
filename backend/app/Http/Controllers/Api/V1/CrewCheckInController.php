<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CrewCheckInController extends Controller
{
    public function todaySchedules(Request $request): JsonResponse
    {
        if (! in_array($request->user()->role, ['crew', 'admin'], true)) {
            return response()->json(['message' => 'Akses ditolak. Khusus petugas/admin.'], 403);
        }

        $schedules = Schedule::with(['route', 'bus'])
            ->whereDate('departure_at', today())
            ->orderBy('departure_at')
            ->get();

        return response()->json(['data' => $schedules]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        if (! in_array($request->user()->role, ['crew', 'admin'], true)) {
            return response()->json(['message' => 'Akses ditolak. Khusus petugas/admin.'], 403);
        }

        $validated = $request->validate([
            'qr_token' => ['nullable', 'string'],
            'booking_code' => ['nullable', 'string'],
        ]);

        if (empty($validated['qr_token']) && empty($validated['booking_code'])) {
            return response()->json(['message' => 'Sertakan qr_token atau booking_code.'], 422);
        }

        $booking = Booking::with(['seats', 'schedule.route', 'schedule.bus'])
            ->when(! empty($validated['qr_token']), fn ($q) => $q->where('qr_token', $validated['qr_token']))
            ->when(empty($validated['qr_token']) && ! empty($validated['booking_code']), fn ($q) => $q->where('booking_code', $validated['booking_code']))
            ->first();

        if (! $booking) {
            return response()->json(['message' => 'Tiket tidak ditemukan.'], 404);
        }

        if ($booking->status === 'checked_in') {
            return response()->json(['message' => 'Tiket sudah pernah di-check-in sebelumnya.'], 409);
        }

        if ($booking->schedule && $booking->schedule->departure_at->lt(today())) {
            $booking->update(['status' => 'expired']);
            return response()->json(['message' => 'Tiket sudah hangus (melewati hari keberangkatan).'], 422);
        }

        if ($booking->status !== 'paid') {
            return response()->json(['message' => "Tiket belum lunas (status: {$booking->status})."], 422);
        }

        $booking->update(['status' => 'checked_in']);

        return response()->json([
            'message' => 'Check-in berhasil.',
            'data' => $booking->fresh(['seats', 'schedule.route', 'schedule.bus']),
        ]);
    }
}
