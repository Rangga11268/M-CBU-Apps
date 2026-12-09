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
        <div class="col-md-4">
            <button type="submit" class="btn btn-amber w-100">Filter Laporan</button>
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

<div class="card">
    <div class="card-header"><h3 class="card-title">Pendapatan per Rute</h3></div>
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
@endsection
