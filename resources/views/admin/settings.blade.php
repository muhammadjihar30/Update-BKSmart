@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('sidebar')
    <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('admin.users') }}" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="{{ route('admin.guru.create') }}" class="nav-link"><i class="bi bi-person-plus"></i> Tambah Guru BK</a></li>
    <li><a href="{{ route('admin.notifications.index') }}" class="nav-link"><i class="bi bi-bell"></i> Kelola Notifikasi</a></li>
    <li><a href="{{ route('admin.settings') }}" class="nav-link active"><i class="bi bi-gear"></i> Pengaturan</a></li>
    <li><a href="{{ route('admin.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Pengaturan Sistem</h2>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-gear me-2"></i>Pengaturan Umum
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="app_name" class="form-label">
                            <i class="bi bi-app-indicator me-1"></i>Nama Aplikasi
                        </label>
                        <input 
                            type="text" 
                            class="form-control @error('app_name') is-invalid @enderror" 
                            id="app_name" 
                            name="app_name" 
                            value="{{ old('app_name', $appName) }}"
                            placeholder="Masukkan nama aplikasi"
                            required
                        >
                        @error('app_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Nama aplikasi ini akan ditampilkan di seluruh sistem, termasuk di header dan title halaman.
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-info-circle me-1"></i>Versi Aplikasi
                        </label>
                        <input type="text" class="form-control" value="1.0" disabled>
                        <small class="form-text text-muted">Versi aplikasi tidak dapat diubah dari sini.</small>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="bi bi-info-circle me-2"></i>Informasi
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Nama Aplikasi Saat Ini:</strong></p>
                <p class="text-primary fw-bold mb-3">{{ $appName }}</p>
                <hr>
                <p class="text-muted small mb-0">
                    <i class="bi bi-lightbulb me-1"></i>
                    Perubahan nama aplikasi akan langsung diterapkan di seluruh sistem setelah disimpan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection


