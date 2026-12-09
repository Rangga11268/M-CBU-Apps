<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $brand = $request->query('brand', '');
        $status = $request->query('status', '');

        $like = config('database.default') === 'pgsql' ? 'ilike' : 'like';

        $buses = Bus::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q, $like) {
                $sub->where('fleet_code', $like, "%{$q}%")
                    ->orWhere('plate_number', $like, "%{$q}%")
                    ->orWhere('bus_class', $like, "%{$q}%");
            }))
            ->when(in_array($brand, ['MGI', 'CBU'], true), fn ($query) => $query->where('operator_brand', $brand))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->get();

        return view('admin.buses.index', compact('buses', 'q', 'brand', 'status'));
    }

    public function create(): View
    {
        return view('admin.buses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBus($request);
        $imageUrl = $request->hasFile('image')
            ? '/storage/' . $request->file('image')->store('buses', 'public')
            : null;

        Bus::create($this->buildBusPayload($validated, true, $imageUrl));

        return redirect()->route('admin.buses.index')->with('success', 'Armada berhasil ditambahkan.');
    }

    public function edit(Bus $bus): View
    {
        return view('admin.buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus): RedirectResponse
    {
        $validated = $this->validateBus($request, $bus);
        $imageUrl = $bus->image_url;
        if ($request->hasFile('image')) {
            if ($imageUrl && str_starts_with($imageUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $imageUrl));
            }
            $imageUrl = '/storage/' . $request->file('image')->store('buses', 'public');
        }

        $bus->update($this->buildBusPayload($validated, $request->boolean('is_active'), $imageUrl));

        return redirect()->route('admin.buses.index')->with('success', "Armada {$bus->fleet_code} berhasil diperbarui.");
    }

    public function toggle(Bus $bus): RedirectResponse
    {
        $bus->update(['is_active' => ! $bus->is_active]);

        $label = $bus->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Armada {$bus->fleet_code} berhasil {$label}.");
    }

    public function destroy(Bus $bus): RedirectResponse
    {
        if ($bus->schedules()->exists()) {
            return back()->with('error', "Armada {$bus->fleet_code} tidak dapat dihapus karena masih memiliki jadwal.");
        }

        $bus->delete();

        return back()->with('success', "Armada {$bus->fleet_code} berhasil dihapus.");
    }

    private function validateBus(Request $request, ?Bus $bus = null): array
    {
        return $request->validate([
            'fleet_code' => ['required', 'string', 'max:20', Rule::unique('buses', 'fleet_code')->ignore($bus?->id)],
            'plate_number' => ['required', 'string', 'max:20', Rule::unique('buses', 'plate_number')->ignore($bus?->id)],
            'operator_brand' => ['required', 'in:MGI,CBU'],
            'bus_class' => ['required', 'string', 'max:30'],
            'total_seats' => ['required', 'integer', 'min:10', 'max:60'],
            'seat_config' => ['required', 'in:2-2,2-3'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    private function buildBusPayload(array $validated, bool $isActive, ?string $imageUrl = null): array
    {
        $cols = $validated['seat_config'] === '2-3' ? 5 : 4;

        return [
            'fleet_code' => $validated['fleet_code'],
            'plate_number' => $validated['plate_number'],
            'operator_brand' => $validated['operator_brand'],
            'bus_class' => $validated['bus_class'],
            'total_seats' => $validated['total_seats'],
            'image_url' => $imageUrl,
            'description' => $validated['description'] ?? null,
            'facilities' => $validated['facilities'] ?? ['AC'],
            'seat_layout' => [
                'config' => $validated['seat_config'],
                'rows' => (int) ceil($validated['total_seats'] / $cols),
            ],
            'is_active' => $isActive,
        ];
    }
}
