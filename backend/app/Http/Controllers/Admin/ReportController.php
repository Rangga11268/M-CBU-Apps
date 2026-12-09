<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $summary = [
            'total_bookings' => Booking::whereBetween('created_at', ["{$startDate} 00:00:00", "{$endDate} 23:59:59"])->count(),
            'paid_count' => Booking::whereIn('status', ['paid', 'checked_in'])
                ->whereBetween('created_at', ["{$startDate} 00:00:00", "{$endDate} 23:59:59"])
                ->count(),
            'total_revenue' => Booking::whereIn('status', ['paid', 'checked_in'])
                ->whereBetween('created_at', ["{$startDate} 00:00:00", "{$endDate} 23:59:59"])
                ->sum('total_amount'),
        ];

        $byRoute = Booking::query()
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('routes', 'schedules.route_id', '=', 'routes.id')
            ->whereIn('bookings.status', ['paid', 'checked_in'])
            ->whereBetween('bookings.created_at', ["{$startDate} 00:00:00", "{$endDate} 23:59:59"])
            ->select(
                'routes.origin_city',
                'routes.destination_city',
                DB::raw('COUNT(bookings.id) as total_orders'),
                DB::raw('SUM(bookings.total_amount) as revenue')
            )
            ->groupBy('routes.id', 'routes.origin_city', 'routes.destination_city')
            ->orderByDesc('revenue')
            ->get();

        return view('admin.reports.index', compact('summary', 'byRoute', 'startDate', 'endDate'));
    }
}
