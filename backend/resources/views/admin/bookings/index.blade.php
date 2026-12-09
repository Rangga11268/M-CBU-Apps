@extends('admin.layouts.app')

@section('title', 'Transaksi Tiket')

@php
    $statusLabels = [
        'pending_payment' => ['Pending', 'bg-amber-lt'],
        'paid' => ['Lunas', 'bg-green-lt'],
        'checked_in' => ['Checked-in', 'bg-blue-lt'],
        'expired' => ['Expired', 'bg-secondary-lt'],
        'cancelled' => ['Dibatalkan', 'bg-red-lt'],
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header flex-wrap gap-2 justify-content-between">
        <div class="btn-list">
            <a href="{{ route('admin.bookings.index', ['q' => $q]) }}" class="btn {{ !$status ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
            @foreach($statusLabels as $key => [$label, $badge])
                <a href="{{ route('admin.bookings.index', ['status' => $key, 'q' => $q]) }}" class="btn {{ $status === $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('admin.bookings.index') }}" data-realtime-filter class="d-flex gap-1">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control" placeholder="Cari kode booking / nama..." style="width: 220px;">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($q)
                <a href="{{ route('admin.bookings.index', ['status' => $status]) }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pemesan</th>
                    <th>Rute &amp; Jadwal</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    @php
                        [$stLabel, $stBadge] = $statusLabels[$b->status] ?? [$b->status, 'bg-secondary-lt'];
                    @endphp
                    <tr>
                        <td class="fw-bold">{{ $b->booking_code }}</td>
                        <td>
                            <div>{{ $b->user->name ?? '-' }}</div>
                            <div class="text-muted small">{{ $b->user->phone ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $b->schedule->route->origin_city ?? '' }} → {{ $b->schedule->route->destination_city ?? '' }}</div>
                            <div class="text-muted small">
                                {{ $b->schedule?->bus?->fleet_code ?? '-' }} &bull;
                                {{ $b->schedule?->departure_at?->format('d M Y H:i') ?? '-' }}
                            </div>
                        </td>
                        <td>{{ $b->seats->pluck('seat_number')->implode(', ') }}</td>
                        <td class="fw-semibold">Rp{{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $stBadge }}">{{ $stLabel }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $bookings->links() }}</div>
</div>
@endsection
