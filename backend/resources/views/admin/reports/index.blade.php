@extends('admin.layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<style>
@media print {
    .navbar, .no-print { display: none !important; }
    .page-wrapper { margin-left: 0 !important; }
    .card { border: 1px solid #dee2e6 !important; box-shadow: none !important; break-inside: avoid; }
}
</style>

<div class="card mb-4 no-print">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="card-body row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
        </div>
        <div class="col-md-6 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-amber">
                <i class="ti ti-filter me-1"></i> Filter Laporan
            </button>
            <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success">
                <i class="ti ti-download me-1"></i> Export CSV
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
                <i class="ti ti-printer me-1"></i> Cetak PDF
            </button>
        </div>
    </form>
</div>

<div class="row row-deck row-cards mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Transaksi</div>
                <div class="h1 mb-0">{{ $summary['total_bookings'] }}</div>
                <div class="text-muted small mt-1">Periode {{ $startDate }} s/d {{ $endDate }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Tiket Lunas / Check-in</div>
                <div class="h1 mb-0 text-success">{{ $summary['paid_count'] }}</div>
                <div class="text-muted small mt-1">Transaksi terkonfirmasi</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Pendapatan</div>
                <div class="h1 mb-0 text-primary">Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
                <div class="text-muted small mt-1">Akumulasi tiket lunas</div>
            </div>
        </div>
    </div>
</div>

<div class="row row-deck row-cards mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Rekap Pendapatan per Rute</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>Rute</th><th class="text-center">Order</th><th class="text-end">Pendapatan</th></tr>
                    </thead>
                    <tbody>
                        @forelse($byRoute as $row)
                            <tr>
                                <td class="fw-bold">{{ $row->origin_city }} → {{ $row->destination_city }}</td>
                                <td class="text-center">{{ $row->total_orders }}</td>
                                <td class="text-end fw-semibold">Rp{{ number_format($row->revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data pada rentang tanggal ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Rekap Pendapatan per Armada</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>Armada</th><th class="text-center">Order</th><th class="text-end">Pendapatan</th></tr>
                    </thead>
                    <tbody>
                        @forelse($byBus as $bus)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $bus->fleet_code }}</div>
                                    <div class="text-muted small">{{ $bus->bus_class }}</div>
                                </td>
                                <td class="text-center">{{ $bus->total_orders }}</td>
                                <td class="text-end fw-semibold">Rp{{ number_format($bus->revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data armada pada rentang tanggal ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Rincian Transaksi</h3>
        <span class="text-muted small">{{ $transactions->total() }} transaksi ditemukan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Tanggal</th>
                    <th>Penumpang</th>
                    <th>Rute &amp; Armada</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="fw-bold">{{ $trx->booking_code }}</td>
                        <td class="text-muted small">{{ $trx->created_at?->format('d M Y H:i') }}</td>
                        <td>{{ $trx->user?->name ?? '-' }}</td>
                        <td>
                            <div>{{ $trx->schedule?->route ? $trx->schedule->route->origin_city . ' → ' . $trx->schedule->route->destination_city : '-' }}</div>
                            <div class="text-muted small">{{ $trx->schedule?->bus?->fleet_code ?? '-' }}</div>
                        </td>
                        <td>
                            @php
                                $badge = match($trx->status) {
                                    'paid' => 'bg-green-lt',
                                    'checked_in' => 'bg-blue-lt',
                                    'pending_payment' => 'bg-amber-lt',
                                    default => 'bg-secondary-lt',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ strtoupper(str_replace('_', ' ', $trx->status)) }}</span>
                        </td>
                        <td class="text-end fw-semibold">Rp{{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer no-print">{{ $transactions->links() }}</div>
    @endif
</div>

<div class="row row-deck row-cards no-print">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Grafik Pendapatan per Rute</h3></div>
            <div class="card-body">
                <div id="chart-revenue-route" style="min-height: 240px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Distribusi Status Transaksi</h3></div>
            <div class="card-body">
                <div id="chart-report-status" style="min-height: 220px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Metode Pembayaran</h3></div>
            <div class="card-body">
                <div id="chart-payment-method" style="min-height: 220px;"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const labels = @json($byRoute->map(fn($r) => $r->origin_city . ' → ' . $r->destination_city)->values());
    const revenues = @json($byRoute->pluck('revenue')->map(fn($v) => (int) $v)->values());

    new ApexCharts(document.getElementById('chart-revenue-route'), {
        chart: { type: 'bar', height: 240, toolbar: { show: false } },
        series: [{ name: 'Pendapatan (Rp)', data: revenues.length ? revenues : [0] }],
        xaxis: { categories: labels.length ? labels : ['Belum ada data'] },
        colors: ['#0D3B8E'],
        plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
        dataLabels: { enabled: false }
    }).render();

    const statusLabels = @json($byStatus->keys()->values());
    const statusValues = @json($byStatus->values()->map(fn($v) => (int) $v)->values());
    new ApexCharts(document.getElementById('chart-report-status'), {
        chart: { type: 'donut', height: 220 },
        series: statusValues.length ? statusValues : [1],
        labels: statusLabels.length ? statusLabels : ['Kosong'],
        colors: ['#0D3B8E', '#16A34A', '#F6B922', '#94A3B8'],
        legend: { position: 'bottom' }
    }).render();

    const payLabels = @json($byPaymentMethod->keys()->map(fn($k) => strtoupper($k))->values());
    const payValues = @json($byPaymentMethod->values()->map(fn($v) => (int) $v)->values());
    new ApexCharts(document.getElementById('chart-payment-method'), {
        chart: { type: 'pie', height: 220 },
        series: payValues.length ? payValues : [1],
        labels: payLabels.length ? payLabels : ['Kosong'],
        colors: ['#F6B922', '#0D3B8E', '#0EA5E9', '#16A34A'],
        legend: { position: 'bottom' }
    }).render();
});
</script>
@endsection
