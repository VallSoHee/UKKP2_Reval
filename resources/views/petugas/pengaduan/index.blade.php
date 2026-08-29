@extends('layouts.sidebar')

@section('title', 'Data Pengaduan - SERKOM')

@section('content')
    <div class="mb-4">
        <div class="page-title">Data Pengaduan</div>
        <div class="page-subtitle">Pantau seluruh pengaduan yang masuk dari customer.</div>
    </div>

    <div class="sb-card">
        <div class="sb-card-header">
            <form method="GET" action="{{ route('petugas.pengaduan.index') }}" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" class="form-control form-control-sm" style="min-width:240px;" placeholder="Cari nama, email, atau telepon..." value="{{ $search }}">
                <select name="status" class="form-select form-select-sm" style="width:160px;">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ $status === 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('petugas.pengaduan.index') }}" class="btn btn-sm btn-outline-danger">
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
                        <th>Kontak</th>
                        <th>Isi Pengaduan</th>
                        <th>Status</th>
                        <th>Diajukan</th>
                        <th class="text-end" style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduans as $pengaduan)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration + ($pengaduans->currentPage() - 1) * $pengaduans->perPage() }}</td>
                            <td class="fw-semibold">{{ $pengaduan->nama }}</td>
                            <td class="text-muted">{{ $pengaduan->email }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($pengaduan->aduan, 50) }}</td>
                            <td>
                                <span class="pill {{ $pengaduan->status === 'selesai' ? 'pill-petugas' : ($pengaduan->status === 'diproses' ? 'pill-user' : 'pill-admin') }}">
                                    {{ strtoupper($pengaduan->status_label) }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $pengaduan->created_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <a href="{{ route('petugas.pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada pengaduan yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengaduans->hasPages())
            <div class="p-3 border-top">
                {{ $pengaduans->links() }}
            </div>
        @endif
    </div>
@endsection
