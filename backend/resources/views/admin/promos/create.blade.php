@extends('admin.layouts.app')

@section('title', 'Tambah Promo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Tambah Promo Baru</h3>
                <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <form method="POST" action="{{ route('admin.promos.store') }}" enctype="multipart/form-data" class="card-body">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Judul Promo</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Diskon Akhir Pekan" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kode Promo</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="form-control text-uppercase" placeholder="WEEKEND20" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Diskon (%)</label>
                        <input type="number" name="discount_percent" value="{{ old('discount_percent', 15) }}" class="form-control" min="1" max="90" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan Singkat</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="form-control" placeholder="Potongan 20% untuk semua rute MGI & CBU" required>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Berlaku Sampai (Opsional)</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Banner Promo (Opsional, maks 2MB)</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-amber">Simpan Promo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
