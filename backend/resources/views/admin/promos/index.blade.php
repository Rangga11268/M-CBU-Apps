@extends('admin.layouts.app')

@section('title', 'Manajemen Promo')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('admin.promos.index') }}" data-realtime-filter class="d-flex gap-2 align-items-center">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul atau kode promo..." style="width: 260px;">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($q)
                <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.promos.create') }}" class="btn btn-amber">+ Tambah Promo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Banner</th>
                    <th>Kode</th>
                    <th>Judul &amp; Keterangan</th>
                    <th>Diskon</th>
                    <th>Berlaku s/d</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($promos as $promo)
                    <tr>
                        <td>
                            @if($promo->image_url)
                                <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="rounded" style="width: 72px; height: 42px; object-fit: cover;">
                            @else
                                <span class="badge bg-secondary-lt">Tanpa Gambar</span>
                            @endif
                        </td>
                        <td><span class="badge bg-primary text-white fw-bold">{{ $promo->code }}</span></td>
                        <td>
                            <div class="fw-bold">{{ $promo->title }}</div>
                            <div class="text-muted small">{{ $promo->subtitle }}</div>
                        </td>
                        <td class="fw-bold text-success">{{ $promo->discount_percent }}%</td>
                        <td>{{ $promo->expires_at ? $promo->expires_at->format('d M Y') : 'Selamanya' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.promos.toggle', $promo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $promo->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                    {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="btn-list flex-nowrap justify-content-end">
                                <a href="{{ route('admin.promos.edit', $promo) }}" class="btn btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" onsubmit="return confirm('Hapus promo {{ $promo->code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
