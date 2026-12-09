<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Login Admin — M-CBU Apps</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta21/dist/css/tabler.min.css">
    <style>
        .btn-amber {
            background-color: #F6B922;
            color: #0F172A;
            font-weight: 700;
            border: none;
            border-radius: 10px;
        }
        .btn-amber:hover {
            background-color: #E0A615;
            color: #0F172A;
        }
        .hero-side {
            background:
                linear-gradient(180deg, rgba(13, 59, 142, 0.35) 0%, rgba(8, 38, 94, 0.88) 100%),
                url("{{ asset('images/login-bg.png') }}?v=2") center / cover no-repeat;
        }
    </style>
</head>
<body class="d-flex flex-column bg-white">
<div class="row g-0 flex-fill min-vh-100">
    <!-- Kiri: Form Login -->
    <div class="col-12 col-lg-5 col-xl-4 d-flex flex-column justify-content-center px-4 px-sm-5 py-5 bg-white">
        <div class="mx-auto w-100" style="max-width: 380px;">
            <div class="d-inline-flex align-items-center gap-3 px-3 py-2 rounded-3 mb-4" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                <img src="{{ asset('images/mgi-logo.svg') }}" alt="MGI" style="height: 30px; width: auto; object-fit: contain;">
                <span style="width: 1px; height: 22px; background: #CBD5E1;"></span>
                <img src="{{ asset('images/cbu-logo.png') }}" alt="CBU" style="height: 28px; width: auto; object-fit: contain;">
            </div>

            <h1 class="h2 mb-1" style="color: #0D3B8E; font-weight: 800;">Masuk Panel Admin</h1>
            <p class="text-muted small mb-4">Kelola armada, jadwal keberangkatan, dan transaksi tiket M-CBU Apps.</p>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', 'admin@cbu.test') }}" class="form-control" placeholder="admin@cbu.test" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-amber w-100 py-2">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="text-muted small mt-5">
                &copy; {{ date('Y') }} PT Maya Gapura Intan &amp; Cahaya Bakti Utama
            </div>
        </div>
    </div>

    <!-- Kanan: Gambar Armada MGI -->
    <div class="col-12 col-lg-7 col-xl-8 d-none d-lg-flex flex-column justify-content-end p-5 hero-side text-white">
        <div style="max-width: 520px;">
            <span class="badge bg-warning text-dark fw-bold mb-2">MGI • CBU</span>
            <h2 class="display-6 fw-bold mb-2">Sistem Operasional Tiket AKAP &amp; AKDP</h2>
            <p class="text-white-50 mb-0">Terintegrasi langsung dengan aplikasi penumpang &amp; petugas check-in M-CBU Apps.</p>
        </div>
    </div>
</div>
</body>
</html>
