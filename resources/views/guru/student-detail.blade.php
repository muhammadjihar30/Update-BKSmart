@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link active"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('guru.students') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    @if($siswa->foto_profil)
                        <img src="{{ asset('storage/' . $siswa->foto_profil) }}" alt="Foto Profil" 
                             class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #0d6efd;">
                    @else
                        <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
                    @endif
                </div>
                <h4 class="fw-bold mt-3">{{ $siswa->nama_lengkap }}</h4>
                <p class="text-muted">{{ $siswa->nis }}</p>
                @if($siswa->user)
                    <p class="text-muted small">{{ $siswa->user->email }}</p>
                @endif
                <div class="mt-3">
                    <span class="badge bg-primary">{{ $siswa->kelas }}</span>
                    @if($siswa->jurusan)
                        <span class="badge bg-secondary">{{ $siswa->jurusan }}</span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Informasi Kontak</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    @if($siswa->user && $siswa->user->phone_number)
                        <tr>
                            <td width="30"><i class="bi bi-phone"></i></td>
                            <td>{{ $siswa->user->phone_number }}</td>
                        </tr>
                    @endif
                    @if($siswa->user)
                        <tr>
                            <td><i class="bi bi-envelope"></i></td>
                            <td>{{ $siswa->user->email }}</td>
                        </tr>
                        <tr>
                            <td><i class="bi bi-person"></i></td>
                            <td>{{ $siswa->user->username }}</td>
                        </tr>
                    @endif
                    @if($siswa->alamat)
                        <tr>
                            <td><i class="bi bi-geo-alt"></i></td>
                            <td>{{ $siswa->alamat }}</td>
                        </tr>
                    @endif
                    @if($siswa->tanggal_lahir)
                        <tr>
                            <td><i class="bi bi-calendar"></i></td>
                            <td>{{ $siswa->tanggal_lahir->format('d F Y') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td><i class="bi bi-gender-ambiguous"></i></td>
                        <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    @if($siswa->nama_wali)
                        <tr>
                            <td><i class="bi bi-person-badge"></i></td>
                            <td>{{ $siswa->nama_wali }}</td>
                        </tr>
                    @endif
                    @if($siswa->telepon_wali)
                        <tr>
                            <td><i class="bi bi-telephone"></i></td>
                            <td>{{ $siswa->telepon_wali }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Statistik -->
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Booking</h6>
                        <h2 class="fw-bold">{{ $bookings->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Sesi Konseling</h6>
                        <h2 class="fw-bold">{{ $riwayatList->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Riwayat Booking -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bookmark me-2"></i>Riwayat Booking</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis Masalah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td>{{ $booking->tanggal_booking->format('d/m/Y') }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($booking->jenis_masalah) }}</span></td>
                                    <td><span class="badge bg-{{ $booking->getStatusBadgeClass() }}">{{ ucfirst($booking->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada booking</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Riwayat Konseling -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Konseling</h6>
            </div>
            <div class="card-body">
                @forelse($riwayatList as $riwayat)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold">{{ $riwayat->tanggal_konseling->format('d F Y') }}</h6>
                            <span class="badge bg-{{ $riwayat->getKeberhasilanBadgeClass() }}">
                                {{ $riwayat->getKeberhasilanText() }}
                            </span>
                        </div>
                        <p class="small text-muted mb-2">{{ Str::limit($riwayat->hasil_konseling, 150) }}</p>
                        <a href="{{ route('guru.riwayat.detail', $riwayat->riwayat_id) }}" class="btn btn-sm btn-outline-primary">
                            Lihat Detail
                        </a>
                    </div>
                @empty
                    <p class="text-center text-muted">Belum ada riwayat konseling</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

