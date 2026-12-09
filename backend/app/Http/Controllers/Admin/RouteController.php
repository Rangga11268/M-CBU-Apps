<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\RouteStop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(): View
    {
        $routes = Route::with('stops')->orderBy('origin_city')->get();

        return view('admin.routes.index', compact('routes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'origin_city' => ['required', 'string', 'max:100'],
            'destination_city' => ['required', 'string', 'max:100'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:30', 'max:1440'],
            'pickup_stops' => ['required', 'string'],
            'dropoff_stops' => ['required', 'string'],
        ]);

        $route = Route::create([
            'origin_city' => $validated['origin_city'],
            'destination_city' => $validated['destination_city'],
            'estimated_duration_minutes' => $validated['estimated_duration_minutes'],
            'is_active' => true,
        ]);

        $seq = 1;
        foreach (array_filter(array_map('trim', explode(',', $validated['pickup_stops']))) as $stop) {
            RouteStop::create([
                'route_id' => $route->id,
                'stop_name' => $stop,
                'stop_type' => 'pickup',
                'sequence_order' => $seq++,
            ]);
        }
        foreach (array_filter(array_map('trim', explode(',', $validated['dropoff_stops']))) as $stop) {
            RouteStop::create([
                'route_id' => $route->id,
                'stop_name' => $stop,
                'stop_type' => 'dropoff',
                'sequence_order' => $seq++,
            ]);
        }

        return back()->with('success', 'Rute & titik agen berhasil ditambahkan.');
    }

    public function destroy(Route $route): RedirectResponse
    {
        $route->delete();

        return back()->with('success', 'Rute berhasil dihapus.');
    }
}
