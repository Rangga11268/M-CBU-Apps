<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\RouteStop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $like = config('database.default') === 'pgsql' ? 'ilike' : 'like';

        $routes = Route::with(['stops' => fn ($query) => $query->orderBy('sequence_order'), 'schedules.bus'])
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q, $like) {
                $sub->where('origin_city', $like, "%{$q}%")
                    ->orWhere('destination_city', $like, "%{$q}%");
            }))
            ->orderBy('origin_city')
            ->get();

        return view('admin.routes.index', compact('routes', 'q'));
    }

    public function create(): View
    {
        $cities = $this->citySuggestions();
        $stops = $this->stopSuggestions();

        return view('admin.routes.create', compact('cities', 'stops'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRoute($request);

        DB::transaction(function () use ($validated) {
            $route = Route::create([
                'origin_city' => $validated['origin_city'],
                'destination_city' => $validated['destination_city'],
                'estimated_duration_minutes' => $validated['estimated_duration_minutes'],
                'is_active' => true,
            ]);

            $this->syncStops($route, $validated['pickup_stops'], $validated['dropoff_stops']);
        });

        return redirect()->route('admin.routes.index')->with('success', 'Rute & titik agen berhasil ditambahkan.');
    }

    public function edit(Route $route): View
    {
        $route->load(['stops' => fn ($query) => $query->orderBy('sequence_order')]);
        $cities = $this->citySuggestions();
        $stops = $this->stopSuggestions();

        return view('admin.routes.edit', compact('route', 'cities', 'stops'));
    }

    public function update(Request $request, Route $route): RedirectResponse
    {
        $validated = $this->validateRoute($request);

        DB::transaction(function () use ($route, $validated, $request) {
            $route->update([
                'origin_city' => $validated['origin_city'],
                'destination_city' => $validated['destination_city'],
                'estimated_duration_minutes' => $validated['estimated_duration_minutes'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $route->stops()->delete();
            $this->syncStops($route, $validated['pickup_stops'], $validated['dropoff_stops']);
        });

        return redirect()->route('admin.routes.index')->with('success', "Rute {$route->origin_city} → {$route->destination_city} berhasil diperbarui.");
    }

    public function toggle(Route $route): RedirectResponse
    {
        $route->update(['is_active' => ! $route->is_active]);

        $label = $route->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Rute {$route->origin_city} → {$route->destination_city} berhasil {$label}.");
    }

    public function destroy(Route $route): RedirectResponse
    {
        if ($route->schedules()->exists()) {
            return back()->with('error', 'Rute tidak dapat dihapus karena masih memiliki jadwal keberangkatan.');
        }

        $route->delete();

        return back()->with('success', 'Rute berhasil dihapus.');
    }

    private function citySuggestions(): array
    {
        $defaults = [
            'Bandung', 'Bogor', 'Cileungsi', 'Depok', 'Cibinong',
            'Leuwiliang', 'Sukabumi', 'Garut', 'Pelabuhan Ratu', 'Sumber',
            'Cikarang', 'Sumedang', 'Bekasi', 'Kampung Rambutan', 'Wado',
        ];

        $existing = Route::query()
            ->select('origin_city', 'destination_city')
            ->get()
            ->flatMap(fn ($r) => [$r->origin_city, $r->destination_city])
            ->all();

        $cities = array_unique(array_merge($defaults, $existing));
        sort($cities);

        return array_values($cities);
    }

    private function stopSuggestions(): array
    {
        return RouteStop::query()
            ->distinct()
            ->orderBy('stop_name')
            ->pluck('stop_name')
            ->all();
    }

    private function validateRoute(Request $request): array
    {
        return $request->validate([
            'origin_city' => ['required', 'string', 'max:100'],
            'destination_city' => ['required', 'string', 'max:100'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:30', 'max:1440'],
            'pickup_stops' => ['required', 'array', 'min:1'],
            'pickup_stops.*' => ['required', 'string', 'max:120'],
            'dropoff_stops' => ['required', 'array', 'min:1'],
            'dropoff_stops.*' => ['required', 'string', 'max:120'],
        ]);
    }

    private function syncStops(Route $route, array $pickups, array $dropoffs): void
    {
        $seq = 1;
        foreach (array_filter(array_map('trim', $pickups)) as $stop) {
            RouteStop::create([
                'route_id' => $route->id,
                'stop_name' => $stop,
                'stop_type' => 'pickup',
                'sequence_order' => $seq++,
            ]);
        }
        foreach (array_filter(array_map('trim', $dropoffs)) as $stop) {
            RouteStop::create([
                'route_id' => $route->id,
                'stop_name' => $stop,
                'stop_type' => 'dropoff',
                'sequence_order' => $seq++,
            ]);
        }
    }
}
