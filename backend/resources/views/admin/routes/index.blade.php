@extends('admin.layouts.app')

@section('title', 'Rute & Titik Agen')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('admin.routes.index') }}" data-realtime-filter class="d-flex gap-2 align-items-center">
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control" placeholder="Cari kota asal atau tujuan..." style="width: 240px;">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($q)
                <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.routes.create') }}" class="btn btn-amber">+ Tambah Rute</a>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>PO</th>
                    <th>Rute &amp; Durasi</th>
                    <th>Titik Naik &amp; Turun</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($routes as $route)
                    @php
                        $brands = $route->schedules->pluck('bus.operator_brand')->filter()->unique();
                        $pickups = $route->stops->where('stop_type', 'pickup');
                        $dropoffs = $route->stops->where('stop_type', 'dropoff');
                    @endphp
                    <tr>
                        <td>
                            @forelse($brands as $brand)
                                <span class="badge {{ $brand === 'MGI' ? 'bg-primary text-white' : 'bg-success text-white' }}">{{ $brand }}</span>
                            @empty
                                <span class="badge bg-secondary-lt">-</span>
                            @endforelse
                        </td>
                        <td>
                            <div class="fw-bold">{{ $route->origin_city }} → {{ $route->destination_city }}</div>
                            <div class="text-muted small">{{ intdiv($route->estimated_duration_minutes, 60) }}j {{ $route->estimated_duration_minutes % 60 }}m ({{ $route->estimated_duration_minutes }} mnt)</div>
                        </td>
                        <td>
                            <div class="mb-1">
                                <span class="text-muted small me-1">Naik:</span>
                                @foreach($pickups as $stop)
                                    <span class="badge bg-azure-lt">{{ $stop->stop_name }}</span>
                                @endforeach
                            </div>
                            <div>
                                <span class="text-muted small me-1">Turun:</span>
                                @foreach($dropoffs as $stop)
                                    <span class="badge bg-amber-lt">{{ $stop->stop_name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.routes.toggle', $route) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $route->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                    {{ $route->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="btn-list flex-nowrap justify-content-end">
                                <a href="{{ route('admin.routes.edit', $route) }}" class="btn btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.routes.destroy', $route) }}" onsubmit="return confirm('Hapus rute {{ $route->origin_city }} → {{ $route->destination_city }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada rute ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
