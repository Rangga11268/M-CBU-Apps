<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'buses' => Bus::count(),
            'routes' => Route::count(),
            'today_schedules' => Schedule::whereDate('departure_at', today())->count(),
            'paid_revenue' => Booking::whereIn('status', ['paid', 'checked_in'])->sum('total_amount'),
        ];

        $recentBookings = Booking::with(['user', 'schedule.route', 'seats'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
