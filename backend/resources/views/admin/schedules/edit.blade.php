@extends('admin.layouts.app')

@section('title', 'Edit Jadwal Keberangkatan')

@php
    $statusOptions = [
        'scheduled' => 'Terjadwal',
        'boarding' => 'Boarding',
        'departed' => 'Berangkat',
        'arrived' => 'Tiba',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Edit Jadwal #{{ $schedule->id }}</h3>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="card-body">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select" required>
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}" @selected(old('route_id', $schedule->route_id) == $r->id)>{{ $r->origin_city }} → {{ $r->destination_city }} ({{ $r->estimated_duration_minutes }} mnt)</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Armada</label>
                    <select name="bus_id" class="form-select" required>
                        @foreach($buses as $b)
                            <option value="{{ $b->id }}" @selected(old('bus_id', $schedule->bus_id) == $b->id)>[{{ $b->operator_brand }}] {{ $b->fleet_code }} — {{ $b->bus_class }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Jalan</label>
                        <input type="date" name="departure_date" value="{{ old('departure_date', $schedule->departure_at->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam Berangkat</label>
                        <input type="time" name="departure_time" value="{{ old('departure_time', $schedule->departure_at->format('H:i')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Harga per Kursi (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $schedule->price) }}" class="form-control" min="10000" step="1000" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Status Jadwal</label>
                    <select name="status" class="form-select" required>
                        @foreach($statusOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $schedule->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
