<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin Panel - GrosirSIM' }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bs-primary: #2463eb;
            --bs-secondary: #10B981;
            --bs-accent: #F59E0B;
            --bs-danger: #EF4444;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f6f6f8;
            overflow-x: hidden;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.25rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem;
        }

        .nav-link-admin {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.875rem;
            border-radius: 0.5rem;
            color: #475569;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link-admin:hover {
            background-color: #f1f5f9;
            color: #1e293b;
        }

        .nav-link-admin.active {
            background-color: var(--bs-primary);
            color: white;
        }

        .nav-link-admin .material-symbols-outlined {
            font-size: 20px;
        }

        .nav-link-admin.nested {
            padding-left: 3rem;
            font-size: 0.8rem;
        }

        .nav-link-admin .arrow-icon {
            margin-left: auto;
            font-size: 18px;
            transition: transform 0.2s;
        }

        .nav-link-admin[aria-expanded="true"] .arrow-icon {
            transform: rotate(180deg);
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        /* Main Content */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .admin-header {
            height: var(--header-height);
            background-color: #fff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Stats Card */
        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1.5rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.primary {
            background-color: rgba(36, 99, 235, 0.1);
            color: var(--bs-primary);
        }

        .stat-icon.blue {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .stat-icon.warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--bs-accent);
        }

        .stat-icon.success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--bs-secondary);
        }

        .badge-trend {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
        }

        .badge-trend.up {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--bs-secondary);
        }

        .badge-trend.down {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--bs-danger);
        }

        /* Chart Container */
        .chart-container {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1.5rem;
        }

        .chart-bar {
            flex: 1;
            background-color: #f1f5f9;
            border-radius: 0.25rem 0.25rem 0 0;
            min-width: 40px;
            transition: all 0.3s;
        }

        .chart-bar:hover {
            background-color: #e2e8f0;
        }

        .chart-bar.active {
            background-color: var(--bs-primary);
        }

        .chart-bar.highlight {
            background-color: rgba(36, 99, 235, 0.3);
        }

        /* Table Styles */
        .admin-table {
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .collapse:not(.show) {
            display: none !important;
            visibility: visible !important;
        }

        .collapse {
            visibility: visible !important;
        }

        .collapse.show {
            display: block;
        }

        .admin-table thead {
            background-color: #f8fafc;
        }

        .admin-table th {
            font-weight: 500;
            color: #64748b;
            font-size: 0.875rem;
            text-transform: uppercase;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .admin-table td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
        }

        .admin-table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Status Badge */
        .status-badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
        }

        .status-badge.pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }

        .status-badge.completed {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--bs-secondary);
        }

        .status-badge.processing {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .status-badge.cancelled {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--bs-danger);
        }

        /* Avatar */
        .avatar-initial {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
        }

        /* Product Item */
        .product-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .product-item img {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            object-fit: cover;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand d-flex align-items-center gap-3">
                <div class="stat-icon primary">
                    <span class="material-symbols-outlined">sim_card</span>
                </div>
                <div>
                    <h1 class="h6 fw-bold mb-0">GrosirSIM</h1>
                    <p class="text-secondary small mb-0">Admin Panel</p>
                </div>
            </div>

            <nav class="sidebar-nav d-flex flex-column gap-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="nav-link-admin {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inventory_2</span>
                    Produk
                </a>
                <a href="{{ route('admin.customers.index') }}"
                    class="nav-link-admin {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">group</span>
                    Pelanggan
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="nav-link-admin {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Pesanan
                </a>
                <a href="#" class="nav-link-admin">
                    <span class="material-symbols-outlined">description</span>
                    Laporan
                </a>

                <!-- Settings/Pengaturan at the bottom (Expanded Upwards) -->
                <div class="mt-auto pt-2">
                    <div class="collapse {{ request()->routeIs(['admin.users.*', 'admin.roles.*', 'admin.permissions.*']) ? 'show' : '' }}"
                        id="settingsCollapse">
                        <div class="d-flex flex-column gap-1 pb-1">
                            <a href="{{ route('admin.users.index') }}"
                                class="nav-link-admin nested {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">manage_accounts</span>
                                Manajemen User
                            </a>
                            <a href="{{ route('admin.roles.index') }}"
                                class="nav-link-admin nested {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">security</span>
                                Roles
                            </a>
                            <a href="{{ route('admin.permissions.index') }}"
                                class="nav-link-admin nested {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">key</span>
                                Permissions
                            </a>
                        </div>
                    </div>
                    <a href="#settingsCollapse"
                        class="nav-link-admin {{ request()->routeIs(['admin.users.*', 'admin.roles.*', 'admin.permissions.*']) ? 'active' : '' }}"
                        data-bs-toggle="collapse" role="button"
                        aria-expanded="{{ request()->routeIs(['admin.users.*', 'admin.roles.*', 'admin.permissions.*']) ? 'true' : 'false' }}">
                        <span class="material-symbols-outlined">settings</span>
                        Pengaturan
                        <span class="material-symbols-outlined arrow-icon">expand_less</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link-admin text-danger w-100 border-0 bg-transparent">
                        <span class="material-symbols-outlined">logout</span>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main flex-grow-1">
            <!-- Header -->
            <header class="admin-header d-flex align-items-center justify-content-between px-4">
                <h2 class="h5 fw-bold mb-0">@yield('page-title', 'Dashboard Overview')</h2>

                <div class="d-flex align-items-center gap-4">
                    <!-- Search -->
                    <div class="position-relative d-none d-md-block">
                        <span
                            class="material-symbols-outlined position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"
                            style="font-size: 20px;">search</span>
                        <input type="text" class="form-control ps-5 bg-light border-0"
                            placeholder="Cari pesanan, produk..." style="width: 280px;">
                    </div>

                    <!-- Notifications -->
                    <button class="btn btn-light position-relative rounded-circle p-2">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="position-absolute top-0 end-0 bg-danger rounded-circle"
                            style="width: 8px; height: 8px;"></span>
                    </button>

                    <!-- User -->
                    <div class="d-flex align-items-center gap-3 ps-3 border-start">
                        <div class="text-end d-none d-sm-block">
                            <p class="fw-semibold mb-0 small">{{ Auth::user()->name ?? 'Admin Super' }}</p>
                            <p class="text-secondary mb-0" style="font-size: 12px;">{{ Auth::user()->email ??
                                'admin@grosirsim.com' }}</p>
                        </div>
                        <div class="rounded-circle bg-secondary"
                            style="width: 40px; height: 40px; background-image: url('https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=2463eb&color=fff'); background-size: cover;">
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="admin-content">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>