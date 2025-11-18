@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar')
    <li><a href="{{ route('admin.dashboard') }}" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('admin.users') }}" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="{{ route('admin.settings') }}" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Admin</h2>
    <div class="text-end">
        <small class="text-muted">{{ now()->isoFormat('dddd, D MMMM Y') }}</small>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-tools text-primary" style="font-size: 4rem;"></i>
                <h3 class="mt-4">Dashboard Admin</h3>
                <p class="text-muted">Panel administrasi untuk mengelola sistem BK Konseling</p>
                <div class="row g-3 justify-content-center">
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <div class="text-muted">Total Pengguna</div>
                            <div class="fs-4 fw-bold">{{ $stats['totalUsers'] ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <div class="text-muted">Aktif</div>
                            <div class="fs-4 fw-bold">{{ $stats['activeUsers'] ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <div class="text-muted">Siswa</div>
                            <div class="fs-4 fw-bold">{{ $stats['totalSiswa'] ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-people me-2"></i>Manajemen User
            </div>
            <div class="card-body">
                <p class="text-muted small">Kelola akun siswa, guru BK, dan admin</p>
                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-right-circle me-1"></i>Masuk</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up me-2"></i>Laporan & Statistik
            </div>
            <div class="card-body">
                <p class="text-muted small">Lihat laporan dan analisis data konseling</p>
                <button class="btn btn-outline-primary btn-sm" disabled>Coming Soon</button>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-gear me-2"></i>Pengaturan Sistem
            </div>
            <div class="card-body">
                <p class="text-muted small">Konfigurasi sistem dan preferensi</p>
                <a href="{{ route('admin.settings') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-right-circle me-1"></i>Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection

