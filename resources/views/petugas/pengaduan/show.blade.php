@extends('layouts.sidebar')

@section('title', 'Detail Pengaduan - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Detail Pengaduan</div>
            <div class="page-subtitle">Diajukan {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}</div>
        </div>
        <a href="{{ route('petugas.pengaduan.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="sb-card">
                <div class="p-4">
                    <dl class="row mb-4">
                        <dt class="col-sm-3 text-muted">Nama</dt>
                        <dd class="col-sm-9">{{ $pengaduan->nama }}</dd>

                        <dt class="col-sm-3 text-muted">Email</dt>
                        <dd class="col-sm-9">{{ $pengaduan->email }}</dd>

                        <dt class="col-sm-3 text-muted">Akun Customer</dt>
                        <dd class="col-sm-9">{{ $pengaduan->user->name ?? '-' }}</dd>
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
        </div>

        <div class="col-lg-4">
            <div class="sb-card">
                <div class="sb-card-header">
                    <span class="title"><i class="bi bi-gear me-1"></i> Status Penanganan</span>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('petugas.pengaduan.update', $pengaduan) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="baru" {{ $pengaduan->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="diproses" {{ $pengaduan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-lg"></i> Perbarui Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
