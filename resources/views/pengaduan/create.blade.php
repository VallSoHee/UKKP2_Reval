@extends('layouts.sidebar')

@section('title', 'Form Pengaduan - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Form Pengaduan</div>
            <div class="page-subtitle">Sampaikan keluhan Anda demi peningkatan kualitas pelayanan kami.</div>
        </div>
        <a href="{{ route('pengaduan.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="sb-card">
        <div class="p-4">
            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $user->name) }}" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="aduan" class="form-label">Isi Pengaduan</label>
                    <textarea class="form-control @error('aduan') is-invalid @enderror" id="aduan" name="aduan" rows="5" required placeholder="Jelaskan keluhan Anda secara detail...">{{ old('aduan') }}</textarea>
                    @error('aduan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Upload Foto Bukti (opsional)</label>
                    <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*">
                    <div class="form-text">Format JPG/PNG, maksimal 2MB.</div>
                    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Kirim Pengaduan
                </button>
            </form>
        </div>
    </div>
@endsection
