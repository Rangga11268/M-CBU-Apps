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

<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2">
            @if($role)<input type="hidden" name="role" value="{{ $role }}">@endif
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama, email, HP...">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
        </form>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.users.index') }}" class="btn {{ !$role ? 'btn-dark' : 'btn-light border text-secondary' }}">Semua</a>
                <a href="{{ route('admin.users.index', ['role' => 'crew']) }}" class="btn {{ $role === 'crew' ? 'btn-dark' : 'btn-light border text-secondary' }}">Kru</a>
                <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn {{ $role === 'admin' ? 'btn-dark' : 'btn-light border text-secondary' }}">Staff Web</a>
                <a href="{{ route('admin.users.index', ['role' => 'passenger']) }}" class="btn {{ $role === 'passenger' ? 'btn-dark' : 'btn-light border text-secondary' }}">Penumpang</a>
            </div>
            <a href="{{ route('admin.users.export', ['role' => $role, 'q' => $search]) }}" class="btn btn-outline-success">
                <i class="ti ti-download me-1"></i> Export CSV
            </a>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importUsersModal">
                <i class="ti ti-upload me-1"></i> Import CSV
            </button>
            <a href="{{ route('admin.users.create') }}" class="btn btn-amber">+ Tambah Akun</a>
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
                        <div class="btn-list flex-nowrap justify-content-end">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline-primary">Edit</a>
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

<div class="modal fade" id="importUsersModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.users.import') }}" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Import Data Pengguna (CSV)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pilih File CSV</label>
                    <input type="file" name="file" accept=".csv,text/csv" class="form-control" required>
                </div>
                <div class="alert alert-info mb-0 small">
                    <div class="fw-bold mb-1">Format Kolom CSV (baris pertama header):</div>
                    <code>name,email,phone,role,password</code>
                    <div class="mt-1">Role: <code>crew</code>, <code>admin</code>, atau <code>passenger</code>. Jika password kosong, otomatis diisi <code>mcbu12345</code>.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Import Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection
