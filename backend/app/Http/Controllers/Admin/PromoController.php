<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        $promos = Promo::latest()->get();

        return view('admin.promos.index', compact('promos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['required', 'string', 'max:200'],
            'code' => ['required', 'string', 'max:30', 'unique:promos,code'],
            'discount_percent' => ['required', 'integer', 'min:1', 'max:90'],
            'expires_at' => ['nullable', 'date'],
        ]);

        Promo::create([
            ...$validated,
            'code' => strtoupper($validated['code']),
            'is_active' => true,
        ]);

        return back()->with('success', 'Promo berhasil ditambahkan.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $promo->delete();

        return back()->with('success', 'Promo berhasil dihapus.');
    }
}
