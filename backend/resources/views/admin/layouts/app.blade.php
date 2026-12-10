<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>@yield('title', 'Admin Panel') — M-CBU Apps</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta21/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        :root {
            --tblr-primary: #0B4F36;
            --tblr-primary-rgb: 11, 79, 54;
            --tblr-secondary: #1D4ED8;
            --tblr-secondary-rgb: 29, 78, 216;
        }
        .navbar-vertical.navbar-dark {
            background: linear-gradient(180deg, #0B4F36 0%, #063323 100%);
        }
        .btn-amber {
            background-color: #F6B922;
            color: #0F172A;
            font-weight: 700;
            border: none;
        }
        .btn-amber:hover {
            background-color: #E0A615;
            color: #0F172A;
        }
    </style>
</head>
<body>
<div class="page">
    @include('admin.partials.sidebar')

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid px-4">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">@yield('title', 'Dashboard')</h2>
                    </div>
                    <div class="col-auto ms-auto">
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-primary">
                            <i class="ti ti-user me-1"></i> {{ auth()->user()->name ?? 'Admin' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-fluid px-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta21/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: @json(session('success')),
    timer: 2600,
    showConfirmButton: false,
    toast: true,
    position: 'top-end',
});
@endif

@if(session('error'))
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: @json(session('error')),
    confirmButtonColor: '#0B4F36',
});
@endif

@if($errors->any())
Swal.fire({
    icon: 'warning',
    title: 'Periksa Input',
    text: @json($errors->first()),
    confirmButtonColor: '#0B4F36',
});
@endif

document.querySelectorAll('form[onsubmit*="confirm("]').forEach((form) => {
    const raw = form.getAttribute('onsubmit') || '';
    const match = raw.match(/confirm\(['"](.+?)['"]\)/);
    const message = match ? match[1] : 'Yakin ingin melanjutkan tindakan ini?';
    form.removeAttribute('onsubmit');
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
<script>
document.querySelectorAll('form[data-realtime-filter]').forEach((form) => {
    let timer;
    form.querySelectorAll('input[type="text"]').forEach((input) => {
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => form.submit(), 350);
        });
    });
    form.querySelectorAll('select, input[type="date"]').forEach((el) => {
        el.addEventListener('change', () => form.submit());
    });
});
</script>
</body>
</html>
