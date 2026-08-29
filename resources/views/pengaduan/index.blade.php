@extends('layouts.sidebar')

@section('title', 'Pengaduan Saya - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Pengaduan Saya</div>
            <div class="page-subtitle">Riwayat pengaduan yang pernah Anda ajukan.</div>
        </div>
        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3">
            <i class="bi bi-plus-lg"></i> Buat Pengaduan
        </a>
    </div>

    <div class="sb-card">
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Isi Pengaduan</th>
                        <th>Status</th>
                        <th>Diajukan</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduans as $pengaduan)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration + ($pengaduans->currentPage() - 1) * $pengaduans->perPage() }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($pengaduan->aduan, 60) }}</td>
                            <td>
                                <span class="pill {{ $pengaduan->status === 'selesai' ? 'pill-petugas' : ($pengaduan->status === 'diproses' ? 'pill-user' : 'pill-admin') }}">
                                    {{ strtoupper($pengaduan->status_label) }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $pengaduan->created_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if ($pengaduan->status === 'baru')
                                    <form action="{{ route('pengaduan.destroy', $pengaduan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Anda belum pernah mengajukan pengaduan.</td>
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
