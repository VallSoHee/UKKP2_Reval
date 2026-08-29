@extends('layouts.sidebar')

@section('title', 'Data Customer - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Data Customer</div>
            <div class="page-subtitle">Kelola data customer yang Anda tangani di sini.</div>
        </div>
        <a href="{{ route('petugas.customers.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3">
            <i class="bi bi-plus-lg"></i> Add Customer
        </a>
    </div>

    <div class="sb-card">
        <div class="sb-card-header">
            <form method="GET" action="{{ route('petugas.customers.index') }}" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" class="form-control form-control-sm" style="min-width:260px;" placeholder="Cari nama, email, atau telepon..." value="{{ $search }}">
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('petugas.customers.index') }}" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Ditambahkan Oleh</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td class="text-muted">{{ $customer->email ?: '-' }}</td>
                            <td class="text-muted">{{ $customer->phone ?: '-' }}</td>
                            <td class="text-muted">{{ $customer->creator->name ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('petugas.customers.edit', $customer) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('petugas.customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus customer {{ $customer->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data customer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="p-3 border-top">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
