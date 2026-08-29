@extends('layouts.sidebar')

@section('title', 'Dashboard Admin - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">User Management</div>
            <div class="page-subtitle">Manage your team members and their account permissions here.</div>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3">
            <i class="bi bi-plus-lg"></i> Add User
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#eaf1ff; color:#2563eb;"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $totalUsers }}</div>
                    <div class="stat-label">Total User</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#f1e8ff; color:#7c3aed;"><i class="bi bi-person-badge-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $totalAdmins }}</div>
                    <div class="stat-label">Admin</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e3f9ee; color:#16a34a;"><i class="bi bi-person-workspace"></i></div>
                <div>
                    <div class="stat-value">{{ $totalPetugas }}</div>
                    <div class="stat-label">Petugas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff3e0; color:#f59e0b;"><i class="bi bi-person-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $totalMembers }}</div>
                    <div class="stat-label">Customer</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.pengaduan.index') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fde8e8; color:#ef4444;"><i class="bi bi-megaphone-fill"></i></div>
                    <div>
                        <div class="stat-value">{{ $totalPengaduanBaru }}</div>
                        <div class="stat-label">Pengaduan Baru</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="sb-card">
        <div class="sb-card-header">
            <span class="title"><i class="bi bi-clock-history me-1"></i> User Terbaru</span>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-people"></i> Kelola Semua User
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestUsers as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->name }}</td>
                            <td class="text-muted">{{ $u->email }}</td>
                            <td>
                                <span class="pill {{ $u->isAdmin() ? 'pill-admin' : ($u->isPetugas() ? 'pill-petugas' : 'pill-user') }}">
                                    {{ strtoupper($u->role) }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $u->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
