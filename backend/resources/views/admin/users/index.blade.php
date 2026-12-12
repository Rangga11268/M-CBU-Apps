@extends('admin.layouts.app')

@section('title', 'Manajemen Karyawan, Kru & Pengguna')

@section('content')
<div class="row row-deck row-cards mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Staff / Admin Web</div>
                <div class="h1 mb-0 text-amber">{{ $counts['admin'] }}</div>
                <div class="text-muted small mt-1">Akses penuh Admin Panel Web</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Kru Lapangan (Driver/Kondektur)</div>
                <div class="h1 mb-0 text-blue">{{ $counts['crew'] }}</div>
                <div class="text-muted small mt-1">Akses Crew Scanner di Mobile</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Penumpang Terdaftar</div>
                <div class="h1 mb-0 text-green">{{ $counts['passenger'] }}</div>
                <div class="text-muted small mt-1">Akses Pemesanan Tiket Mobile</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Tambah Karyawan / Kru / User</h3>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Login</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role &amp; Hak Akses</label>
                    <select name="role" class="form-select" required>
                        <option value="crew">Kru Lapangan (Mobile Scanner)</option>
                        <option value="admin">Admin / Staff (Web Panel)</option>
                        <option value="passenger">Penumpang (Mobile App)</option>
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
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2">
                    @if($role)<input type="hidden" name="role" value="{{ $role }}">@endif
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama, email, HP...">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                </form>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.users.index') }}" class="btn {{ !$role ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                    <a href="{{ route('admin.users.index', ['role' => 'crew']) }}" class="btn {{ $role === 'crew' ? 'btn-primary' : 'btn-outline-secondary' }}">Kru</a>
                    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn {{ $role === 'admin' ? 'btn-primary' : 'btn-outline-secondary' }}">Staff Web</a>
                    <a href="{{ route('admin.users.index', ['role' => 'passenger']) }}" class="btn {{ $role === 'passenger' ? 'btn-primary' : 'btn-outline-secondary' }}">Penumpang</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Nama &amp; Kontak</th>
                            <th>Email</th>
                            <th>Role &amp; Akses</th>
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
                                @php
                                    $roleLabel = match($u->role) {
                                        'crew' => ['KRU MOBILE', 'bg-blue-lt'],
                                        'admin' => ['STAFF WEB', 'bg-amber-lt'],
                                        default => ['PENUMPANG', 'bg-green-lt'],
                                    };
                                @endphp
                                <span class="badge {{ $roleLabel[1] }}">{{ $roleLabel[0] }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}">Edit</button>
                                    @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Akun: {{ $u->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="name" value="{{ $u->name }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" value="{{ $u->email }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">No. WhatsApp / HP</label>
                                            <input type="text" name="phone" value="{{ $u->phone }}" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Role &amp; Hak Akses</label>
                                            <select name="role" class="form-select" required>
                                                <option value="crew" {{ $u->role === 'crew' ? 'selected' : '' }}>Kru Lapangan (Mobile Scanner)</option>
                                                <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin / Staff (Web Panel)</option>
                                                <option value="passenger" {{ $u->role === 'passenger' ? 'selected' : '' }}>Penumpang (Mobile App)</option>
                                            </select>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label">Reset Password <span class="text-muted small">(kosongkan jika tidak diubah)</span></label>
                                            <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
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
