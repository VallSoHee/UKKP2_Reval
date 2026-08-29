@extends('layouts.sidebar')

@section('title', 'Dashboard - SERKOM')

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="page-title">Selamat datang, {{ $user->name }} 👋</div>
            <div class="page-subtitle">Anda login sebagai <span class="pill pill-user">CUSTOMER</span></div>
        </div>
        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3">
            <i class="bi bi-megaphone"></i> Ajukan Pengaduan
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="sb-card h-100">
                <div class="sb-card-header">
                    <span class="title"><i class="bi bi-megaphone-fill me-1"></i> Pengaduan Saya</span>
                    <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="p-4 text-muted">
                    Sampaikan keluhan Anda tentang pelayanan kami dan pantau statusnya di sini.
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="sb-card h-100">
                <div class="sb-card-header">
                    <span class="title"><i class="bi bi-person-circle me-1"></i> Profil Saya</span>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">Edit Profil</a>
                </div>
                <div class="p-4 text-muted">
                    Perbarui nama, email, atau password akun Anda kapan saja.
                </div>
            </div>
        </div>
    </div>

    <div class="sb-card">
        <div class="sb-card-header">
            <span class="title"><i class="bi bi-person-circle me-1"></i> Data Akun</span>
        </div>
        <div class="p-4">
            <dl class="row mb-0">
                <dt class="col-sm-3 text-muted">Nama</dt>
                <dd class="col-sm-9">{{ $user->name }}</dd>

                <dt class="col-sm-3 text-muted">Email</dt>
                <dd class="col-sm-9">{{ $user->email }}</dd>

                <dt class="col-sm-3 text-muted">Role</dt>
                <dd class="col-sm-9">{{ ucfirst($user->role) }}</dd>

                <dt class="col-sm-3 text-muted">Terdaftar sejak</dt>
                <dd class="col-sm-9">{{ $user->created_at->translatedFormat('d F Y') }}</dd>
            </dl>
        </div>
    </div>
@endsection
