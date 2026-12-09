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
            --tblr-primary: #0D3B8E;
            --tblr-primary-rgb: 13, 59, 142;
        }
        .navbar-vertical.navbar-dark {
            background: linear-gradient(180deg, #0D3B8E 0%, #08265E 100%);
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
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">@yield('title', 'Dashboard')</h2>
                    </div>
                    <div class="col-auto ms-auto text-muted small">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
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
</body>
</html>
