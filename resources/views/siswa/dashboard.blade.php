@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Siswa</h2>
    <div class="text-end">
        <small class="text-muted">Selamat datang, <strong>{{ $siswa->nama_lengkap }}</strong></small><br>
        <small class="text-muted">{{ now()->isoFormat('dddd, D MMMM Y') }}</small>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Booking Aktif</h6>
                        <h2 class="fw-bold mb-0">{{ $activeBookingsCount }}</h2>
                    </div>
                    <i class="bi bi-calendar-event text-info" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Konseling</h6>
                        <h2 class="fw-bold mb-0">{{ $totalKonseling }}</h2>
                    </div>
                    <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        @if($upcomingBooking)
            <div class="card stat-card warning">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Konseling Berikutnya</h6>
                    <h5 class="fw-bold mb-1">{{ $upcomingBooking->guruBk->nama_lengkap }}</h5>
                    <p class="mb-0">
                        <i class="bi bi-calendar me-2"></i>{{ $upcomingBooking->tanggal_booking->format('d/m/Y') }}
                        <i class="bi bi-clock ms-3 me-2"></i>{{ substr($upcomingBooking->waktu_mulai, 0, 5) }}
                    </p>
                </div>
            </div>
        @else
            <div class="card stat-card">
                <div class="card-body text-center">
                    <p class="text-muted mb-0">Belum ada booking konseling yang dijadwalkan</p>
                    <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="bi bi-plus-circle me-1"></i>Buat Booking
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="row">
    <!-- Recent Bookings -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bookmark me-2"></i>Booking Terbaru</span>
                <a href="{{ route('siswa.my-bookings') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @forelse($recentBookings as $booking)
                    <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-calendar-event text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1 fw-bold">{{ $booking->guruBk->nama_lengkap }}</h6>
                                <span class="badge bg-{{ $booking->getStatusBadgeClass() }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-calendar me-1"></i>{{ $booking->tanggal_booking->format('d/m/Y') }}
                                <i class="bi bi-clock ms-2 me-1"></i>{{ substr($booking->waktu_mulai, 0, 5) }} - {{ substr($booking->waktu_selesai, 0, 5) }}
                            </p>
                            <p class="text-muted small mb-0">
                                <span class="badge bg-{{ $booking->getPriorityBadgeClass() }}">
                                    {{ ucfirst($booking->tingkat_prioritas) }}
                                </span>
                                <span class="ms-2">{{ ucfirst($booking->jenis_masalah) }}</span>
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada booking</p>
                        <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>Buat Booking Konseling
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Notifications -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bell me-2"></i>Notifikasi</span>
                <a href="{{ route('siswa.notifications') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @forelse($unreadNotifications as $notif)
                    <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <i class="bi {{ $notif->getIconClass() }} text-{{ $notif->getTypeColorClass() }} me-2 fs-5"></i>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small fw-bold">{{ $notif->judul }}</h6>
                            <p class="small text-muted mb-1">{{ Str::limit($notif->pesan, 80) }}</p>
                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-bell-slash text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted small mt-2 mb-0">Tidak ada notifikasi baru</p>
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Buat Booking Baru
                    </a>
                    <a href="{{ route('siswa.my-bookings') }}" class="btn btn-outline-primary">
                        <i class="bi bi-bookmark me-2"></i>Lihat Booking Saya
                    </a>
                    <a href="{{ route('siswa.riwayat') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Konseling
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

