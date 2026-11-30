<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — SiPinjamLab</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-page: #F8FAFC;
            --bg-surface: #FFFFFF;
            --border-subtle: #E2E8F0;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #64748B;
            --accent-primary: #2563EB;
            --accent-primary-hover: #1D4ED8;
            --sidebar-width: 250px;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.9375rem;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, .font-heading {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        /* Sidebar fixed desktop */
        .app-sidebar {
            width: var(--sidebar-width);
            background-color: var(--text-primary);
            color: #E2E8F0;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #1E293B;
        }

        .app-main {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 992px) {
            .app-main {
                margin-left: var(--sidebar-width);
            }
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.875rem;
            border-radius: 0.5rem;
            color: #94A3B8;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-nav-link:hover {
            color: #F8FAFC;
            background-color: rgba(255, 255, 255, 0.06);
        }

        .sidebar-nav-link.active {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.12);
        }

        .sidebar-nav-link i {
            font-size: 1rem;
            width: 1.25rem;
            text-align: center;
        }

        .app-topbar {
            height: 64px;
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
        }

        .enterprise-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 0.625rem;
            box-shadow: none;
        }

        .btn-primary {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--accent-primary-hover);
            border-color: var(--accent-primary-hover);
        }

        .btn-outline-secondary {
            border-color: var(--border-subtle);
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.875rem;
            border-radius: 0.5rem;
        }

        .btn-outline-secondary:hover {
            background-color: #F1F5F9;
            border-color: #CBD5E1;
            color: var(--text-primary);
        }

        .table-enterprise {
            margin-bottom: 0;
        }

        .table-enterprise thead th {
            background-color: #F8FAFC;
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1rem;
            white-space: nowrap;
        }

        .table-enterprise tbody td {
            padding: 1rem;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: middle;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .table-enterprise tbody tr:last-child td {
            border-bottom: none;
        }

        .table-enterprise tbody tr:hover td {
            background-color: #FAFBFD;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Subtle soft badges */
        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.25;
        }

        .badge-soft-warning {
            background-color: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        .badge-soft-success {
            background-color: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
        }

        .badge-soft-danger {
            background-color: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .badge-soft-slate {
            background-color: #F1F5F9;
            color: #334155;
            border: 1px solid #E2E8F0;
        }

        .form-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.375rem;
        }

        .form-control,
        .form-select {
            border-color: #CBD5E1;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            padding: 0.5625rem 0.75rem;
            color: var(--text-primary);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #DC2626;
        }

        .offcanvas-dark {
            background-color: var(--text-primary);
            color: #E2E8F0;
            width: 260px !important;
        }

        .code-pill {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.78rem;
            background-color: #F1F5F9;
            color: #0F172A;
            padding: 0.2rem 0.45rem;
            border-radius: 0.375rem;
            border: 1px solid #E2E8F0;
        }
    </style>
</head>
<body>
    <!-- Desktop Fixed Sidebar -->
    <aside class="app-sidebar d-none d-lg-flex">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 32px; height: 32px; background-color: #2563EB;">
                    <i class="bi bi-cpu text-white" style="font-size: 1rem;"></i>
                </span>
                <div>
                    <div class="font-heading fw-bold text-white" style="font-size: 1rem; line-height: 1.2;">SiPinjamLab</div>
                    <div style="font-size: 0.72rem; color: #94A3B8;">Inventaris Laboratorium</div>
                </div>
            </a>
        </div>

        <nav class="p-3 flex-grow-1 d-flex flex-column gap-1">
            <div class="px-2 pb-1 text-uppercase fw-semibold" style="font-size: 0.6875rem; letter-spacing: 0.06em; color: #64748B;">
                Menu Utama
            </div>

            <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kategori.index') }}" class="sidebar-nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Kategori Alat</span>
            </a>

            <a href="{{ route('alat.index') }}" class="sidebar-nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Data Alat</span>
            </a>

            <a href="{{ route('peminjaman.index') }}" class="sidebar-nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                <span>Peminjaman</span>
            </a>
        </nav>

        <div class="p-3 border-top" style="border-color: rgba(255, 255, 255, 0.08) !important;">
            <div class="small text-secondary" style="font-size: 0.75rem; color: #94A3B8 !important;">
                Sistem Informasi Lab
            </div>
            <div class="small" style="font-size: 0.72rem; color: #64748B;">
                v1.0 &middot; Petugas Aktif
            </div>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start offcanvas-dark d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom" style="border-color: rgba(255, 255, 255, 0.08) !important;">
            <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background-color: #2563EB;">
                    <i class="bi bi-cpu text-white"></i>
                </span>
                <div>
                    <div class="font-heading fw-bold text-white" style="font-size: 0.95rem;">SiPinjamLab</div>
                    <div style="font-size: 0.7rem; color: #94A3B8;">Inventaris Laboratorium</div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body p-3">
            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('kategori.index') }}" class="sidebar-nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori Alat</span>
                </a>
                <a href="{{ route('alat.index') }}" class="sidebar-nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Data Alat</span>
                </a>
                <a href="{{ route('peminjaman.index') }}" class="sidebar-nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Peminjaman</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="app-main">
        <!-- Top Header -->
        <header class="app-topbar px-3 px-lg-4 d-flex align-items-center justify-content-between sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="fw-semibold text-secondary small d-none d-sm-inline">
                    @yield('page_context', 'Panel Operasional Laboratorium')
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 text-end">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-semibold" style="width: 32px; height: 32px; background-color: #F1F5F9; color: #0F172A; border: 1px solid #E2E8F0; font-size: 0.8rem;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="d-none sm-block d-sm-block text-start" style="line-height: 1.2;">
                        <div class="fw-semibold" style="font-size: 0.8125rem; color: #0F172A;">{{ Auth::user()->name }}</div>
                        <div style="font-size: 0.72rem; color: #64748B;">Petugas Laboratorium</div>
                    </div>
                </div>

                <div class="vr" style="height: 20px; color: #CBD5E1;"></div>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Body -->
        <main class="p-3 p-lg-4 flex-grow-1">
            <div class="container-fluid px-0" style="max-width: 1280px;">
                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center justify-content-between border mb-4" style="background-color: #F0FDF4; border-color: #BBF7D0 !important; color: #166534;" role="alert">
                        <div class="d-flex align-items-center gap-2 small fw-medium">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger d-flex align-items-center justify-content-between border mb-4" style="background-color: #FEF2F2; border-color: #FECACA !important; color: #991B1B;" role="alert">
                        <div class="d-flex align-items-center gap-2 small fw-medium">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
