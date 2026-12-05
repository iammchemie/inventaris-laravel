<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --brand: #1f6f5c;
            --brand-dark: #175446;
        }
        body {
            background-color: #f2f5f4;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #24312d;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--brand-dark);
            color: #d7e7e1;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .25s ease;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .sidebar-brand i {
            background: rgba(255, 255, 255, .14);
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .6rem;
            font-size: 1.15rem;
        }
        .sidebar-menu {
            padding: .5rem .75rem;
            overflow-y: auto;
            flex: 1;
        }
        .sidebar-menu .nav-link {
            color: #c7dbd4;
            border-radius: .5rem;
            padding: .6rem .85rem;
            margin-bottom: .15rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: .93rem;
        }
        .sidebar-menu .nav-link:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }
        .sidebar-menu .nav-link.active {
            background: rgba(255, 255, 255, .16);
            color: #fff;
            font-weight: 600;
        }
        .sidebar-menu .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }
        .sidebar-footer {
            padding: .9rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, .1);
            font-size: .85rem;
        }
        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e3e9e7;
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
        }
        .content {
            padding: 1.75rem;
            flex: 1;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e3e9e7;
            border-radius: .75rem;
            padding: 1.1rem 1.25rem;
            height: 100%;
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: .7rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .card {
            border-color: #e3e9e7;
            border-radius: .75rem;
        }
        .card-header {
            background: #fff;
            border-bottom-color: #e3e9e7;
            font-weight: 600;
        }
        .table > :not(caption) > * > * {
            padding: .75rem .85rem;
        }
        .btn-primary {
            background-color: var(--brand);
            border-color: var(--brand);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
        }
        .btn-outline-primary {
            color: var(--brand);
            border-color: var(--brand);
        }
        .btn-outline-primary:hover {
            background-color: var(--brand);
            border-color: var(--brand);
        }
        .page-title {
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: .25rem;
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1035;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-overlay.show {
                display: block;
            }
            .main {
                margin-left: 0;
            }
            .content {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-box-seam"></i>
            <span>Inventaris Barang</span>
        </a>
        <nav class="sidebar-menu nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">
                <i class="bi bi-box-seam"></i> Data Barang
            </a>
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
            <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                <i class="bi bi-truck"></i> Supplier
            </a>
            <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                <i class="bi bi-arrow-left-right"></i> Transaksi Stok
            </a>
            @if (auth()->user()->isAdmin())
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people"></i> Pengguna
                </a>
            @endif
        </nav>
        <div class="sidebar-footer">
            <div class="text-white fw-semibold text-truncate">{{ auth()->user()->name }}</div>
            <div class="text-truncate">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Staff' }}</div>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle" type="button" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="fw-semibold">@yield('title', 'Dashboard')</div>
                    <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-semibold mb-1">Periksa kembali data yang diisi:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        if (toggle) {
            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }
    </script>
    @stack('scripts')
</body>
</html>
