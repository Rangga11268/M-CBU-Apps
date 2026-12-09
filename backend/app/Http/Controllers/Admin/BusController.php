<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusController extends Controller
{
    public function index(): View
    {
        $buses = Bus::latest()->get();

        return view('admin.buses.index', compact('buses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fleet_code' => ['required', 'string', 'max:20', 'unique:buses,fleet_code'],
            'plate_number' => ['required', 'string', 'max:20', 'unique:buses,plate_number'],
            'operator_brand' => ['required', 'in:MGI,CBU'],
            'bus_class' => ['required', 'string', 'max:30'],
            'total_seats' => ['required', 'integer', 'min:10', 'max:60'],
        ]);

        Bus::create([
            ...$validated,
            'facilities' => ['AC', 'Reclining Seat', 'Bagasi'],
            'seat_layout' => ['config' => '2-2', 'rows' => (int) ceil($validated['total_seats'] / 4)],
            'is_active' => true,
        ]);

        return back()->with('success', 'Armada berhasil ditambahkan.');
    }
}
