@extends('admin.layouts.app')

@section('title', 'Tambah Akun Karyawan / Kru / User')

@section('content')
<div class="card" style="max-width: 680px;">
    <div class="card-header">
        <h3 class="card-title">Tambah Akun Baru</h3>
    </div>
    <form method="POST" action="{{ route('admin.users.store') }}" class="card-body">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email Login</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. WhatsApp / HP</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx">
        </div>
        <div class="mb-3">
            <label class="form-label">Role &amp; Hak Akses</label>
            <select name="role" class="form-select" required>
                <option value="crew" {{ old('role') === 'crew' ? 'selected' : '' }}>Kru Lapangan (Akses Mobile Crew Scanner)</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin / Staff (Akses Web Admin Panel)</option>
                <option value="passenger" {{ old('role') === 'passenger' ? 'selected' : '' }}>Penumpang (Akses Mobile App)</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Akun</button>
        </div>
    </form>
</div>
@endsection
