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

<div class="row row-deck row-cards mb-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ringkasan Status Tiket</h3></div>
            <div class="card-body">
                <div id="chart-status" style="min-height: 220px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Jadwal Keberangkatan Hari Ini</h3>
                <div class="card-actions">
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-amber">Kelola Jadwal</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>Jam</th><th>Rute</th><th>Armada</th><th>Harga</th></tr>
                    </thead>
                    <tbody>
                        @forelse($todaySchedules as $s)
                            <tr>
                                <td class="fw-bold">{{ $s->departure_at->format('H:i') }}</td>
                                <td>{{ $s->route->origin_city }} → {{ $s->route->destination_city }}</td>
                                <td><span class="badge bg-azure-lt">{{ $s->bus->fleet_code }}</span></td>
                                <td>Rp{{ number_format($s->price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada jadwal hari ini.</td></tr>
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
