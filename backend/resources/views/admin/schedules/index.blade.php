@extends('admin.layouts.app')

@section('title', 'Jadwal Keberangkatan')

@php
    $statusLabels = [
        'scheduled' => ['Terjadwal', 'bg-blue-lt'],
        'boarding' => ['Boarding', 'bg-amber-lt'],
        'departed' => ['Berangkat', 'bg-indigo-lt'],
        'arrived' => ['Tiba', 'bg-green-lt'],
        'cancelled' => ['Dibatalkan', 'bg-red-lt'],
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('admin.schedules.index') }}" data-realtime-filter class="d-flex flex-wrap gap-2 align-items-center">
            <select name="brand" class="form-select form-select" style="width: 100px;">
                <option value="">PO</option>
                <option value="MGI" @selected($brand === 'MGI')>MGI</option>
                <option value="CBU" @selected($brand === 'CBU')>CBU</option>
            </select>
            <select name="route_id" class="form-select form-select" style="width: 210px;">
                <option value="">Semua Rute</option>
                @foreach($routes as $r)
                    <option value="{{ $r->id }}" @selected((string) $routeId === (string) $r->id)>{{ $r->origin_city }} → {{ $r->destination_city }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select" style="width: 130px;">
                <option value="">Semua Status</option>
                @foreach($statusLabels as $key => [$label, $badge])
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" class="form-control form-control" style="width: 150px;">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if($brand || $routeId || $status || $date)
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-amber">+ Buat Jadwal</a>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>PO &amp; Armada</th>
                    <th>Rute &amp; Waktu</th>
                    <th>Okupansi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $s)
                    @php
                        [$stLabel, $stBadge] = $statusLabels[$s->status] ?? [$s->status, 'bg-secondary-lt'];
                        $totalSeats = $s->bus->total_seats ?? 40;
                        $occupied = $s->occupied_seats_count ?? 0;
                    @endphp
                    <tr>
                        <td>
                            <span class="badge {{ $s->bus->operator_brand === 'MGI' ? 'bg-primary text-white' : 'bg-success text-white' }}">
                                {{ $s->bus->operator_brand }}
                            </span>
                            <span class="fw-bold ms-1">{{ $s->bus->fleet_code }}</span>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $s->route->origin_city }} → {{ $s->route->destination_city }}</div>
                            <div class="text-muted small">
                                {{ $s->departure_at->locale('id')->translatedFormat('l, d M Y') }} &bull;
                                <strong>{{ $s->departure_at->format('H:i') }}</strong>
                                @if($s->arrival_estimate_at)
                                    → {{ $s->arrival_estimate_at->format('H:i') }}
                                @endif
                                &bull; {{ $s->departure_at->isWeekend() ? 'Akhir Pekan' : 'Hari Kerja' }}
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $occupied }} / {{ $totalSeats }} kursi</div>
                            <div class="progress progress-xs mt-1" style="width: 80px;">
                                <div class="progress-bar bg-primary" style="width: {{ $totalSeats > 0 ? min(100, round(($occupied / $totalSeats) * 100)) : 0 }}%"></div>
                            </div>
                        </td>
                        <td class="fw-semibold">Rp{{ number_format($s->price, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $stBadge }}">{{ $stLabel }}</span></td>
                        <td class="text-end">
                            <div class="btn-list flex-nowrap justify-content-end">
                                <a href="{{ route('admin.schedules.edit', $s) }}" class="btn btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.schedules.destroy', $s) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada jadwal ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $schedules->links() }}</div>
</div>
@endsection
