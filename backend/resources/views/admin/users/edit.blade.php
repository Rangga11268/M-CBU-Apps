@extends('admin.layouts.app')

@section('title', 'Edit Akun: ' . $user->name)

@section('content')
<div class="card" style="max-width: 680px;">
    <div class="card-header">
        <h3 class="card-title">Edit Akun: {{ $user->name }}</h3>
    </div>
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card-body">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email Login</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. WhatsApp / HP</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Role &amp; Hak Akses</label>
            <select name="role" class="form-select" required>
                <option value="crew" {{ old('role', $user->role) === 'crew' ? 'selected' : '' }}>Kru Lapangan (Akses Mobile Crew Scanner)</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin / Staff (Akses Web Admin Panel)</option>
                <option value="passenger" {{ old('role', $user->role) === 'passenger' ? 'selected' : '' }}>Penumpang (Akses Mobile App)</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Reset Password <span class="text-muted small">(kosongkan jika tidak ingin mengubah)</span></label>
            <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
