@extends('layouts.sidebar')

@section('title', 'Data Petugas - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Data Petugas</div>
            <div class="page-subtitle">Daftar sesama petugas yang terdaftar di sistem.</div>
        </div>
        <span class="pill pill-petugas"><i class="bi bi-eye"></i> Mode lihat saja</span>
    </div>

    <div class="sb-card">
        <div class="sb-card-header">
            <form method="GET" action="{{ route('petugas.petugas.index') }}" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" class="form-control form-control-sm" style="min-width:240px;" placeholder="Cari nama atau email..." value="{{ $search }}">
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('petugas.petugas.index') }}" class="btn btn-sm btn-outline-danger">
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
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($petugasList as $petugas)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration + ($petugasList->currentPage() - 1) * $petugasList->perPage() }}</td>
                            <td class="fw-semibold">{{ $petugas->name }}</td>
                            <td class="text-muted">{{ $petugas->email }}</td>
                            <td class="text-muted">{{ $petugas->created_at->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data petugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($petugasList->hasPages())
            <div class="p-3 border-top">
                {{ $petugasList->links() }}
            </div>
        @endif
    </div>
@endsection
