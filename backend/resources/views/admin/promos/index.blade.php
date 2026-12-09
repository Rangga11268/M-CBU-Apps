@extends('admin.layouts.app')

@section('title', 'Manajemen Promo')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Tambah Promo</h3></div>
            <form method="POST" action="{{ route('admin.promos.store') }}" class="card-body">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Judul Promo</label>
                    <input type="text" name="title" class="form-control" placeholder="Hemat Bandung – Bogor" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Subjudul / Keterangan</label>
                    <input type="text" name="subtitle" class="form-control" placeholder="Tarif mulai Rp95.000 setiap hari" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kode Promo</label>
                    <input type="text" name="code" class="form-control" placeholder="MCBU20" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Diskon (%)</label>
                    <input type="number" name="discount_percent" class="form-control" value="20" min="1" max="90" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Berlaku Sampai (Opsional)</label>
                    <input type="date" name="expires_at" class="form-control">
                </div>
                <button type="submit" class="btn btn-amber w-100">Simpan Promo</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>Kode</th><th>Judul</th><th>Diskon</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($promos as $promo)
                            <tr>
                                <td><span class="badge bg-primary text-white">{{ $promo->code }}</span></td>
                                <td>
                                    <div class="fw-bold">{{ $promo->title }}</div>
                                    <div class="text-muted small">{{ $promo->subtitle }}</div>
                                </td>
                                <td>{{ $promo->discount_percent }}%</td>
                                <td><span class="badge bg-green-lt">{{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" onsubmit="return confirm('Hapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada promo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
