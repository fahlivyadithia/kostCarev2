<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · KostCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --kc-navy: #142D46;
            --kc-navy-light: #1E4163;
            --kc-green: #20A879;
            --kc-green-dark: #188B63;
            --kc-green-soft: #E8F7F1;
            --kc-bg: #F5F8FA;
            --kc-white: #FFFFFF;
            --kc-text: #263445;
            --kc-muted: #8493A3;
            --kc-border: #E5ECF2;

            /* Backward-compatible variable aliases for existing views */
            --navy: var(--kc-navy);
            --green: var(--kc-green);
            --ink: var(--kc-text);
            --muted: var(--kc-muted);
            --canvas: var(--kc-bg);
        }

        html, body {
            min-height: 100%;
        }

        body {
            background-color: var(--kc-bg);
            color: var(--kc-text);
            font-family: 'Inter', system-ui, -apple-system, "Segoe UI", sans-serif;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .kc-font-display {
            font-family: 'Poppins', 'Inter', system-ui, sans-serif;
            color: var(--kc-navy);
        }

        .kc-heading {
            color: var(--kc-navy);
        }

        .kc-muted, .text-muted {
            color: var(--kc-muted) !important;
        }

        .kc-link-green {
            color: var(--kc-green);
        }

        .kc-link-green:hover {
            color: var(--kc-green-dark);
        }

        /* Navbar */
        .kc-navbar {
            background: var(--kc-navy);
            box-shadow: 0 4px 20px rgba(20, 45, 70, 0.12);
            padding-top: .75rem;
            padding-bottom: .75rem;
        }

        .kc-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--kc-green) 0%, #168C63 100%);
            box-shadow: 0 4px 12px rgba(32, 168, 121, 0.35);
        }

        .kc-brand-text {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: .04em;
            color: #FFFFFF;
        }

        .kc-brand-text span {
            color: #38D39F;
        }

        .kc-nav-link {
            color: rgba(255, 255, 255, 0.78) !important;
            font-weight: 500;
            font-size: .92rem;
            padding: .5rem .9rem !important;
            border-radius: .65rem;
            transition: all .18s ease;
        }

        .kc-nav-link:hover {
            color: #FFFFFF !important;
            background: rgba(255, 255, 255, 0.08);
        }

        .kc-nav-link.active {
            color: #FFFFFF !important;
            background: rgba(32, 168, 121, 0.24);
            box-shadow: inset 0 0 0 1px rgba(56, 211, 159, 0.35);
        }

        .kc-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(32, 168, 121, 0.22);
            border: 1px solid rgba(56, 211, 159, 0.45);
            color: #38D39F;
            font-weight: 700;
            font-size: .8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .kc-btn-logout {
            color: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: .6rem;
            padding: .42rem .85rem;
            font-weight: 500;
            transition: all .18s ease;
        }

        .kc-btn-logout:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.45);
        }

        /* Admin sidebar */
        .sidebar {
            background: var(--kc-white);
            border-radius: 1rem;
            border: 1px solid var(--kc-border);
            box-shadow: 0 6px 24px rgba(20, 45, 70, 0.05);
        }

        .sidebar .nav-link {
            color: var(--kc-muted);
            border-radius: .7rem;
            padding: .7rem .85rem;
            font-weight: 500;
        }

        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: var(--kc-green-soft);
            color: var(--kc-green-dark);
        }

        .kc-admin-shell .sidebar {
            position: sticky;
            top: 1.25rem;
        }

        .kc-admin-shell.sidebar-collapsed aside {
            width: 82px;
        }

        .kc-admin-shell.sidebar-collapsed main {
            width: calc(100% - 82px);
        }

        .kc-admin-shell.sidebar-collapsed .sidebar-label,
        .kc-admin-shell.sidebar-collapsed .admin-profile-copy,
        .kc-admin-shell.sidebar-collapsed .sidebar-heading {
            display: none !important;
        }

        .kc-admin-shell.sidebar-collapsed .sidebar .nav-link {
            justify-content: center;
        }

        @media (max-width: 991.98px) {
            .kc-admin-shell > aside {
                width: 100% !important;
            }

            .kc-admin-shell > main {
                width: 100% !important;
            }

            .kc-admin-shell .sidebar {
                position: static;
            }

            .kc-admin-shell .sidebar nav {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-profile {
                display: none !important;
            }
        }

        /* Cards & Buttons */
        .card, .kc-card {
            background: var(--kc-white);
            border: 1px solid var(--kc-border);
            border-radius: 1.05rem;
            box-shadow: 0 6px 24px rgba(20, 45, 70, 0.05);
        }

        .kc-service-card {
            transition: transform .24s cubic-bezier(.22, 1, .36, 1), box-shadow .24s ease, border-color .24s ease;
        }

        .kc-service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 38px rgba(20, 45, 70, 0.11);
            border-color: rgba(32, 168, 121, 0.45);
        }

        .kc-service-thumb {
            aspect-ratio: 16 / 10;
            width: 100%;
            background: #EDF4F8;
            overflow: hidden;
        }

        .kc-service-img {
            transition: transform .4s cubic-bezier(.22, 1, .36, 1);
        }

        .kc-service-card:hover .kc-service-img {
            transform: scale(1.045);
        }

        .kc-thumb-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 45, 70, 0.06) 0%, rgba(20, 45, 70, 0) 45%, rgba(20, 45, 70, 0.14) 100%);
            pointer-events: none;
        }

        .kc-category-pill {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            color: var(--kc-navy);
            font-weight: 600;
            font-size: .73rem;
            padding: .36rem .72rem;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(20, 45, 70, 0.12);
        }

        .kc-cat-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .kc-highlight-pill {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .02em;
            padding: .32rem .68rem;
            border-radius: 999px;
            box-shadow: 0 4px 10px rgba(20, 45, 70, 0.16);
        }

        .kc-duration-pill {
            display: inline-flex;
            align-items: center;
            background: var(--kc-bg);
            color: var(--kc-text);
            font-size: .75rem;
            font-weight: 600;
            padding: .24rem .6rem;
            border-radius: 999px;
            border: 1px solid var(--kc-border);
        }

        .kc-card-title {
            font-family: 'Poppins', 'Inter', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--kc-navy);
            line-height: 1.38;
            min-height: 2.76rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .kc-card-title-link {
            transition: color .18s ease;
        }

        .kc-service-card:hover .kc-card-title-link {
            color: var(--kc-green-dark) !important;
        }

        .kc-card-desc {
            font-size: .84rem;
            line-height: 1.55;
            min-height: 2.6rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .kc-price-tag {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -.01em;
            color: var(--kc-navy);
            line-height: 1.2;
        }

        .kc-btn-book {
            background: linear-gradient(135deg, #20A879 0%, #199469 100%);
            border: 0;
            border-radius: .75rem;
            min-height: 40px;
            padding: .45rem .9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .25rem;
            font-size: .86rem;
            box-shadow: 0 6px 14px rgba(32, 168, 121, 0.24);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }

        .kc-btn-book:hover, .kc-btn-book:focus {
            filter: brightness(0.96);
            box-shadow: 0 8px 18px rgba(32, 168, 121, 0.34);
            transform: translateY(-1px);
        }

        .kc-btn-detail {
            min-height: 40px;
            padding: .45rem .85rem;
            font-size: .84rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Search Shell & Category Chips */
        .kc-search-shell {
            background: var(--kc-bg);
            border: 1.5px solid var(--kc-border);
            border-radius: .95rem;
            padding: .3rem;
            transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }

        .kc-search-shell:focus-within {
            background: var(--kc-white);
            border-color: var(--kc-green);
            box-shadow: 0 0 0 4px rgba(32, 168, 121, 0.14);
        }

        .kc-search-icon {
            color: var(--kc-muted);
        }

        .kc-search-shell:focus-within .kc-search-icon {
            color: var(--kc-green);
        }

        .kc-search-submit {
            border-radius: .72rem !important;
            min-height: 40px;
        }

        .kc-select-shell {
            background: var(--kc-bg);
            border: 1.5px solid var(--kc-border);
            border-radius: .95rem;
            min-height: 50px;
            transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }

        .kc-select-shell:focus-within {
            background: var(--kc-white);
            border-color: var(--kc-green);
            box-shadow: 0 0 0 4px rgba(32, 168, 121, 0.14);
        }

        .kc-chips-scroll {
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-bottom: 2px;
        }

        .kc-chips-scroll::-webkit-scrollbar {
            display: none;
        }

        .kc-chip {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            flex-shrink: 0;
            white-space: nowrap;
            padding: .52rem .95rem;
            border-radius: 999px;
            background: var(--kc-bg);
            border: 1px solid var(--kc-border);
            color: var(--kc-text);
            text-decoration: none;
            font-size: .84rem;
            font-weight: 600;
            transition: all .18s ease;
        }

        .kc-chip:hover {
            background: var(--kc-green-soft);
            border-color: rgba(32, 168, 121, 0.4);
            color: var(--kc-green-dark);
        }

        .kc-chip.active {
            background: var(--kc-navy);
            border-color: var(--kc-navy);
            color: #FFFFFF;
            box-shadow: 0 6px 14px rgba(20, 45, 70, 0.18);
        }

        .kc-chip.active i {
            color: #38D39F;
        }

        .kc-chip-count {
            font-size: .72rem;
            font-weight: 700;
            padding: .1rem .45rem;
            border-radius: 999px;
            background: rgba(132, 147, 163, 0.16);
            color: var(--kc-muted);
        }

        .kc-chip.active .kc-chip-count {
            background: rgba(255, 255, 255, 0.18);
            color: #FFFFFF;
        }

        .kc-section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--kc-green);
        }

        .kc-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .kc-stat-value, .stat-number {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--kc-navy);
            line-height: 1.15;
        }

        .btn-success {
            background-color: var(--kc-green);
            border-color: var(--kc-green);
            border-radius: .65rem;
        }

        .btn-success:hover, .btn-success:focus {
            background-color: var(--kc-green-dark);
            border-color: var(--kc-green-dark);
        }

        .btn-primary {
            background-color: var(--kc-navy);
            border-color: var(--kc-navy);
            border-radius: .65rem;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--kc-navy-light);
            border-color: var(--kc-navy-light);
        }

        .kc-btn-soft {
            border-color: var(--kc-border);
            color: var(--kc-text);
            border-radius: .65rem;
            font-weight: 500;
        }

        .kc-btn-soft:hover {
            background: var(--kc-bg);
            color: var(--kc-navy);
            border-color: #CBD5E1;
        }

        /* Hero Section */
        .kc-hero {
            background: linear-gradient(135deg, #142D46 0%, #1B3D5E 58%, #165955 100%);
            border-radius: 1.35rem;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(20, 45, 70, 0.16);
        }

        .kc-hero h1 {
            color: #FFFFFF;
        }

        .kc-hero-badge {
            background: rgba(32, 168, 121, 0.22);
            color: #6EE7B7;
            border: 1px solid rgba(110, 231, 183, 0.35);
            font-size: .78rem;
            font-weight: 600;
            padding: .4rem .85rem;
            border-radius: 999px;
        }

        /* Category Cards & Pills */
        .kc-category-card {
            background: var(--kc-white);
            border: 1px solid var(--kc-border);
            border-radius: 1rem;
            padding: 1.15rem;
            transition: all .2s ease;
            text-decoration: none;
            color: var(--kc-text);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .kc-category-card:hover {
            border-color: var(--kc-green);
            box-shadow: 0 10px 24px rgba(32, 168, 121, 0.12);
            transform: translateY(-2px);
            color: var(--kc-navy);
        }

        .kc-filter-pill {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .5rem .9rem;
            border-radius: 999px;
            background: var(--kc-white);
            border: 1px solid var(--kc-border);
            color: var(--kc-text);
            text-decoration: none;
            font-size: .86rem;
            font-weight: 500;
            transition: all .18s ease;
        }

        .kc-filter-pill:hover {
            border-color: var(--kc-green);
            color: var(--kc-green-dark);
            background: var(--kc-green-soft);
        }

        .kc-filter-pill.active {
            background: var(--kc-navy);
            border-color: var(--kc-navy);
            color: #FFFFFF;
        }

        .kc-pill-count {
            font-size: .72rem;
            font-weight: 600;
            padding: .1rem .45rem;
            border-radius: 999px;
            background: rgba(132, 147, 163, 0.16);
        }

        .kc-filter-pill.active .kc-pill-count {
            background: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
        }

        .kc-status-badge {
            padding: .35rem .75rem;
            border-radius: 999px;
            font-size: .78rem;
            white-space: nowrap;
        }

        .kc-input-group .form-control, .kc-input-group .input-group-text {
            border-color: var(--kc-border);
            font-size: .95rem;
        }

        .kc-input-group .form-control:focus {
            border-color: var(--kc-green);
        }

        .kc-alert {
            border: 0;
            border-radius: .9rem;
            box-shadow: 0 4px 16px rgba(20, 45, 70, 0.06);
        }

        .kc-alert-success {
            background: #E8F7F1;
            color: #135E44;
        }

        .kc-alert-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .table > :not(caption) > * > * {
            padding: .9rem .85rem;
            vertical-align: middle;
        }

        .table thead th {
            font-size: .76rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--kc-muted);
            font-weight: 600;
            border-bottom-color: var(--kc-border);
        }

        .kc-pagination .pagination {
            margin-bottom: 0;
            gap: .25rem;
        }

        .kc-pagination .page-link {
            border-radius: .55rem !important;
            border-color: var(--kc-border);
            color: var(--kc-text);
            padding: .42rem .78rem;
        }

        .kc-pagination .page-item.active .page-link {
            background-color: var(--kc-green);
            border-color: var(--kc-green);
            color: #FFFFFF;
        }

        .kc-footer {
            background: var(--kc-white);
            border-top: 1px solid var(--kc-border);
        }
    </style>
    @stack('styles')
</head>
<body>
<x-navbar />

<div class="container py-4 py-lg-5 flex-grow-1">
    @auth
        @if(auth()->user()->role === 'admin')
            <div class="row g-4 kc-admin-shell" id="kcAdminShell">
                <aside class="col-lg-3 col-xl-2">
                    <div class="sidebar p-3">
                        <div class="d-flex align-items-center justify-content-between px-2 mb-2">
                            <div class="sidebar-heading small text-muted fw-bold text-uppercase">Menu Admin</div>
                            <button class="btn btn-sm btn-light border" type="button" id="kcSidebarToggle" aria-label="Ciutkan sidebar">
                                <i class="bi bi-layout-sidebar"></i>
                            </button>
                        </div>
                        <nav class="nav flex-column gap-1">
                            <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i><span class="sidebar-label">Ringkasan</span></a>
                            <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-bag-check-fill"></i><span class="sidebar-label">Manajemen Pesanan</span></a>
                            <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}" href="{{ route('admin.assignments.index') }}"><i class="bi bi-person-workspace"></i><span class="sidebar-label">Penugasan Cleaner</span></a>
                            <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}"><i class="bi bi-box-seam-fill"></i><span class="sidebar-label">Katalog Layanan</span></a>
                            <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.cleaners.*') ? 'active' : '' }}" href="{{ route('admin.cleaners.index') }}"><i class="bi bi-people-fill"></i><span class="sidebar-label">Data Petugas</span></a>
                        </nav>
                        <div class="admin-profile d-flex align-items-center gap-2 border-top mt-3 pt-3 px-1">
                            <div class="kc-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <div class="admin-profile-copy overflow-hidden">
                                <div class="fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
                                <div class="text-muted small text-truncate">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                    </div>
                </aside>
                <main class="col-lg-9 col-xl-10">@yield('content')</main>
            </div>
        @else
            <main>@yield('content')</main>
        @endif
    @else
        <main class="row justify-content-center">@yield('content')</main>
    @endauth
</div>

<x-footer />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.kc-toast').forEach((el) => {
            if (window.bootstrap?.Toast) {
                new bootstrap.Toast(el).show();
            }
        });
        const shell = document.getElementById('kcAdminShell');
        const toggle = document.getElementById('kcSidebarToggle');
        if (shell && toggle) {
            toggle.addEventListener('click', () => shell.classList.toggle('sidebar-collapsed'));
        }
    });
</script>
@stack('scripts')
</body>
</html>
