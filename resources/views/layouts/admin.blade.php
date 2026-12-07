<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard - Candy\'s Barbershop')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-box">
            <div class="brand-icon">C</div>
            <div>
                <div class="fw-bold">Candy's</div>
                <div class="brand-subtitle">BARBERSHOP ADMIN</div>
            </div>
        </div>

        <div class="px-3 pt-4 pb-2">
            <small class="text-uppercase text-white-50 fw-semibold">Menu Utama</small>
        </div>

        <nav class="nav-admin">

            @if(Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    Dashboard
                </a>
            @endif

            @if(Route::has('admin.bookings.index'))
                <a href="{{ route('admin.bookings.index') }}"
                   class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    Data Booking
                </a>
            @endif

            @if(Route::has('admin.barbers.index'))
                <a href="{{ route('admin.barbers.index') }}"
                   class="nav-link {{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    Data Barber
                </a>
            @endif

            @if(Route::has('admin.services.index'))
                <a href="{{ route('admin.services.index') }}"
                   class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="bi bi-scissors"></i>
                    Data Layanan
                </a>
            @endif

            @if(Route::has('admin.shifts.index'))
                <a href="{{ route('admin.shifts.index') }}"
                   class="nav-link {{ request()->routeIs('admin.shifts.*') ? 'active' : '' }}">
                    <i class="bi bi-clock"></i>
                    Jadwal Shift
                </a>
            @endif

            @if(Route::has('admin.customers.index'))
                <a href="{{ route('admin.customers.index') }}"
                   class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Pelanggan
                </a>
            @endif

            @if(Route::has('admin.finances.index'))
                <a href="{{ route('admin.finances.index') }}"
                   class="nav-link {{ request()->routeIs('admin.finances.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    Keuangan
                </a>
            @endif

            @if(Route::has('admin.reports.index'))
                <a href="{{ route('admin.reports.index') }}"
                   class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    Laporan
                </a>
            @endif

        </nav>

        <div class="mt-auto p-3">
            <div class="sidebar-status-box rounded p-3">
                <div class="fw-semibold">Candy's Barbershop</div>
                <small class="text-white-50">Admin Panel</small>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <!-- TOPBAR -->
        <header class="topbar">
            <div>
                <h6 class="fw-bold mb-0">Admin Dashboard</h6>
                <small class="text-muted">Kelola operasional Candy's Barbershop</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                     style="width: 38px; height: 38px;">
                    <i class="bi bi-person-fill text-secondary"></i>
                </div>
                <div>
                    <div class="fw-semibold small">Administrator</div>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="p-4">
            @yield('content')
        </main>

    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
