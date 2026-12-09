@extends('admin.layouts.app')

@section('title', 'Rute & Titik Agen')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Tambah Rute &amp; Agen</h3></div>
            <form method="POST" action="{{ route('admin.routes.store') }}" class="card-body">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Kota Asal</label>
                    <input type="text" name="origin_city" class="form-control" placeholder="Bandung" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kota Tujuan</label>
                    <input type="text" name="destination_city" class="form-control" placeholder="Bogor" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Estimasi Durasi (menit)</label>
                    <input type="number" name="estimated_duration_minutes" class="form-control" value="180" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Titik Naik (pisahkan koma)</label>
                    <input type="text" name="pickup_stops" class="form-control" placeholder="Term. Leuwipanjang, Rest Area KM 125" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Titik Turun (pisahkan koma)</label>
                    <input type="text" name="dropoff_stops" class="form-control" placeholder="Term. Baranangsiang" required>
                </div>
                <button type="submit" class="btn btn-amber w-100">Simpan Rute</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>PO</th><th>Asal</th><th>Tujuan</th><th>Durasi</th><th>Titik Naik / Turun</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($routes as $route)
                            @php
                                $brands = $route->schedules->pluck('bus.operator_brand')->filter()->unique();
                            @endphp
                            <tr>
                                <td>
                                    @forelse($brands as $brand)
                                        <span class="badge {{ $brand === 'MGI' ? 'bg-primary text-white' : 'bg-success text-white' }}">{{ $brand }}</span>
                                    @empty
                                        <span class="badge bg-secondary-lt">-</span>
                                    @endforelse
                                </td>
                                <td class="fw-bold">{{ $route->origin_city }}</td>
                                <td class="fw-bold">{{ $route->destination_city }}</td>
                                <td>{{ $route->estimated_duration_minutes }} mnt</td>
                                <td class="text-muted small">{{ $route->stops->pluck('stop_name')->implode(' → ') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.routes.destroy', $route) }}" onsubmit="return confirm('Hapus rute ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
