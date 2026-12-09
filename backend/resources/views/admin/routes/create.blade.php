@extends('admin.layouts.app')

@section('title', 'Tambah Rute & Titik Agen')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Tambah Rute &amp; Titik Agen</h3>
                <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <form method="POST" action="{{ route('admin.routes.store') }}" class="card-body">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label class="form-label">Kota Asal</label>
                        <input type="text" name="origin_city" value="{{ old('origin_city') }}" class="form-control" placeholder="Bandung" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Kota Tujuan</label>
                        <input type="text" name="destination_city" value="{{ old('destination_city') }}" class="form-control" placeholder="Bogor" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Durasi (mnt)</label>
                        <input type="number" name="estimated_duration_minutes" value="{{ old('estimated_duration_minutes', 180) }}" class="form-control" min="30" max="1440" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Titik Naik (Pickup)</label>
                            <button type="button" class="btn btn-outline-primary" onclick="addStopRow('pickup-list', 'pickup_stops[]', 'Term. Leuwipanjang')">+ Tambah</button>
                        </div>
                        <div id="pickup-list" class="d-flex flex-column gap-2">
                            <div class="input-group">
                                <input type="text" name="pickup_stops[]" class="form-control" placeholder="Term. Leuwipanjang" required>
                                <button type="button" class="btn btn-outline-danger" onclick="removeStopRow(this)">&times;</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Titik Turun (Dropoff)</label>
                            <button type="button" class="btn btn-outline-primary" onclick="addStopRow('dropoff-list', 'dropoff_stops[]', 'Term. Baranangsiang')">+ Tambah</button>
                        </div>
                        <div id="dropoff-list" class="d-flex flex-column gap-2">
                            <div class="input-group">
                                <input type="text" name="dropoff_stops[]" class="form-control" placeholder="Term. Baranangsiang" required>
                                <button type="button" class="btn btn-outline-danger" onclick="removeStopRow(this)">&times;</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-amber">Simpan Rute</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addStopRow(containerId, inputName, placeholder) {
    const container = document.getElementById(containerId);
    const row = document.createElement('div');
    row.className = 'input-group';
    row.innerHTML = `<input type="text" name="${inputName}" class="form-control" placeholder="${placeholder}" required>
        <button type="button" class="btn btn-outline-danger" onclick="removeStopRow(this)">&times;</button>`;
    container.appendChild(row);
}

function removeStopRow(btn) {
    const container = btn.closest('.d-flex');
    if (container.children.length > 1) {
        btn.closest('.input-group').remove();
    }
}
</script>
@endsection
