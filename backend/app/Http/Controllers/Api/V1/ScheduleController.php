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
