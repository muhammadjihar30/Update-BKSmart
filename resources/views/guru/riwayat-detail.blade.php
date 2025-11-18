@extends('layouts.app')

@section('title', 'Detail Riwayat Konseling')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('guru.riwayat') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
    <a href="{{ route('guru.riwayat.edit', $riwayat->riwayat_id) }}" class="btn btn-warning">
        <i class="bi bi-pencil me-2"></i>Edit Riwayat
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Detail Riwayat Konseling</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Siswa</h6>
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Nama</strong></td>
                        <td>: {{ $riwayat->siswa->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <td><strong>NIS</strong></td>
                        <td>: {{ $riwayat->siswa->nis }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>: {{ $riwayat->siswa->kelas }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Konseling</h6>
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Tanggal</strong></td>
                        <td>: {{ $riwayat->tanggal_konseling->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Durasi</strong></td>
                        <td>: {{ $riwayat->durasi_menit }} menit</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Masalah</strong></td>
                        <td>: <span class="badge bg-secondary">{{ ucfirst($riwayat->booking->jenis_masalah) }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Keberhasilan</strong></td>
                        <td>: <span class="badge bg-{{ $riwayat->getKeberhasilanBadgeClass() }}">{{ $riwayat->getKeberhasilanText() }}</span></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <hr>
        
        @if($riwayat->diagnosa)
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3">Diagnosa</h6>
                <div class="bg-light p-3 rounded">
                    {{ $riwayat->diagnosa }}
                </div>
            </div>
        @endif
        
        <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3">Intervensi yang Dilakukan</h6>
            <div class="bg-light p-3 rounded">
                {{ $riwayat->intervensi }}
            </div>
        </div>
        
        @if($riwayat->hasil_konseling)
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3">Hasil Konseling</h6>
                <div class="bg-light p-3 rounded">
                    {{ $riwayat->hasil_konseling }}
                </div>
            </div>
        @endif
        
        @if($riwayat->rekomendasi)
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3">Rekomendasi</h6>
                <div class="bg-light p-3 rounded">
                    {{ $riwayat->rekomendasi }}
                </div>
            </div>
        @endif
        
        @if($riwayat->tindak_lanjut)
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3">Tindak Lanjut</h6>
                <div class="bg-light p-3 rounded">
                    {{ $riwayat->tindak_lanjut }}
                </div>
            </div>
        @endif
        
        @if($riwayat->perlu_rujukan)
            <div class="alert alert-warning">
                <h6 class="fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Rujukan Diperlukan</h6>
                <p class="mb-0">Perlu rujukan ke: <strong>{{ $riwayat->rujukan_ke }}</strong></p>
            </div>
        @endif
        
        @if($riwayat->catatan_rahasia)
            <div class="alert alert-info">
                <h6 class="fw-bold"><i class="bi bi-lock me-2"></i>Catatan Rahasia (Hanya Guru BK)</h6>
                <p class="mb-0">{{ $riwayat->catatan_rahasia }}</p>
            </div>
        @endif
    </div>
</div>
@endsection

