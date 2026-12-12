@extends('admin.layouts.app')

@section('title', 'Master Loket & Agen')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="{{ route('admin.counters.index') }}" class="d-flex gap-2">
            @if($brand)<input type="hidden" name="brand" value="{{ $brand }}">@endif
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama loket, kota, alamat...">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
        </form>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.counters.index') }}" class="btn {{ !$brand ? 'btn-dark' : 'btn-light border text-secondary' }}">Semua PO</a>
                <a href="{{ route('admin.counters.index', ['brand' => 'MGI']) }}" class="btn {{ $brand === 'MGI' ? 'btn-dark' : 'btn-light border text-secondary' }}">MGI</a>
                <a href="{{ route('admin.counters.index', ['brand' => 'CBU']) }}" class="btn {{ $brand === 'CBU' ? 'btn-dark' : 'btn-light border text-secondary' }}">CBU</a>
            </div>
            <a href="{{ route('admin.counters.create') }}" class="btn btn-amber">+ Tambah Loket</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>PO</th>
                    <th>Nama Loket / Agen</th>
                    <th>Kota &amp; Alamat</th>
                    <th>Jam Buka &amp; Kontak</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($counters as $c)
                <tr>
                    <td>
                        <span class="badge {{ $c->brand === 'MGI' ? 'bg-green-lt' : 'bg-blue-lt' }}">{{ $c->brand }}</span>
                    </td>
                    <td class="fw-bold">{{ $c->name }}</td>
                    <td>
                        <div class="fw-semibold">{{ $c->city }}</div>
                        <div class="text-muted small">{{ $c->address ?? '-' }}</div>
                    </td>
                    <td>
                        <div>{{ $c->open_hours }}</div>
                        <div class="text-muted small">{{ $c->phone ?? '-' }}</div>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.counters.toggle', $c) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $c->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <div class="btn-list flex-nowrap justify-content-end">
                            <a href="{{ route('admin.counters.edit', $c) }}" class="btn btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.counters.destroy', $c) }}" onsubmit="return confirm('Hapus loket {{ $c->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data loket / agen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($counters->hasPages())
    <div class="card-footer">{{ $counters->links() }}</div>
    @endif
</div>
@endsection
