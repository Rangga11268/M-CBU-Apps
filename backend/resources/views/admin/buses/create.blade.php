@extends('admin.layouts.app')

@section('title', 'Tambah Armada Bus')

@php
    $facilityOptions = ['AC', 'Reclining Seat', 'Bagasi', 'Toilet', 'USB', 'WiFi'];
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Tambah Armada Baru</h3>
                <a href="{{ route('admin.buses.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <form method="POST" action="{{ route('admin.buses.store') }}" enctype="multipart/form-data" class="card-body">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Lambung</label>
                        <input type="text" name="fleet_code" value="{{ old('fleet_code') }}" class="form-control" placeholder="CBU-03" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Plat Nomor</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" class="form-control" placeholder="D 7803 DD" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Brand</label>
                        <select name="operator_brand" class="form-select">
                            <option value="MGI" @selected(old('operator_brand') === 'MGI')>MGI</option>
                            <option value="CBU" @selected(old('operator_brand') === 'CBU')>CBU</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kelas Bus</label>
                        <select name="bus_class" id="bus-class-select" class="form-select" required>
                            <option value="AC Bisnis 2-2" @selected(old('bus_class', 'AC Bisnis 2-2') === 'AC Bisnis 2-2')>AC Bisnis 2-2 (40 Kursi)</option>
                            <option value="AC Ekonomi 2-3" @selected(old('bus_class') === 'AC Ekonomi 2-3')>AC Ekonomi 2-3 (50 Kursi)</option>
                            <option value="Executive 2-2" @selected(old('bus_class') === 'Executive 2-2')>Executive 2-2 (32 Kursi)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Layout</label>
                        <input type="text" name="seat_config" id="seat-config-input" value="{{ old('seat_config', '2-2') }}" class="form-control bg-light" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kursi</label>
                        <input type="number" name="total_seats" id="total-seats-input" value="{{ old('total_seats', 40) }}" class="form-control bg-light" readonly>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Foto Armada (Opsional, maks 2MB)</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Detail / Catatan Singkat (Opsional)</label>
                        <input type="text" name="description" value="{{ old('description') }}" class="form-control" placeholder="Karoseri Adiputro Jetbus 5, legrest nyaman">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Fasilitas</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($facilityOptions as $fac)
                            <label class="form-check form-check-inline m-0">
                                <input class="form-check-input" type="checkbox" name="facilities[]" value="{{ $fac }}" @checked(in_array($fac, old('facilities', ['AC', 'Reclining Seat', 'Bagasi'])))>
                                <span class="form-check-label">{{ $fac }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.buses.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-amber">Simpan Armada</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
const busPresets = {
    'AC Bisnis 2-2': { config: '2-2', seats: 40 },
    'AC Ekonomi 2-3': { config: '2-3', seats: 50 },
    'Executive 2-2': { config: '2-2', seats: 32 },
};
document.getElementById('bus-class-select').addEventListener('change', (e) => {
    const preset = busPresets[e.target.value];
    if (preset) {
        document.getElementById('seat-config-input').value = preset.config;
        document.getElementById('total-seats-input').value = preset.seats;
    }
});
</script>
@endsection
