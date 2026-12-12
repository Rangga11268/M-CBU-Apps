@extends('admin.layouts.app')

@section('title', 'Edit Loket: ' . $counter->name)

@section('content')
<div class="card" style="max-width: 680px;">
    <div class="card-header">
        <h3 class="card-title">Edit Loket: {{ $counter->name }}</h3>
    </div>
    <form method="POST" action="{{ route('admin.counters.update', $counter) }}" class="card-body">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Operator PO</label>
            <select name="brand" class="form-select" required>
                <option value="MGI" {{ old('brand', $counter->brand) === 'MGI' ? 'selected' : '' }}>MGI (Maya Gapura Intan)</option>
                <option value="CBU" {{ old('brand', $counter->brand) === 'CBU' ? 'selected' : '' }}>CBU (Cahaya Bakti Utama)</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Loket / Agen</label>
            <input type="text" name="name" value="{{ old('name', $counter->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kota / Kabupaten</label>
            <input type="text" name="city" value="{{ old('city', $counter->city) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <input type="text" name="address" value="{{ old('address', $counter->address) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Jam Operasional</label>
            <input type="text" name="open_hours" value="{{ old('open_hours', $counter->open_hours) }}" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Telepon / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $counter->phone) }}" class="form-control">
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.counters.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
