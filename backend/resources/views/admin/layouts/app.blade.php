<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>@yield('title', 'Admin Panel') — M-CBU Apps</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta21/dist/css/tabler.min.css">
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
    <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark" data-bs-theme="dark">
        <div class="container-fluid">
            <h1 class="navbar-brand navbar-brand-autodark py-3">
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center gap-1 bg-white px-2 py-1 rounded">
                        <img src="{{ asset('images/mgi-logo.svg') }}" alt="MGI" height="22">
                        <img src="{{ asset('images/cbu-logo.png') }}" alt="CBU" height="22">
                    </span>
                    <span>Admin</span>
                </a>
            </h1>
            <div class="collapse navbar-collapse" id="sidebar-menu">
                <ul class="navbar-nav pt-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <span class="nav-link-title">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.buses.*') ? 'active' : '' }}" href="{{ route('admin.buses.index') }}">
                            <span class="nav-link-title">Armada Bus</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.routes.*') ? 'active' : '' }}" href="{{ route('admin.routes.index') }}">
                            <span class="nav-link-title">Rute &amp; Titik Agen</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}" href="{{ route('admin.schedules.index') }}">
                            <span class="nav-link-title">Jadwal Keberangkatan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                            <span class="nav-link-title">Transaksi Tiket</span>
                        </a>
                    </li>
                </ul>
                <div class="mt-auto p-3">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light w-100 btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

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
