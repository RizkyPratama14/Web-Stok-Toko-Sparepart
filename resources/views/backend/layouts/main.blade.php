<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — TAMA TECH PARTS</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 60px;
            --primary-red: #DC2626;
            --dark-bg: #1a1a2e;
            --darker-bg: #16213e;
            --sidebar-bg: #0f0f23;
            --card-bg: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #1a1a2e 100%);
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            gap: 10px;
        }

        .sidebar-brand .brand-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-red);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .sidebar-brand h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .sidebar-brand small {
            font-size: 11px;
            opacity: .6;
        }

        .sidebar-menu { padding: 12px 0; }

        .menu-label {
            padding: 10px 20px 4px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.35);
            font-weight: 600;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            color: rgba(255,255,255,.7);
            text-decoration: none;
            font-size: 14px;
            transition: all .2s;
            gap: 12px;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,.05);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: rgba(220, 38, 38, .15);
            color: var(--primary-red);
            border-left-color: var(--primary-red);
            font-weight: 600;
        }

        .sidebar-menu a .bi {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* ── Topbar ── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 999;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-left h6 {
            margin: 0;
            font-weight: 600;
            color: #1f2937;
        }

        .btn-toggle-sidebar {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #374151;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-right .user-info {
            text-align: right;
        }

        .topbar-right .user-info .name {
            font-weight: 600;
            font-size: 14px;
            color: #1f2937;
        }

        .topbar-right .user-info .role {
            font-size: 12px;
            color: #6b7280;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--primary-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 24px;
            min-height: calc(100vh - var(--header-height));
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-card .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
        }

        .stat-card .stat-label {
            font-size: 13px;
            color: #6b7280;
        }

        /* ── Table ── */
        .table-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .table-card .card-header-custom {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card .card-header-custom h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .table thead th {
            background: #f9fafb;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6b7280;
            border-bottom: 2px solid #e5e7eb;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        /* ── Badge & Buttons ── */
        .badge-aktif { background: #dcfce7; color: #166534; }
        .badge-nonaktif { background: #fee2e2; color: #991b1b; }
        .badge-selesai { background: #dbeafe; color: #1e40af; }
        .badge-dibatalkan { background: #fee2e2; color: #991b1b; }
        .badge-masuk { background: #dcfce7; color: #166534; }
        .badge-keluar { background: #fef3c7; color: #92400e; }
        .badge-penyesuaian { background: #e0e7ff; color: #3730a3; }

        .btn-primary { background-color: var(--primary-red); border-color: var(--primary-red); }
        .btn-primary:hover { background-color: #b91c1c; border-color: #b91c1c; }
        .btn-outline-primary { color: var(--primary-red); border-color: var(--primary-red); }
        .btn-outline-primary:hover { background-color: var(--primary-red); border-color: var(--primary-red); color: #fff; }

        /* ── Alert ── */
        .alert-stok-kritis {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 16px 20px;
        }

        /* ── Responsive ── */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .topbar { left: 0; }
            .main-content { margin-left: 0; }
            .btn-toggle-sidebar { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-wrench-adjustable"></i></div>
            <div>
                <h5>TAMA TECH</h5>
                <small>Parts Management</small>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="{{ route('backend.dashboard') }}" class="{{ request()->routeIs('backend.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="menu-label">Master Data</div>
            <a href="{{ route('backend.kategori.index') }}" class="{{ request()->routeIs('backend.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i> Kategori
            </a>
            <a href="{{ route('backend.merek-motor.index') }}" class="{{ request()->routeIs('backend.merek-motor.*') ? 'active' : '' }}">
                <i class="bi bi-bicycle"></i> Merek Motor
            </a>
            <a href="{{ route('backend.supplier.index') }}" class="{{ request()->routeIs('backend.supplier.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Supplier
            </a>
            <a href="{{ route('backend.sparepart.index') }}" class="{{ request()->routeIs('backend.sparepart.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Sparepart
            </a>

            <div class="menu-label">Transaksi</div>
            <a href="{{ route('backend.transaksi.index') }}" class="{{ request()->routeIs('backend.transaksi.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check-fill"></i> Transaksi
            </a>
            <a href="{{ route('backend.stok.index') }}" class="{{ request()->routeIs('backend.stok.*') ? 'active' : '' }}">
                <i class="bi bi-archive-fill"></i> Stok & Log
            </a>

            @can('isAdmin')
            <div class="menu-label">Administrasi</div>
            <a href="{{ route('backend.user.index') }}" class="{{ request()->routeIs('backend.user.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Manajemen User
            </a>
            <a href="{{ route('backend.report.penjualan') }}" class="{{ request()->routeIs('backend.report.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
            </a>
            @endcan
        </nav>
    </aside>

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-left">
            <button class="btn-toggle-sidebar" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <h6>@yield('page-title', 'Dashboard')</h6>
        </div>
        <div class="topbar-right">
            <div class="user-info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="main-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
