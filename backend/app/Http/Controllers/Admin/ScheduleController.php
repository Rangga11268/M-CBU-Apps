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
            'departure_at' => ['required', 'date'],
            'price' => ['required', 'integer', 'min:10000'],
        ]);

        $route = Route::findOrFail($validated['route_id']);
        $departure = Carbon::parse($validated['departure_at']);

        Schedule::create([
            ...$validated,
            'arrival_estimate_at' => $departure->copy()->addMinutes($route->estimated_duration_minutes),
            'status' => 'scheduled',
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal keberangkatan berhasil dibuat.');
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
            'departure_at' => ['required', 'date'],
            'price' => ['required', 'integer', 'min:10000'],
            'status' => ['required', 'in:scheduled,boarding,departed,arrived,cancelled'],
        ]);

        $route = Route::findOrFail($validated['route_id']);
        $departure = Carbon::parse($validated['departure_at']);

        $schedule->update([
            ...$validated,
            'arrival_estimate_at' => $departure->copy()->addMinutes($route->estimated_duration_minutes),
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
