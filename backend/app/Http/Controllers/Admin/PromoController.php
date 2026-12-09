<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $like = config('database.default') === 'pgsql' ? 'ilike' : 'like';

        $promos = Promo::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q, $like) {
                $sub->where('title', $like, "%{$q}%")
                    ->orWhere('code', $like, "%{$q}%")
                    ->orWhere('subtitle', $like, "%{$q}%");
            }))
            ->latest()
            ->get();

        return view('admin.promos.index', compact('promos', 'q'));
    }

    public function create(): View
    {
        return view('admin.promos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePromo($request);

        $imageUrl = $request->hasFile('image')
            ? '/storage/' . $request->file('image')->store('promos', 'public')
            : null;

        Promo::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'code' => strtoupper($validated['code']),
            'discount_percent' => $validated['discount_percent'],
            'image_url' => $imageUrl,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $validated = $this->validatePromo($request, $promo);

        $imageUrl = $promo->image_url;
        if ($request->hasFile('image')) {
            if ($imageUrl && str_starts_with($imageUrl, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $imageUrl));
            }
            $imageUrl = '/storage/' . $request->file('image')->store('promos', 'public');
        }

        $promo->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'code' => strtoupper($validated['code']),
            'discount_percent' => $validated['discount_percent'],
            'image_url' => $imageUrl,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promos.index')->with('success', "Promo {$promo->code} berhasil diperbarui.");
    }

    public function toggle(Promo $promo): RedirectResponse
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        $label = $promo->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Promo {$promo->code} berhasil {$label}.");
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        if ($promo->image_url && str_starts_with($promo->image_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $promo->image_url));
        }

        $promo->delete();

        return back()->with('success', 'Promo berhasil dihapus.');
    }

    private function validatePromo(Request $request, ?Promo $promo = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['required', 'string', 'max:200'],
            'code' => ['required', 'string', 'max:30', Rule::unique('promos', 'code')->ignore($promo?->id)],
            'discount_percent' => ['required', 'integer', 'min:1', 'max:90'],
            'expires_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
