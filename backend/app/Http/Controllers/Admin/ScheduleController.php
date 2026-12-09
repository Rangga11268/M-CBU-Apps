<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $brand = $request->query('brand', '');
        $routeId = $request->query('route_id', '');
        $status = $request->query('status', '');
        $date = $request->query('date', '');

        $schedules = Schedule::with(['bus', 'route'])
            ->withCount(['bookingSeats as occupied_seats_count' => function ($query) {
                $query->whereHas('booking', function ($q) {
                    $q->whereIn('status', ['paid', 'checked_in'])
                        ->orWhere(fn ($pending) => $pending->where('status', 'pending_payment')->where('locked_until', '>', now()));
                });
            }])
            ->when(in_array($brand, ['MGI', 'CBU'], true), fn ($q) => $q->whereHas('bus', fn ($b) => $b->where('operator_brand', $brand)))
            ->when($routeId !== '', fn ($q) => $q->where('route_id', $routeId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($date !== '', fn ($q) => $q->whereDate('departure_at', $date))
            ->latest('departure_at')
            ->paginate(15)
            ->withQueryString();

        $buses = Bus::where('is_active', true)->orderBy('fleet_code')->get();
        $routes = Route::where('is_active', true)->orderBy('origin_city')->get();

        return view('admin.schedules.index', compact('schedules', 'buses', 'routes', 'brand', 'routeId', 'status', 'date'));
    }

    public function create(): View
    {
        $buses = Bus::where('is_active', true)->orderBy('fleet_code')->get();
        $routes = Route::where('is_active', true)->orderBy('origin_city')->get();

        return view('admin.schedules.create', compact('buses', 'routes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'exists:buses,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required', 'date_format:H:i'],
            'price' => ['required', 'integer', 'min:10000'],
            'repeat_mode' => ['nullable', 'in:once,daily,weekdays,weekends'],
            'repeat_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'is_round_trip' => ['nullable', 'boolean'],
            'return_time' => ['nullable', 'required_if:is_round_trip,1', 'date_format:H:i'],
        ]);

        $route = Route::findOrFail($validated['route_id']);
        $baseDeparture = Carbon::parse("{$validated['departure_date']} {$validated['departure_time']}");
        $mode = $validated['repeat_mode'] ?? 'once';
        $days = $mode === 'once' ? 1 : (int) ($validated['repeat_days'] ?? 7);

        $reverseRoute = $request->boolean('is_round_trip')
            ? Route::where('origin_city', $route->destination_city)
                ->where('destination_city', $route->origin_city)
                ->first()
            : null;

        $created = 0;
        for ($i = 0; $i < $days; $i++) {
            $dep = $baseDeparture->copy()->addDays($i);
            if ($mode === 'weekdays' && $dep->isWeekend()) {
                continue;
            }
            if ($mode === 'weekends' && ! $dep->isWeekend()) {
                continue;
            }

            Schedule::create([
                'bus_id' => $validated['bus_id'],
                'route_id' => $validated['route_id'],
                'departure_at' => $dep,
                'arrival_estimate_at' => $dep->copy()->addMinutes($route->estimated_duration_minutes),
                'price' => $validated['price'],
                'status' => 'scheduled',
            ]);
            $created++;

            if ($reverseRoute && ! empty($validated['return_time'])) {
                $retDep = Carbon::parse($dep->format('Y-m-d') . ' ' . $validated['return_time']);
                Schedule::create([
                    'bus_id' => $validated['bus_id'],
                    'route_id' => $reverseRoute->id,
                    'departure_at' => $retDep,
                    'arrival_estimate_at' => $retDep->copy()->addMinutes($reverseRoute->estimated_duration_minutes),
                    'price' => $validated['price'],
                    'status' => 'scheduled',
                ]);
                $created++;
            }
        }

        return redirect()->route('admin.schedules.index')->with('success', "{$created} jadwal keberangkatan berhasil dibuat.");
    }

    public function edit(Schedule $schedule): View
    {
        $buses = Bus::where('is_active', true)->orderBy('fleet_code')->get();
        $routes = Route::where('is_active', true)->orderBy('origin_city')->get();

        return view('admin.schedules.edit', compact('schedule', 'buses', 'routes'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'exists:buses,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required', 'date_format:H:i'],
            'price' => ['required', 'integer', 'min:10000'],
            'status' => ['required', 'in:scheduled,boarding,departed,arrived,cancelled'],
        ]);

        $route = Route::findOrFail($validated['route_id']);
        $departure = Carbon::parse("{$validated['departure_date']} {$validated['departure_time']}");

        $schedule->update([
            'bus_id' => $validated['bus_id'],
            'route_id' => $validated['route_id'],
            'departure_at' => $departure,
            'arrival_estimate_at' => $departure->copy()->addMinutes($route->estimated_duration_minutes),
            'price' => $validated['price'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $hasPaidBookings = $schedule->bookings()->whereIn('status', ['paid', 'checked_in'])->exists();
        if ($hasPaidBookings) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki tiket lunas/check-in.');
        }

        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
