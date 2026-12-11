@extends('admin.layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="card mb-4">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="card-body row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-amber flex-fill">Filter Laporan</button>
            <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success">
                <i class="ti ti-download me-1"></i> Export CSV
            </a>
        </div>
    </form>
</div>

<div class="row row-deck row-cards mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Transaksi</div>
                <div class="h1 mb-0">{{ $summary['total_bookings'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Tiket Lunas / Check-in</div>
                <div class="h1 mb-0">{{ $summary['paid_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Pendapatan</div>
                <div class="h1 mb-0">Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row row-deck row-cards mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Grafik Pendapatan per Rute</h3></div>
            <div class="card-body">
                <div id="chart-revenue-route" style="min-height: 260px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Distribusi Status Transaksi</h3></div>
            <div class="card-body">
                <div id="chart-report-status" style="min-height: 240px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Metode Pembayaran</h3></div>
            <div class="card-body">
                <div id="chart-payment-method" style="min-height: 240px;"></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Rincian Pendapatan per Rute</h3></div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Rute</th><th>Jumlah Transaksi</th><th>Total Pendapatan</th></tr>
            </thead>
            <tbody>
                @forelse($byRoute as $row)
                    <tr>
                        <td class="fw-bold">{{ $row->origin_city }} → {{ $row->destination_city }}</td>
                        <td>{{ $row->total_orders }}</td>
                        <td>Rp{{ number_format($row->revenue, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data penjualan pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const labels = @json($byRoute->map(fn($r) => $r->origin_city . ' → ' . $r->destination_city)->values());
    const revenues = @json($byRoute->pluck('revenue')->map(fn($v) => (int) $v)->values());

    new ApexCharts(document.getElementById('chart-revenue-route'), {
        chart: { type: 'bar', height: 260, toolbar: { show: false } },
        series: [{ name: 'Pendapatan (Rp)', data: revenues.length ? revenues : [0] }],
        xaxis: { categories: labels.length ? labels : ['Belum ada data'] },
        colors: ['#0D3B8E'],
        plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
        dataLabels: { enabled: false }
    }).render();

    const statusLabels = @json($byStatus->keys()->values());
    const statusValues = @json($byStatus->values()->map(fn($v) => (int) $v)->values());
    new ApexCharts(document.getElementById('chart-report-status'), {
        chart: { type: 'donut', height: 240 },
        series: statusValues.length ? statusValues : [1],
        labels: statusLabels.length ? statusLabels : ['Kosong'],
        colors: ['#0D3B8E', '#16A34A', '#F6B922', '#94A3B8'],
        legend: { position: 'bottom' }
    }).render();

    const payLabels = @json($byPaymentMethod->keys()->map(fn($k) => strtoupper($k))->values());
    const payValues = @json($byPaymentMethod->values()->map(fn($v) => (int) $v)->values());
    new ApexCharts(document.getElementById('chart-payment-method'), {
        chart: { type: 'pie', height: 240 },
        series: payValues.length ? payValues : [1],
        labels: payLabels.length ? payLabels : ['Kosong'],
        colors: ['#F6B922', '#0D3B8E', '#0EA5E9', '#16A34A'],
        legend: { position: 'bottom' }
    }).render();
});
</script>
@endsection
