@extends('admin.layouts.app')

@section('title', 'Transaksi Tiket')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="btn-list">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending_payment']) }}" class="btn btn-sm {{ $status === 'pending_payment' ? 'btn-primary' : 'btn-outline-secondary' }}">Pending</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'paid']) }}" class="btn btn-sm {{ $status === 'paid' ? 'btn-primary' : 'btn-outline-secondary' }}">Lunas</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'checked_in']) }}" class="btn btn-sm {{ $status === 'checked_in' ? 'btn-primary' : 'btn-outline-secondary' }}">Checked-in</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Kode</th><th>Penumpang</th><th>Rute</th><th>Kursi</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td class="fw-bold">{{ $b->booking_code }}</td>
                        <td>{{ $b->user->name ?? '-' }}</td>
                        <td>{{ $b->schedule->route->origin_city ?? '' }} → {{ $b->schedule->route->destination_city ?? '' }}</td>
                        <td>{{ $b->seats->pluck('seat_number')->implode(', ') }}</td>
                        <td>Rp{{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-blue-lt">{{ $b->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $bookings->links() }}</div>
</div>
@endsection
