@extends('layouts.sidebar')

@section('title', 'Kelola Admin - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Kelola Admin</div>
            <div class="page-subtitle">Data akun admin (role: admin). Terpisah dari data user dan data petugas.</div>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3">
            <i class="bi bi-plus-lg"></i> Add Admin
        </a>
    </div>

    <div class="sb-card">
        <div class="sb-card-header">
            <form method="GET" action="{{ route('admin.admins.index') }}" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" class="form-control form-control-sm" style="min-width:240px;" placeholder="Cari nama atau email..." value="{{ $search }}">
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-sm btn-outline-danger">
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
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $item)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                            <td class="fw-semibold">
                                {{ $item->name }}
                                @if ($item->id === auth()->id())
                                    <span class="pill pill-admin ms-1">Anda</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $item->email }}</td>
                            <td class="text-muted">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.admins.edit', $item) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.admins.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus admin {{ $item->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" {{ $item->id === auth()->id() ? 'disabled' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada data admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($admins->hasPages())
            <div class="p-3 border-top">
                {{ $admins->links() }}
            </div>
        @endif
    </div>
@endsection
