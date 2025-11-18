@extends('layouts.app')

@section('title', 'Detail Riwayat Konseling')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('siswa.riwayat') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Detail Riwayat Konseling</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Konseling</h6>
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Guru BK</strong></td>
                        <td>: {{ $riwayat->guruBk->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td>: {{ $riwayat->tanggal_konseling->format('l, d F Y') }}</td>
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
                        <td><strong>Tingkat Keberhasilan</strong></td>
                        <td>: <span class="badge bg-{{ $riwayat->getKeberhasilanBadgeClass() }}">{{ $riwayat->getKeberhasilanText() }}</span></td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Booking Awal</h6>
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Prioritas</strong></td>
                        <td>: <span class="badge bg-{{ $riwayat->booking->getPriorityBadgeClass() }}">{{ ucfirst($riwayat->booking->tingkat_prioritas) }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Deskripsi Masalah</strong></td>
                        <td>: {{ $riwayat->booking->deskripsi_masalah }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <hr>
        
        <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3">Hasil Konseling</h6>
            <div class="bg-light p-3 rounded">
                {{ $riwayat->hasil_konseling ?? 'Tidak ada catatan hasil konseling' }}
            </div>
        </div>
        
        <div class="mb-4">
            <h6 class="fw-bold text-primary mb-3">Intervensi yang Dilakukan</h6>
            <div class="bg-light p-3 rounded">
                {{ $riwayat->intervensi }}
            </div>
        </div>
        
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
        
        <div class="text-muted small mt-4">
            <i class="bi bi-info-circle me-1"></i>
            Catatan ini bersifat rahasia dan hanya dapat diakses oleh Anda dan Guru BK terkait.
        </div>
    </div>
</div>
@endsection

