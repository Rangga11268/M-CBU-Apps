@extends('admin.layouts.app')

@section('title', 'Detail Transaksi ' . $booking->booking_code)

@php
    $statusLabels = [
        'pending_payment' => ['Pending', 'bg-amber-lt'],
        'paid' => ['Lunas', 'bg-green-lt'],
        'checked_in' => ['Checked-in', 'bg-blue-lt'],
        'expired' => ['Expired', 'bg-secondary-lt'],
        'cancelled' => ['Dibatalkan', 'bg-red-lt'],
    ];
    [$stLabel, $stBadge] = $statusLabels[$booking->status] ?? [$booking->status, 'bg-secondary-lt'];
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <h3 class="card-title mb-0">Booking {{ $booking->booking_code }}</h3>
                    <span class="badge {{ $stBadge }}">{{ $stLabel }}</span>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="text-muted small">Pemesan</div>
                        <div class="fw-bold">{{ $booking->user->name ?? '-' }}</div>
                        <div class="small">{{ $booking->user->email ?? '-' }} &bull; {{ $booking->user->phone ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Rute &amp; Armada</div>
                        <div class="fw-bold">{{ $booking->schedule->route->origin_city ?? '' }} → {{ $booking->schedule->route->destination_city ?? '' }}</div>
                        <div class="small">
                            {{ $booking->schedule?->bus?->operator_brand ?? '' }} {{ $booking->schedule?->bus?->fleet_code ?? '-' }} &bull;
                            {{ $booking->schedule?->departure_at?->format('d M Y H:i') ?? '-' }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Titik Naik</div>
                        <div class="fw-semibold">{{ $booking->pickupStop->stop_name ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Titik Turun</div>
                        <div class="fw-semibold">{{ $booking->dropoffStop->stop_name ?? '-' }}</div>
                    </div>
                </div>

                <h4 class="mb-2">Daftar Penumpang &amp; Kursi</h4>
                <div class="table-responsive border rounded mb-3">
                    <table class="table table-vcenter mb-0">
                        <thead>
                            <tr>
                                <th>Kursi</th>
                                <th>Nama Penumpang</th>
                                <th>No. HP</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->seats as $seat)
                                <tr>
                                    <td class="fw-bold">{{ $seat->seat_number }}</td>
                                    <td>{{ $seat->passenger_name }}</td>
                                    <td>{{ $seat->passenger_phone }}</td>
                                    <td>{{ $seat->passenger_gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                    <div class="h3 mb-0">Total: Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                    <div class="d-flex gap-2">
                        @if($booking->status === 'pending_payment')
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="paid">
                                <button type="submit" class="btn btn-success">Konfirmasi Lunas</button>
                            </form>
                        @endif
                        @if($booking->status === 'paid')
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="checked_in">
                                <button type="submit" class="btn btn-primary">Tandai Check-in</button>
                            </form>
                        @endif
                        @if(in_array($booking->status, ['pending_payment', 'paid']))
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" onsubmit="return confirm('Batalkan booking {{ $booking->booking_code }}?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-outline-danger">Batalkan Booking</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
