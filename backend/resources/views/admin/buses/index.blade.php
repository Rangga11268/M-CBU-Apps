@extends('admin.layouts.app')

@section('title', 'Armada Bus')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('admin.buses.index') }}" data-realtime-filter class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control" placeholder="Cari kode, plat, atau kelas..." style="width: 220px;">
            <select name="brand" class="form-select form-select" style="width: 140px;">
                <option value="">Semua Brand</option>
                <option value="MGI" @selected($brand === 'MGI')>MGI</option>
                <option value="CBU" @selected($brand === 'CBU')>CBU</option>
            </select>
            <select name="status" class="form-select form-select" style="width: 140px;">
                <option value="">Semua Status</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if($q || $brand || $status)
                <a href="{{ route('admin.buses.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.buses.create') }}" class="btn btn-amber">+ Tambah Armada</a>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Kode &amp; Plat</th>
                    <th>Brand</th>
                    <th>Kelas &amp; Kursi</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buses as $bus)
                    @php
                        $config = $bus->seat_layout['config'] ?? '2-2';
                        $facs = $bus->facilities ?? [];
                    @endphp
                    <tr>
                        <td>
                            @if($bus->image_url)
                                <img src="{{ $bus->image_url }}" alt="{{ $bus->fleet_code }}" class="rounded" style="width: 72px; height: 44px; object-fit: cover;">
                            @else
                                <span class="badge bg-secondary-lt">Belum Ada</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $bus->fleet_code }}</div>
                            <div class="text-muted small">{{ $bus->plate_number }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $bus->operator_brand === 'MGI' ? 'bg-primary text-white' : 'bg-success text-white' }}">
                                {{ $bus->operator_brand }}
                            </span>
                        </td>
                        <td>
                            <div>{{ $bus->bus_class }}</div>
                            <div class="text-muted small">{{ $bus->total_seats }} kursi &bull; Layout {{ $config }}</div>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($facs as $f)
                                    <span class="badge bg-secondary-lt">{{ $f }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.buses.toggle', $bus) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $bus->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                    {{ $bus->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="btn-list flex-nowrap justify-content-end">
                                <a href="{{ route('admin.buses.edit', $bus) }}" class="btn btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.buses.destroy', $bus) }}" onsubmit="return confirm('Hapus armada {{ $bus->fleet_code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada armada yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
