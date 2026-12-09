@extends('admin.layouts.app')

@section('title', 'Buat Jadwal Keberangkatan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Buat Jadwal Keberangkatan</h3>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <form method="POST" action="{{ route('admin.schedules.store') }}" class="card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select" required>
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}" @selected(old('route_id') == $r->id)>{{ $r->origin_city }} → {{ $r->destination_city }} ({{ $r->estimated_duration_minutes }} mnt)</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Armada (Aktif)</label>
                    <select name="bus_id" class="form-select" required>
                        @foreach($buses as $b)
                            <option value="{{ $b->id }}" @selected(old('bus_id') == $b->id)>[{{ $b->operator_brand }}] {{ $b->fleet_code }} — {{ $b->bus_class }} ({{ $b->total_seats }} kursi)</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Berangkat</label>
                        <input type="datetime-local" name="departure_at" value="{{ old('departure_at') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga per Kursi (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', 95000) }}" class="form-control" min="10000" step="1000" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-amber">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
