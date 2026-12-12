<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CounterController extends Controller
{
    public function index(Request $request): View
    {
        $brand = $request->query('brand');
        $search = trim((string) $request->query('q', ''));

        $counters = Counter::query()
            ->when($brand, fn ($q) => $q->where('brand', $brand))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            }))
            ->orderBy('brand')
            ->orderBy('city')
            ->paginate(20)
            ->withQueryString();

        return view('admin.counters.index', compact('counters', 'brand', 'search'));
    }

    public function create(): View
    {
        return view('admin.counters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'brand' => ['required', 'in:MGI,CBU'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'open_hours' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
        ]);

        Counter::create($data + ['is_active' => true]);

        return redirect()->route('admin.counters.index')->with('success', 'Data loket / agen berhasil ditambahkan.');
    }

    public function edit(Counter $counter): View
    {
        return view('admin.counters.edit', compact('counter'));
    }

    public function update(Request $request, Counter $counter): RedirectResponse
    {
        $data = $request->validate([
            'brand' => ['required', 'in:MGI,CBU'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'open_hours' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
        ]);

        $counter->update($data);

        return redirect()->route('admin.counters.index')->with('success', 'Data loket / agen berhasil diperbarui.');
    }

    public function toggle(Counter $counter): RedirectResponse
    {
        $counter->update(['is_active' => !$counter->is_active]);

        return back()->with('success', 'Status loket berhasil diubah.');
    }

    public function destroy(Counter $counter): RedirectResponse
    {
        $counter->delete();

        return redirect()->route('admin.counters.index')->with('success', 'Data loket / agen berhasil dihapus.');
    }
}
