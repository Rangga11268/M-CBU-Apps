@extends('admin.layouts.app')

@section('title', 'Tambah Loket / Agen')

@section('content')
<div class="card" style="max-width: 680px;">
    <div class="card-header">
        <h3 class="card-title">Tambah Loket / Agen Baru</h3>
    </div>
    <form method="POST" action="{{ route('admin.counters.store') }}" class="card-body">
        @csrf
        <div class="mb-3">
            <label class="form-label">Operator PO</label>
            <select name="brand" class="form-select" required>
                <option value="MGI" {{ old('brand') === 'MGI' ? 'selected' : '' }}>MGI (Maya Gapura Intan)</option>
                <option value="CBU" {{ old('brand') === 'CBU' ? 'selected' : '' }}>CBU (Cahaya Bakti Utama)</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Loket / Agen</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="cth: Loket Terminal Baranangsiang" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kota / Kabupaten</label>
            <input type="text" name="city" value="{{ old('city') }}" class="form-control" placeholder="cth: Bogor" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <input type="text" name="address" value="{{ old('address') }}" class="form-control" placeholder="Jl. Pajajaran, Baranangsiang...">
        </div>
        <div class="mb-3">
            <label class="form-label">Jam Operasional</label>
            <input type="text" name="open_hours" value="{{ old('open_hours', '04:00 – 22:00 WIB') }}" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Telepon / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx">
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.counters.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Loket</button>
        </div>
    </form>
</div>
@endsection
