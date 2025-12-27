@extends('layouts.app')

@section('title', 'Detail Booking')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link active"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('guru.bookings') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bookmark-check me-2"></i>Detail Booking Konseling</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Informasi Booking</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Tanggal</strong></td>
                                <td>: {{ $booking->tanggal_booking->format('l, d F Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Waktu</strong></td>
                                <td>: {{ substr($booking->waktu_mulai, 0, 5) }} - {{ substr($booking->waktu_selesai, 0, 5) }} WIB</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: <span class="badge bg-{{ $booking->getStatusBadgeClass() }}">{{ ucfirst($booking->status) }}</span></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-muted">Data Siswa</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Nama</strong></td>
                                <td>: {{ $booking->siswa->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <td><strong>NIS</strong></td>
                                <td>: {{ $booking->siswa->nis }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kelas</strong></td>
                                <td>: {{ $booking->siswa->kelas }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <h6 class="fw-bold">Jenis Masalah</h6>
                    <span class="badge bg-secondary">{{ ucfirst($booking->jenis_masalah) }}</span>
                    <span class="badge bg-{{ $booking->getPriorityBadgeClass() }} ms-2">{{ ucfirst($booking->tingkat_prioritas) }}</span>
                </div>
                
                <div class="mb-3">
                    <h6 class="fw-bold">Deskripsi Masalah</h6>
                    <div class="bg-light p-3 rounded">
                        {{ $booking->deskripsi_masalah }}
                    </div>
                </div>
                
                @if($booking->alasan_pembatalan)
                    <div class="alert alert-warning">
                        <h6 class="fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Alasan Pembatalan</h6>
                        <p class="mb-0">{{ $booking->alasan_pembatalan }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        @if($booking->riwayat)
            <div class="card mt-3">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-check-circle me-2"></i>Riwayat Konseling Sudah Dicatat</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('guru.riwayat.detail', $booking->riwayat->riwayat_id) }}" class="btn btn-success">
                        <i class="bi bi-eye me-2"></i>Lihat Riwayat Konseling
                    </a>
                </div>
            </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Aksi</h6>
            </div>
            <div class="card-body">
                @if($booking->status == 'pending')
                    <form action="{{ route('guru.bookings.confirm', $booking->booking_id) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Booking
                        </button>
                    </form>
                @endif
                
                @if(in_array($booking->status, ['confirmed', 'completed']))
                    <a href="{{ route('guru.bookings.export-pdf', $booking->booking_id) }}" class="btn btn-primary w-100 mb-2" target="_blank">
                        <i class="bi bi-file-pdf me-2"></i>Export PDF
                    </a>
                @endif
                
                @if($booking->status == 'confirmed' && !$booking->riwayat)
                    <a href="{{ route('guru.riwayat.create', $booking->booking_id) }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-pencil-square me-2"></i>Catat Hasil Konseling
                    </a>
                @endif
                
                @if($booking->riwayat)
                    <a href="{{ route('guru.riwayat.edit', $booking->riwayat->riwayat_id) }}" class="btn btn-warning w-100">
                        <i class="bi bi-pencil me-2"></i>Edit Riwayat
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

