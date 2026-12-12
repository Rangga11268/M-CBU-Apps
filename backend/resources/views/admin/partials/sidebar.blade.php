<style>
    #sidebar-menu .nav-link {
        border-radius: 8px;
        margin: 0 8px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    #sidebar-menu .nav-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }
    #sidebar-menu .nav-item.active .nav-link {
        background: #ffffff;
        color: #064e3b;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }
    #sidebar-menu .nav-item.active .nav-link .nav-link-icon {
        color: #064e3b;
    }
</style>
<aside class="navbar navbar-vertical navbar-expand-lg navbar-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <h1 class="navbar-brand navbar-brand-autodark py-3">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center gap-1 bg-white px-2 py-1 rounded-2">
                    <img src="{{ asset('images/mgi-logo.svg') }}" alt="MGI" style="height: 18px; width: auto; max-width: 52px; object-fit: contain;">
                    <img src="{{ asset('images/cbu-logo.png') }}" alt="CBU" style="height: 18px; width: auto; max-width: 52px; object-fit: contain;">
                </span>
                <span class="fs-4 fw-bold">M-CBU</span>
            </a>
        </h1>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-2 gap-1">
                <li class="nav-item px-3 pt-2 pb-1">
                    <span class="text-uppercase text-white-50 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em;">Menu Utama</span>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.dashboard') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-home"></i></span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item px-3 pt-3 pb-1">
                    <span class="text-uppercase text-white-50 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em;">Operasional</span>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.buses.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.buses.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-bus"></i></span>
                        <span class="nav-link-title">Armada Bus</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.routes.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.routes.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-route"></i></span>
                        <span class="nav-link-title">Rute &amp; Titik Agen</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.counters.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.counters.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-building-store"></i></span>
                        <span class="nav-link-title">Loket &amp; Agen</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.schedules.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-calendar-time"></i></span>
                        <span class="nav-link-title">Jadwal Keberangkatan</span>
                    </a>
                </li>

                <li class="nav-item px-3 pt-3 pb-1">
                    <span class="text-uppercase text-white-50 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.08em;">Transaksi</span>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.bookings.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-ticket"></i></span>
                        <span class="nav-link-title">Transaksi Tiket</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.promos.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-discount-2"></i></span>
                        <span class="nav-link-title">Promo</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.reports.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-chart-bar"></i></span>
                        <span class="nav-link-title">Laporan</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.users.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-users"></i></span>
                        <span class="nav-link-title">Pengguna & Kru</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <a class="nav-link py-2" href="{{ route('admin.profile.edit') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-user-cog"></i></span>
                        <span class="nav-link-title">Profil Admin</span>
                    </a>
                </li>
            </ul>

            <div class="mt-auto p-3 border-top border-white border-opacity-10">
                <div class="text-white-50 mb-3 px-1 small">{{ auth()->user()->name ?? 'Admin MGI-CBU' }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="ti ti-logout me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
