@extends('layouts.sidebar')

@section('title', 'Detail Pengaduan - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Detail Pengaduan</div>
            <div class="page-subtitle">Diajukan {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}</div>
        </div>
        <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="sb-card">
        <div class="p-4">
            <div class="mb-3">
                <span class="pill {{ $pengaduan->status === 'selesai' ? 'pill-petugas' : ($pengaduan->status === 'diproses' ? 'pill-user' : 'pill-admin') }}">
                    {{ strtoupper($pengaduan->status_label) }}
                </span>
            </div>

            <dl class="row mb-4">
                <dt class="col-sm-3 text-muted">Nama</dt>
                <dd class="col-sm-9">{{ $pengaduan->nama }}</dd>

                <dt class="col-sm-3 text-muted">Email</dt>
                <dd class="col-sm-9">{{ $pengaduan->email }}</dd>
            </dl>

            <div class="mb-4">
                <div class="text-muted mb-1">Isi Pengaduan</div>
                <p class="mb-0" style="white-space: pre-line;">{{ $pengaduan->aduan }}</p>
            </div>

            @if ($pengaduan->foto)
                <div>
                    <div class="text-muted mb-2">Foto Bukti</div>
                    <img src="{{ $pengaduan->foto_url }}" alt="Foto pengaduan" class="img-fluid rounded" style="max-width: 420px;">
                </div>
            @endif
        </div>
    </div>
@endsection
