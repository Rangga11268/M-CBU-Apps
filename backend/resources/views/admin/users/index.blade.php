@extends('admin.layouts.app')

@section('title', 'Pengguna & Kru')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Tambah Akun Baru</h3>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="crew">Kru (Driver / Kondektur)</option>
                        <option value="passenger">Penumpang</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Akun</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Daftar Pengguna</h3>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.users.index') }}" class="btn {{ !$role ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                    <a href="{{ route('admin.users.index', ['role' => 'crew']) }}" class="btn {{ $role === 'crew' ? 'btn-primary' : 'btn-outline-secondary' }}">Kru</a>
                    <a href="{{ route('admin.users.index', ['role' => 'passenger']) }}" class="btn {{ $role === 'passenger' ? 'btn-primary' : 'btn-outline-secondary' }}">Penumpang</a>
                    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn {{ $role === 'admin' ? 'btn-primary' : 'btn-outline-secondary' }}">Admin</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $u->name }}</div>
                                <div class="text-muted small">{{ $u->phone ?? '-' }}</div>
                            </td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <span class="badge {{ $u->role === 'crew' ? 'bg-blue-lt' : ($u->role === 'admin' ? 'bg-amber-lt' : 'bg-green-lt') }}">
                                    {{ strtoupper($u->role) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
            <div class="card-footer">{{ $users->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
