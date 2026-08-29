<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SERKOM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .badge-role-admin { background-color: #6f42c1; }
        .badge-role-user { background-color: #0d6efd; }
        .badge-role-petugas { background-color: #198754; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">
                <i class="bi bi-shield-lock"></i> SERKOM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people"></i> Kelola User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pengaduan.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.pengaduan.index') }}">
                                <i class="bi bi-megaphone"></i> Data Pengaduan
                            </a>
                        </li>
                    @elseif (auth()->user()->isPetugas())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('petugas.petugas.index') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.petugas.index') }}">
                                <i class="bi bi-eye"></i> Data Petugas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('petugas.customers.*') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.customers.index') }}">
                                <i class="bi bi-person-lines-fill"></i> Data Customer
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('petugas.pengaduan.*') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.pengaduan.index') }}">
                                <i class="bi bi-megaphone"></i> Data Pengaduan
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pengaduan.*') ? 'active fw-semibold' : '' }}" href="{{ route('pengaduan.index') }}">
                                <i class="bi bi-megaphone"></i> Pengaduan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active fw-semibold' : '' }}" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-circle"></i> Profil Saya
                            </a>
                        </li>
                    @endif
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item me-3">
                        <span class="navbar-text text-light">
                            {{ auth()->user()->name }}
                            <span class="badge {{ auth()->user()->isAdmin() ? 'badge-role-admin' : (auth()->user()->isPetugas() ? 'badge-role-petugas' : 'badge-role-user') }} ms-1">
                                {{ strtoupper(auth()->user()->role) }}
                            </span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-4">
        <div class="container">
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
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
