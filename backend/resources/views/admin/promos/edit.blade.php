@extends('admin.layouts.app')

@section('title', 'Edit Promo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Edit Promo {{ $promo->code }}</h3>
                <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
            <form method="POST" action="{{ route('admin.promos.update', $promo) }}" enctype="multipart/form-data" class="card-body">
                @csrf
                @method('PUT')
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Judul Promo</label>
                        <input type="text" name="title" value="{{ old('title', $promo->title) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kode Promo</label>
                        <input type="text" name="code" value="{{ old('code', $promo->code) }}" class="form-control text-uppercase" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Diskon (%)</label>
                        <input type="number" name="discount_percent" value="{{ old('discount_percent', $promo->discount_percent) }}" class="form-control" min="1" max="90" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan Singkat</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $promo->subtitle) }}" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Berlaku Sampai (Opsional)</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at', $promo->expires_at?->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ganti Banner Promo (Opsional, maks 2MB)</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        @if($promo->image_url)
                            <div class="mt-2">
                                <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="rounded" style="height: 60px; object-fit: cover;">
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->is_active))>
                        <span class="form-check-label">Promo Aktif</span>
                    </label>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
