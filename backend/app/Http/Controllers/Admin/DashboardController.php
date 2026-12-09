<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;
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
            'total_seats_sold' => BookingSeat::whereHas('booking', fn ($q) => $q->whereIn('status', ['paid', 'checked_in']))->count(),
            'checked_in_count' => Booking::where('status', 'checked_in')->count(),
        ];

        $statusSummary = [
            'pending_payment' => Booking::where('status', 'pending_payment')->count(),
            'paid' => Booking::where('status', 'paid')->count(),
            'checked_in' => Booking::where('status', 'checked_in')->count(),
            'expired' => Booking::where('status', 'expired')->count(),
        ];

        $topRoutes = Booking::query()
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('routes', 'schedules.route_id', '=', 'routes.id')
            ->whereIn('bookings.status', ['paid', 'checked_in'])
            ->select('routes.origin_city', 'routes.destination_city', DB::raw('COUNT(bookings.id) as orders'))
            ->groupBy('routes.id', 'routes.origin_city', 'routes.destination_city')
            ->orderByDesc('orders')
            ->limit(5)
            ->get();

        $todaySchedules = Schedule::with(['route', 'bus'])
            ->whereDate('departure_at', today())
            ->orderBy('departure_at')
            ->limit(5)
            ->get();

        $recentBookings = Booking::with(['user', 'schedule.route', 'seats'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'statusSummary', 'topRoutes', 'todaySchedules', 'recentBookings'));
    }
}
