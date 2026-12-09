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

        $statusSummary = [
            'pending_payment' => Booking::where('status', 'pending_payment')->count(),
            'paid' => Booking::where('status', 'paid')->count(),
            'checked_in' => Booking::where('status', 'checked_in')->count(),
            'expired' => Booking::where('status', 'expired')->count(),
        ];

        $todaySchedules = Schedule::with(['route', 'bus'])
            ->whereDate('departure_at', today())
            ->orderBy('departure_at')
            ->limit(5)
            ->get();

        $recentBookings = Booking::with(['user', 'schedule.route', 'seats'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'statusSummary', 'todaySchedules', 'recentBookings'));
    }
}
