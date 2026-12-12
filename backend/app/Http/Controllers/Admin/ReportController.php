<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());
        $range = ["{$startDate} 00:00:00", "{$endDate} 23:59:59"];

        $summary = [
            'total_bookings' => Booking::whereBetween('created_at', $range)->count(),
            'paid_count' => Booking::whereIn('status', ['paid', 'checked_in'])->whereBetween('created_at', $range)->count(),
            'total_revenue' => Booking::whereIn('status', ['paid', 'checked_in'])->whereBetween('created_at', $range)->sum('total_amount'),
        ];

        $byRoute = Booking::query()
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('routes', 'schedules.route_id', '=', 'routes.id')
            ->whereIn('bookings.status', ['paid', 'checked_in'])
            ->whereBetween('bookings.created_at', $range)
            ->select(
                'routes.origin_city',
                'routes.destination_city',
                DB::raw('COUNT(bookings.id) as total_orders'),
                DB::raw('SUM(bookings.total_amount) as revenue')
            )
            ->groupBy('routes.id', 'routes.origin_city', 'routes.destination_city')
            ->orderByDesc('revenue')
            ->get();

        $byStatus = Booking::whereBetween('created_at', $range)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $byPaymentMethod = Payment::whereBetween('created_at', $range)
            ->select('payment_method', DB::raw('COUNT(*) as total'))
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $byBus = Booking::query()
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('buses', 'schedules.bus_id', '=', 'buses.id')
            ->whereIn('bookings.status', ['paid', 'checked_in'])
            ->whereBetween('bookings.created_at', $range)
            ->select(
                'buses.fleet_code',
                'buses.bus_class',
                DB::raw('COUNT(bookings.id) as total_orders'),
                DB::raw('SUM(bookings.total_amount) as revenue')
            )
            ->groupBy('buses.id', 'buses.fleet_code', 'buses.bus_class')
            ->orderByDesc('revenue')
            ->get();

        $transactions = Booking::with(['user', 'schedule.route', 'schedule.bus'])
            ->whereBetween('created_at', $range)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'summary',
            'byRoute',
            'byBus',
            'byStatus',
            'byPaymentMethod',
            'transactions',
            'startDate',
            'endDate'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());
        $range = ["{$startDate} 00:00:00", "{$endDate} 23:59:59"];

        $bookings = Booking::with(['user', 'schedule.route', 'schedule.bus'])
            ->whereIn('status', ['paid', 'checked_in'])
            ->whereBetween('created_at', $range)
            ->latest()
            ->get();

        $filename = "laporan-transaksi-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Booking', 'Tanggal', 'Penumpang', 'Rute', 'Bus', 'Total (Rp)', 'Status']);
            foreach ($bookings as $b) {
                $route = $b->schedule?->route ? "{$b->schedule->route->origin_city} - {$b->schedule->route->destination_city}" : '-';
                fputcsv($out, [
                    $b->booking_code,
                    $b->created_at?->format('Y-m-d H:i'),
                    $b->user?->name ?? '-',
                    $route,
                    $b->schedule?->bus?->fleet_code ?? '-',
                    $b->total_amount,
                    $b->status,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
