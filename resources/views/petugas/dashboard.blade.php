@extends('layouts.sidebar')

@section('title', 'Dashboard Petugas - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Customer Management</div>
            <div class="page-subtitle">Kelola data customer dan pantau ringkasan tim petugas di sini.</div>
        </div>
        <a href="{{ route('petugas.customers.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3">
            <i class="bi bi-plus-lg"></i> Add Customer
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e3f9ee; color:#16a34a;"><i class="bi bi-person-workspace"></i></div>
                <div>
                    <div class="stat-value">{{ $totalPetugas }}</div>
                    <div class="stat-label">Total Petugas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#eaf1ff; color:#2563eb;"><i class="bi bi-person-lines-fill"></i></div>
                <div>
                    <div class="stat-value">{{ $totalCustomers }}</div>
                    <div class="stat-label">Total Customer</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="text-decoration-none">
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
            <span class="title"><i class="bi bi-clock-history me-1"></i> Customer Terbaru</span>
            <a href="{{ route('petugas.customers.index') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-person-lines-fill"></i> Kelola Customer
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Ditambahkan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestCustomers as $customer)
                        <tr>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td class="text-muted">{{ $customer->email ?: '-' }}</td>
                            <td class="text-muted">{{ $customer->phone ?: '-' }}</td>
                            <td class="text-muted">{{ $customer->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data customer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
