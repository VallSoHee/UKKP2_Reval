<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SERKOM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #dc2626;
            --brand-dark: #991b1b;
            --brand-light: #fee2e2;
            --sidebar-w: 264px;
            --ink: #1e2434;
            --muted: #8a93a6;
        }
        * { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        body { background-color: #ffffff; color: var(--ink); }

        /* Red & white theme overrides */
        .btn-primary { background-color: var(--brand); border-color: var(--brand); }
        .btn-primary:hover, .btn-primary:focus { background-color: var(--brand-dark); border-color: var(--brand-dark); }
        .btn-outline-primary { color: var(--brand); border-color: var(--brand); }
        .btn-outline-primary:hover { background-color: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-outline-secondary { color: var(--brand-dark); border-color: var(--brand-dark); }
        .btn-outline-secondary:hover { background-color: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
        .btn-outline-danger { color: var(--brand); border-color: var(--brand); }
        .btn-outline-danger:hover { background-color: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-outline-warning { color: var(--brand-dark); border-color: var(--brand-dark); }
        .btn-outline-warning:hover { background-color: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
        .text-danger { color: var(--brand) !important; }
        .bg-dark { background-color: var(--brand-dark) !important; }
        .badge { background-color: var(--brand) !important; }
        .alert-success { background-color: #fff; border-color: var(--brand); color: var(--brand-dark); }
        .alert-danger { background-color: var(--brand-light); border-color: var(--brand); color: var(--brand-dark); }
        a { color: var(--brand); }
        a:hover { color: var(--brand-dark); }

        /* Sidebar */
        .sb-sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: #fff;
            border-right: 1px solid #eef0f4;
            display: flex;
            flex-direction: column;
            z-index: 1030;
            transition: transform .2s ease;
        }
        .sb-brand {
            padding: 26px 24px 18px;
        }
        .sb-brand .name {
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--brand);
            letter-spacing: -.3px;
            line-height: 1;
        }
        .sb-brand .tag {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: var(--muted);
            margin-top: 4px;
        }
        .sb-nav {
            flex: 1 1 auto;
            padding: 8px 14px;
            overflow-y: auto;
        }
        .sb-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #565f74;
            font-weight: 500;
            font-size: .92rem;
            text-decoration: none;
            transition: background-color .15s ease, color .15s ease;
        }
        .sb-nav-link i { font-size: 1.05rem; width: 20px; text-align: center; }
        .sb-nav-link:hover { background: #f5f7fb; color: var(--ink); }
        .sb-nav-link.active {
            background: var(--brand-light);
            color: var(--brand);
            font-weight: 700;
        }
        .sb-nav-section {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--muted);
            text-transform: uppercase;
            padding: 16px 14px 6px;
        }
        .sb-foot {
            padding: 16px 20px 20px;
            border-top: 1px solid #eef0f4;
        }

        /* Main area */
        .sb-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sb-topbar {
            background: #fff;
            border-bottom: 1px solid #eef0f4;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .sb-search {
            flex: 1 1 auto;
            max-width: 460px;
            position: relative;
        }
        .sb-search input {
            width: 100%;
            border: 1px solid #eef0f4;
            background: #f6f7fb;
            border-radius: 10px;
            padding: 9px 14px 9px 38px;
            font-size: .88rem;
            outline: none;
        }
        .sb-search input:focus { background: #fff; border-color: var(--brand); }
        .sb-search i {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
        }
        .sb-topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .sb-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sb-user .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--brand);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .85rem;
        }
        .sb-user .label {
            font-weight: 600;
            font-size: .88rem;
            line-height: 1.1;
        }
        .sb-user .role {
            font-size: .72rem;
            color: var(--muted);
        }
        .sb-user-btn {
            border: none;
            background: transparent;
            border-radius: 10px;
            padding: 6px 8px;
            cursor: pointer;
            transition: background-color .15s ease;
        }
        .sb-user-btn:hover { background: #f5f7fb; }
        .sb-user-caret {
            font-size: .75rem;
            color: var(--muted);
            margin-left: 2px;
        }
        .sb-user-menu {
            min-width: 190px;
            border-radius: 12px;
            border: 1px solid #eef0f4;
            box-shadow: 0 8px 24px rgba(20,20,43,.08);
            padding: 8px;
            margin-top: 10px;
        }
        .sb-user-menu .dropdown-item {
            border-radius: 8px;
            padding: 8px 10px;
            font-size: .88rem;
            font-weight: 500;
        }
        .sb-user-menu .dropdown-item:hover { background: #f5f7fb; }
        .sb-user-menu .dropdown-item.text-danger:hover { background: #fef2f2; }

        .sb-content { padding: 28px; flex: 1 1 auto; }

        .page-title { font-weight: 800; font-size: 1.6rem; letter-spacing: -.3px; margin-bottom: 2px; }
        .page-subtitle { color: var(--muted); font-size: .92rem; }

        /* Stat cards */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eef0f4;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 1px 2px rgba(20,20,43,.03);
            height: 100%;
        }
        .stat-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .stat-value { font-size: 1.5rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: .78rem; color: var(--muted); font-weight: 600; margin-top: 4px; }

        /* Content card / table */
        .sb-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eef0f4;
            box-shadow: 0 1px 2px rgba(20,20,43,.03);
        }
        .sb-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #eef0f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sb-card-header .title { font-weight: 700; font-size: .95rem; }
        .table-clean thead th {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
            font-weight: 700;
            border-bottom: 1px solid #eef0f4;
            padding: 12px 20px;
            background: #fafbfd;
        }
        .table-clean tbody td {
            padding: 14px 20px;
            font-size: .88rem;
            vertical-align: middle;
            border-bottom: 1px solid #f4f5f8;
        }
        .table-clean tbody tr:last-child td { border-bottom: none; }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
        }
        .pill-admin { background: var(--brand-dark); color: #fff; }
        .pill-petugas { background: #fecaca; color: var(--brand-dark); }
        .pill-user { background: var(--brand-light); color: var(--brand); }

        /* Mobile */
        .sb-burger { display: none; border: none; background: none; font-size: 1.3rem; color: var(--ink); }
        @media (max-width: 991.98px) {
            .sb-sidebar { transform: translateX(-100%); }
            .sb-sidebar.show { transform: translateX(0); }
            .sb-main { margin-left: 0; }
            .sb-burger { display: inline-block; }
            .sb-search { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <aside class="sb-sidebar" id="sbSidebar">
        <div class="sb-brand">
            <div class="name">Serkom</div>
            <div class="tag">MANAGEMENT PORTAL</div>
        </div>

        <nav class="sb-nav">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.admins.index') }}" class="sb-nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                        Data Admin
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="sb-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        Data User
                    </a>
                    <a href="{{ route('admin.petugas.index') }}" class="sb-nav-link {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                        Data Petugas
                    </a>
                    <a href="{{ route('admin.pengaduan.index') }}" class="sb-nav-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
                        Data Pengaduan
                    </a>
                @elseif (auth()->user()->isPetugas())
                    <a href="{{ route('petugas.petugas.index') }}" class="sb-nav-link {{ request()->routeIs('petugas.petugas.index') ? 'active' : '' }}">
                        Data Petugas
                    </a>
                    <a href="{{ route('petugas.customers.index') }}" class="sb-nav-link {{ request()->routeIs('petugas.customers.*') ? 'active' : '' }}">
                        Data Customer
                    </a>
                    <a href="{{ route('petugas.pengaduan.index') }}" class="sb-nav-link {{ request()->routeIs('petugas.pengaduan.*') ? 'active' : '' }}">
                        Data Pengaduan
                    </a>
                @else
                    <a href="{{ route('pengaduan.index') }}" class="sb-nav-link {{ request()->routeIs('pengaduan.*') ? 'active' : '' }}">
                        Pengajuan
                    </a>
                @endif
            @endauth
        </nav>
    </aside>

    <div class="sb-main">
        <header class="sb-topbar">
            <button class="sb-burger" id="sbBurger">Menu</button>

            <div class="sb-search">
                <input type="text" placeholder="Search...">
            </div>

            <div class="sb-topbar-right">
                @auth
                    <div class="dropdown">
                        <button type="button" class="sb-user sb-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <div class="text-start">
                                <div class="label">{{ auth()->user()->name }}</div>
                                <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
                            </div>
                            </button>
                        <ul class="dropdown-menu dropdown-menu-end sb-user-menu">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.edit') }}">
                                    Setting
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </header>

        <div class="sb-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sbBurger')?.addEventListener('click', function () {
            document.getElementById('sbSidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
