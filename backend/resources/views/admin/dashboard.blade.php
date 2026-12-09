@extends('admin.layouts.app')

@section('title', 'Dashboard M-CBU Apps')

@section('content')
<div class="row row-deck row-cards mb-4">
    <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body"><div class="subheader">Armada</div><div class="h1 mb-0">{{ $stats['buses'] }}</div></div></div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body"><div class="subheader">Rute Aktif</div><div class="h1 mb-0">{{ $stats['routes'] }}</div></div></div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body"><div class="subheader">Jadwal Hari Ini</div><div class="h1 mb-0">{{ $stats['today_schedules'] }}</div></div></div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body"><div class="subheader">Kursi Terjual</div><div class="h1 mb-0">{{ $stats['total_seats_sold'] }}</div></div></div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body"><div class="subheader">Sudah Check-in</div><div class="h1 mb-0">{{ $stats['checked_in_count'] }}</div></div></div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body"><div class="subheader">Pendapatan</div><div class="h2 mb-0">Rp{{ number_format($stats['paid_revenue'], 0, ',', '.') }}</div></div></div>
    </div>
</div>

<div class="row row-deck row-cards mb-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ringkasan Status Tiket</h3></div>
            <div class="card-body">
                <div id="chart-status" style="min-height: 220px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Rute Terlaris</h3></div>
            <div class="list-group list-group-flush">
                @forelse($topRoutes as $tr)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $tr->origin_city }} → {{ $tr->destination_city }}</span>
                        <span class="badge bg-blue-lt">{{ $tr->orders }} tiket</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4">Belum ada data.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Jadwal Hari Ini</h3>
                <div class="card-actions">
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-amber">Kelola</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>Jam</th><th>Rute</th><th>Bus</th></tr>
                    </thead>
                    <tbody>
                        @forelse($todaySchedules as $s)
                            <tr>
                                <td class="fw-bold">{{ $s->departure_at->format('H:i') }}</td>
                                <td>{{ $s->route->origin_city }} → {{ $s->route->destination_city }}</td>
                                <td><span class="badge {{ $s->bus->operator_brand === 'MGI' ? 'bg-primary text-white' : 'bg-success text-white' }} me-1">{{ $s->bus->operator_brand }}</span>{{ $s->bus->fleet_code }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada jadwal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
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
                    @php
                        $bookingStatusMap = [
                            'pending_payment' => ['Pending', 'bg-amber-lt'],
                            'paid' => ['Lunas', 'bg-green-lt'],
                            'checked_in' => ['Checked-in', 'bg-blue-lt'],
                            'expired' => ['Expired', 'bg-secondary-lt'],
                            'cancelled' => ['Dibatalkan', 'bg-red-lt'],
                        ];
                        [$stLabel, $stBadge] = $bookingStatusMap[$booking->status] ?? [$booking->status, 'bg-secondary-lt'];
                    @endphp
                    <tr>
                        <td class="fw-bold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user->name ?? '-' }}</td>
                        <td>{{ $booking->schedule->route->origin_city ?? '' }} → {{ $booking->schedule->route->destination_city ?? '' }}</td>
                        <td>{{ $booking->seats->pluck('seat_number')->implode(', ') }}</td>
                        <td>Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $stBadge }}">{{ $stLabel }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    new ApexCharts(document.getElementById('chart-status'), {
        chart: { type: 'donut', height: 220 },
        series: [
            {{ $statusSummary['pending_payment'] }},
            {{ $statusSummary['paid'] }},
            {{ $statusSummary['checked_in'] }},
            {{ $statusSummary['expired'] }}
        ],
        labels: ['Pending', 'Lunas', 'Checked-in', 'Expired'],
        colors: ['#F6B922', '#0D3B8E', '#16A34A', '#94A3B8'],
        legend: { position: 'bottom' }
    }).render();
});
</script>
@endsection
