@extends('admin.layouts.app')

@section('title', 'Dashboard M-CBU Apps')

@section('content')
<div class="row row-deck row-cards mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Armada</div>
                <div class="h1 mb-0">{{ $stats['buses'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Rute Aktif</div>
                <div class="h1 mb-0">{{ $stats['routes'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Jadwal Hari Ini</div>
                <div class="h1 mb-0">{{ $stats['today_schedules'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Pendapatan Lunas</div>
                <div class="h1 mb-0">Rp{{ number_format($stats['paid_revenue'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Transaksi Terbaru</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Penumpang</th>
                    <th>Rute</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $booking)
                    <tr>
                        <td class="fw-bold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user->name ?? '-' }}</td>
                        <td>{{ $booking->schedule->route->origin_city ?? '' }} → {{ $booking->schedule->route->destination_city ?? '' }}</td>
                        <td>{{ $booking->seats->pluck('seat_number')->implode(', ') }}</td>
                        <td>Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-blue-lt">{{ $booking->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
