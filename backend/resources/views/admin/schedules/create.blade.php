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
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Jalan</label>
                        <input type="date" name="departure_date" value="{{ old('departure_date', now()->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam Berangkat</label>
                        <input type="time" name="departure_time" value="{{ old('departure_time', '06:00') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Harga per Kursi (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', 95000) }}" class="form-control" min="10000" step="1000" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Pola Hari Keberangkatan</label>
                        <select name="repeat_mode" class="form-select" id="repeat-mode">
                            <option value="once" @selected(old('repeat_mode', 'once') === 'once')>Sekali (Tanggal di atas saja)</option>
                            <option value="daily" @selected(old('repeat_mode') === 'daily')>Setiap Hari</option>
                            <option value="weekdays" @selected(old('repeat_mode') === 'weekdays')>Hari Kerja (Senin – Jumat)</option>
                            <option value="weekends" @selected(old('repeat_mode') === 'weekends')>Akhir Pekan (Sabtu – Minggu)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rentang (Hari)</label>
                        <input type="number" name="repeat_days" value="{{ old('repeat_days', 7) }}" class="form-control" min="1" max="30">
                    </div>
                </div>
                <div class="row g-3 mb-4 align-items-end">
                    <div class="col-md-6">
                        <label class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_round_trip" value="1" @checked(old('is_round_trip'))>
                            <span class="form-check-label fw-semibold">Buat Jadwal Pulang (PP) otomatis jika rute balik tersedia</span>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jam Berangkat Pulang (PP)</label>
                        <input type="time" name="return_time" value="{{ old('return_time', '15:00') }}" class="form-control">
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
