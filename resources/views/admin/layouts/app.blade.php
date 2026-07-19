<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></noscript>
    <style>
        :root {
            --admin-primary: #E60023;
            --admin-primary-dark: #c41223;
            --admin-sidebar: #1a1d29;
            --admin-sidebar-hover: #252836;
            --admin-card: #ffffff;
            --admin-border: #eef0f4;
            --admin-bg: #f5f6f8;
            --admin-text: #2d3748;
            --admin-text-muted: #718096;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--admin-bg); min-height: 100vh; color: var(--admin-text); }
        .admin-wrap { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: 260px;
            background: var(--admin-sidebar);
            color: #a0aec0;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        .admin-sidebar .brand {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #fff;
        }
        .admin-sidebar .brand:hover { color: #fff; }
        .admin-sidebar .brand-logo {
            height: 48px;
            width: auto;
            max-width: 180px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        .admin-sidebar .nav-section { padding: 0.65rem 0; }
        .admin-sidebar .nav-label {
            padding: 0.4rem 1.25rem;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #718096;
        }
        .admin-sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 0.65rem 1.25rem;
            color: #a0aec0;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            font-size: 1rem;
        }
        .admin-sidebar .nav-link:hover { background: var(--admin-sidebar-hover); color: #fff; }
        .admin-sidebar .nav-link.active { background: rgba(230,0,35,0.15); color: #fff; border-left-color: var(--admin-primary); }
        .admin-sidebar .nav-link i { width: 22px; margin-right: 10px; opacity: 0.9; font-size: 1rem; }
        .admin-main { flex: 1; margin-left: 260px; display: flex; flex-direction: column; min-height: 100vh; background: var(--admin-bg); }
        .admin-topbar {
            background: var(--admin-card);
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        }
        .admin-topbar .page-title { font-weight: 600; font-size: 1.2rem; margin: 0; color: var(--admin-text); }
        .admin-topbar .user-menu { display: flex; align-items: center; gap: 0.6rem; }
        .admin-topbar .user-menu .btn-outline-primary { border-color: var(--admin-primary); color: var(--admin-primary); }
        .admin-topbar .user-menu .btn-outline-primary:hover { background: var(--admin-primary); color: #fff; border-color: var(--admin-primary); }
        .admin-topbar .user-menu .btn-outline-secondary { border-color: var(--admin-border); color: var(--admin-text-muted); }
        .admin-topbar .user-menu .btn-outline-secondary:hover { background: #f0f2f5; color: var(--admin-text); border-color: var(--admin-border); }
        .admin-content { padding: 1.5rem; flex: 1; }
        .admin-content .card { border: 1px solid var(--admin-border); border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .admin-content .card-header { background: #fafbfc; border-bottom: 1px solid var(--admin-border); font-weight: 600; color: var(--admin-text); }
        .btn-primary, .bg-primary { background: var(--admin-primary) !important; border-color: var(--admin-primary) !important; }
        .btn-primary:hover { background: var(--admin-primary-dark) !important; border-color: var(--admin-primary-dark) !important; }
        .text-primary { color: var(--admin-primary) !important; }
        .badge-primary { background: var(--admin-primary); }
        .table th { font-weight: 600; color: var(--admin-text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; border-top: none; border-bottom: 1px solid var(--admin-border); }
        .table td { color: var(--admin-text); vertical-align: middle !important; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-shipped { background: #e0e7ff; color: #3730a3; }
        .status-delivered { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #d1fae5; border-color: #a7f3d0; color: #065f46; }
        .alert-danger { background: #fee2e2; border-color: #fecaca; color: #991b1b; }
        .form-control:focus { border-color: var(--admin-primary); box-shadow: 0 0 0 3px rgba(230,0,35,0.12); }
        .pagination .page-link { color: var(--admin-primary); font-size: 0.875rem; padding: 0.35rem 0.75rem; min-width: 2.25rem; text-align: center; }
        .pagination .page-item.active .page-link { background: var(--admin-primary); border-color: var(--admin-primary); }
        .admin-content .pagination { font-size: 0.875rem; }
        /* Hide Previous & Next buttons – only page numbers */
        .admin-content .pagination .page-item:first-child,
        .admin-content .pagination .page-item:last-child { display: none !important; }
        /* Mobile: sidebar hidden by default, toggle with button */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                box-shadow: none;
                z-index: 1000;
            }
            .admin-sidebar.open {
                transform: translateX(0);
                box-shadow: 4px 0 20px rgba(0,0,0,0.3);
            }
            .admin-main { margin-left: 0; }
            .admin-sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.4);
                z-index: 999;
                opacity: 0;
                transition: opacity 0.3s;
            }
            .admin-sidebar-overlay.open {
                display: block;
                opacity: 1;
            }
            .admin-content { padding: 0.75rem; }
            .admin-topbar {
                flex-wrap: wrap;
                padding: 0.5rem 0.75rem;
                gap: 0.5rem;
            }
            .admin-topbar .page-title { font-size: 1rem; }
            .admin-topbar .user-menu { flex-wrap: wrap; }
            .admin-content .card-body { padding: 0.75rem; }
            .admin-content .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; margin-bottom: 1rem; }
            .admin-content .table { font-size: 0.875rem; min-width: 500px; }
            .admin-content .form-inline { flex-direction: column; align-items: stretch !important; }
            .admin-content .form-inline .form-group { margin-right: 0 !important; margin-bottom: 0.5rem; }
            .admin-content .btn-group .btn { font-size: 0.8rem; padding: 0.35rem 0.5rem; }
        }
        @media (max-width: 576px) {
            .admin-content { padding: 0.5rem; }
            .admin-topbar .page-title { font-size: 0.95rem; }
            .admin-content .card-body { padding: 0.5rem; }
            .admin-content .row { margin-left: -0.5rem; margin-right: -0.5rem; }
            .admin-content .row [class*="col-"] { padding-left: 0.5rem; padding-right: 0.5rem; }
            .admin-content .btn { font-size: 0.9rem; }
        }
        @media (min-width: 992px) {
            .admin-sidebar-toggle { display: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay" aria-hidden="true"></div>
    <div class="admin-wrap">
        <aside class="admin-sidebar" id="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="brand-logo">
            </a>
            <nav class="admin-sidebar-nav">
                <div class="nav-section">
                    <div class="nav-label">Main</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                </div>
                <div class="nav-section">
                    <div class="nav-label">Ecommerce</div>
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') && !request('low_stock') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Products
                    </a>
                    <a href="{{ route('admin.attributes.index') }}" class="nav-link {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }}">
                        <i class="fas fa-list"></i> Attributes
                    </a>
                    <a href="{{ route('admin.products.index', ['low_stock' => 1]) }}" class="nav-link {{ request()->routeIs('admin.products.*') && request('low_stock') ? 'active' : '' }}">
                        <i class="fas fa-box-open"></i> Low Stock
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Customers
                    </a>
                    <a href="{{ route('admin.shipping.index') }}" class="nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                        <i class="fas fa-truck"></i> Shipping
                    </a>
                    <a href="{{ route('admin.sms-campaign.index') }}" class="nav-link {{ request()->routeIs('admin.sms-campaign.*') ? 'active' : '' }}">
                        <i class="fas fa-sms"></i> SMS Campaign
                    </a>
                </div>
                <div class="nav-section">
                    <div class="nav-label">Site</div>
                    <a href="{{ url('/') }}" target="_blank" class="nav-link"><i class="fas fa-external-link-alt"></i> View Store</a>
                    <a href="{{ route('admin.payment-methods.index') }}" class="nav-link {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i> Payment Methods
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                </div>
            </nav>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <button type="button" class="admin-sidebar-toggle btn btn-outline-secondary btn-sm mr-3 d-lg-none" id="adminSidebarToggle" aria-label="Open menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <div class="user-menu">
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-primary" target="_blank"><i class="fas fa-external-link-alt mr-1"></i> Store</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Logout</button>
                    </form>
                </div>
            </header>
            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            var sidebar = document.getElementById('adminSidebar');
            var overlay = document.getElementById('adminSidebarOverlay');
            var toggle = document.getElementById('adminSidebarToggle');
            if (!sidebar || !overlay || !toggle) return;
            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('open');
                overlay.setAttribute('aria-hidden', 'false');
                toggle.setAttribute('aria-label', 'Close menu');
                toggle.querySelector('i').className = 'fas fa-times';
            }
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
                overlay.setAttribute('aria-hidden', 'true');
                toggle.setAttribute('aria-label', 'Open menu');
                toggle.querySelector('i').className = 'fas fa-bars';
            }
            toggle.addEventListener('click', function() {
                if (sidebar.classList.contains('open')) closeSidebar();
                else openSidebar();
            });
            overlay.addEventListener('click', closeSidebar);
            document.querySelectorAll('.admin-sidebar .nav-link').forEach(function(link) {
                link.addEventListener('click', function() { if (window.innerWidth < 992) closeSidebar(); });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
