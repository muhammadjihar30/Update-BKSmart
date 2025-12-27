@extends('layouts.app')

@section('title', 'Dashboard Guru BK')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Guru BK</h2>
    <div class="text-end">
        <small class="text-muted">Selamat datang, <strong>{{ $guru->nama_lengkap }}</strong></small><br>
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
                        <h6 class="text-muted mb-2">Konseling Hari Ini</h6>
                        <h2 class="fw-bold mb-0">{{ $todayBookings }}</h2>
                    </div>
                    <i class="bi bi-calendar-event text-info" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Booking Pending</h6>
                        <h2 class="fw-bold mb-0">{{ $pendingBookings }}</h2>
                    </div>
                    <i class="bi bi-hourglass-split text-warning" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Siswa</h6>
                        <h2 class="fw-bold mb-0">{{ $totalStudents }}</h2>
                    </div>
                    <i class="bi bi-people text-success" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Sesi Selesai</h6>
                        <h2 class="fw-bold mb-0">{{ $completedSessions }}</h2>
                    </div>
                    <i class="bi bi-check-circle text-primary" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Schedule -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-day me-2"></i>Jadwal Hari Ini</span>
                <a href="{{ route('guru.jadwal') }}" class="btn btn-sm btn-primary">Kelola Jadwal</a>
            </div>
            <div class="card-body">
                @forelse($todaySchedule as $jadwal)
                    <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-2 text-center" style="min-width: 60px;">
                                <div class="fw-bold text-primary">{{ substr($jadwal->waktu_mulai, 0, 5) }}</div>
                                <small class="text-muted">{{ substr($jadwal->waktu_selesai, 0, 5) }}</small>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ ucfirst($jadwal->tipe_konseling) }}</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $jadwal->lokasi ?? 'Belum ditentukan' }}
                                    </p>
                                    <p class="text-muted small mb-0">
                                        Kuota: {{ $jadwal->terisi }}/{{ $jadwal->kuota }}
                                    </p>
                                </div>
                                <span class="badge bg-{{ $jadwal->isAvailable() ? 'success' : 'danger' }}">
                                    {{ $jadwal->isAvailable() ? 'Tersedia' : 'Penuh' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada jadwal hari ini</p>
                        <a href="{{ route('guru.jadwal.create') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Today's Bookings -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bookmark-check me-2"></i>Booking Hari Ini</span>
                <a href="{{ route('guru.bookings') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @forelse($todayBookingsList as $booking)
                    <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded p-2">
                                <i class="bi bi-person-circle text-info fs-3"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $booking->siswa->nama_lengkap }}</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-clock me-1"></i>{{ substr($booking->waktu_mulai, 0, 5) }} - {{ substr($booking->waktu_selesai, 0, 5) }}
                                    </p>
                                    <p class="mb-0">
                                        <span class="badge bg-secondary small">{{ ucfirst($booking->jenis_masalah) }}</span>
                                        <span class="badge bg-{{ $booking->getPriorityBadgeClass() }} small ms-1">{{ ucfirst($booking->tingkat_prioritas) }}</span>
                                    </p>
                                </div>
                                <span class="badge bg-{{ $booking->getStatusBadgeClass() }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-check text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada booking hari ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Notifications and Upcoming Bookings -->
<div class="row mt-4">
    <!-- Notifications -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bell me-2"></i>Notifikasi</span>
                <a href="{{ route('guru.notifications') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @php
                    $unreadNotifications = Auth::user()->notifikasi()->orderBy('created_at', 'desc')->limit(5)->get();
                @endphp
                @forelse($unreadNotifications as $notif)
                    <a href="{{ route('guru.notification.show', $notif->notifikasi_id) }}" 
                       class="text-decoration-none text-dark d-block">
                        <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }} hover-bg-light p-2 rounded">
                            <div class="flex-shrink-0">
                                <div class="bg-{{ $notif->getTypeColorClass() }} bg-opacity-10 rounded p-2">
                                    <i class="bi {{ $notif->getIconClass() }} text-{{ $notif->getTypeColorClass() }}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1 small fw-bold {{ !$notif->is_read ? 'text-primary' : '' }}">
                                    {{ $notif->judul }}
                                    @if(!$notif->is_read)
                                        <span class="badge bg-primary ms-1">Baru</span>
                                    @endif
                                </h6>
                                <p class="small text-muted mb-1">{{ Str::limit($notif->pesan, 60) }}</p>
                                <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-bell-slash text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted small mt-2 mb-0">Tidak ada notifikasi</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Upcoming Bookings -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-range me-2"></i>Booking Mendatang</span>
                <a href="{{ route('guru.bookings') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Siswa</th>
                                <th>Jenis Masalah</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingBookings as $booking)
                                <tr>
                                    <td>{{ $booking->tanggal_booking->format('d/m/Y') }}</td>
                                    <td>{{ substr($booking->waktu_mulai, 0, 5) }}</td>
                                    <td>
                                        <strong>{{ $booking->siswa->nama_lengkap }}</strong><br>
                                        <small class="text-muted">{{ $booking->siswa->kelas }}</small>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($booking->jenis_masalah) }}</span></td>
                                    <td><span class="badge bg-{{ $booking->getPriorityBadgeClass() }}">{{ ucfirst($booking->tingkat_prioritas) }}</span></td>
                                    <td><span class="badge bg-{{ $booking->getStatusBadgeClass() }}">{{ ucfirst($booking->status) }}</span></td>
                                    <td>
                                        <a href="{{ route('guru.bookings.detail', $booking->booking_id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-3">
                                        <span class="text-muted">Tidak ada booking mendatang</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('guru.jadwal.create') }}" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('guru.bookings', ['status' => 'pending']) }}" class="btn btn-warning w-100 mb-2">
                            <i class="bi bi-hourglass-split me-2"></i>Booking Pending
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('guru.riwayat') }}" class="btn btn-info w-100 mb-2">
                            <i class="bi bi-clock-history me-2"></i>Riwayat Konseling
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('guru.students') }}" class="btn btn-success w-100 mb-2">
                            <i class="bi bi-people me-2"></i>Data Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

