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
    public function index(): View
    {
        $schedules = Schedule::with(['bus', 'route'])
            ->orderByDesc('departure_at')
            ->paginate(20);
        $buses = Bus::where('is_active', true)->get();
        $routes = Route::where('is_active', true)->get();

        return view('admin.schedules.index', compact('schedules', 'buses', 'routes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'exists:buses,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_at' => ['required', 'date'],
            'price' => ['required', 'integer', 'min:1000'],
        ]);

        $route = Route::findOrFail($validated['route_id']);
        $departure = Carbon::parse($validated['departure_at']);

        Schedule::create([
            'bus_id' => $validated['bus_id'],
            'route_id' => $validated['route_id'],
            'departure_at' => $departure,
            'arrival_estimate_at' => $departure->copy()->addMinutes($route->estimated_duration_minutes),
            'price' => $validated['price'],
            'status' => 'scheduled',
        ]);

        return back()->with('success', 'Jadwal keberangkatan berhasil dibuat.');
    }
}
