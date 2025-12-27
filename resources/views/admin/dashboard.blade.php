@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar')
    <li><a href="{{ route('admin.dashboard') }}" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('admin.users') }}" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="{{ route('admin.guru.create') }}" class="nav-link"><i class="bi bi-person-plus"></i> Tambah Guru BK</a></li>
    <li><a href="{{ route('admin.notifications.index') }}" class="nav-link"><i class="bi bi-bell"></i> Kelola Notifikasi</a></li>
    <li><a href="{{ route('admin.settings') }}" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
    <li><a href="{{ route('admin.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Admin</h2>
    <div class="text-end">
        <small class="text-muted">{{ now()->isoFormat('dddd, D MMMM Y') }}</small>
    </div>
</div>

<!-- Statistik Pengguna -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Pengguna</h6>
                        <h2 class="fw-bold mb-0 text-primary">{{ $stats['totalUsers'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-people-fill text-primary" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Siswa</h6>
                        <h2 class="fw-bold mb-0 text-success">{{ $stats['totalSiswa'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-person text-success" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Guru BK</h6>
                        <h2 class="fw-bold mb-0 text-warning">{{ $stats['totalGuru'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-person-badge text-warning" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Admin</h6>
                        <h2 class="fw-bold mb-0 text-danger">{{ $stats['totalAdmin'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-shield-check text-danger" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Booking -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Booking</h6>
                        <h2 class="fw-bold mb-0 text-info">{{ $bookingStats['total'] ?? 0 }}</h2>
                        <small class="text-muted">Hari ini: {{ $bookingStats['today'] ?? 0 }}</small>
                    </div>
                    <i class="bi bi-calendar-check text-info" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pending</h6>
                        <h2 class="fw-bold mb-0 text-warning">{{ $bookingStats['pending'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-hourglass-split text-warning" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Confirmed</h6>
                        <h2 class="fw-bold mb-0 text-primary">{{ $bookingStats['confirmed'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-check-circle text-primary" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Completed</h6>
                        <h2 class="fw-bold mb-0 text-success">{{ $bookingStats['completed'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-check2-all text-success" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Konseling & Jadwal -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Konseling</h6>
                        <h2 class="fw-bold mb-0 text-success">{{ $riwayatStats['total'] ?? 0 }}</h2>
                        <small class="text-muted">Bulan ini: {{ $riwayatStats['thisMonth'] ?? 0 }}</small>
                    </div>
                    <i class="bi bi-clipboard-check text-success" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Rata-rata Durasi</h6>
                        <h2 class="fw-bold mb-0 text-info">{{ number_format($riwayatStats['avgDuration'] ?? 0, 0) }} menit</h2>
                    </div>
                    <i class="bi bi-clock text-info" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Jadwal Tersedia</h6>
                        <h2 class="fw-bold mb-0 text-primary">{{ $jadwalStats['active'] ?? 0 }}</h2>
                        <small class="text-muted">Hari ini: {{ $jadwalStats['today'] ?? 0 }}</small>
                    </div>
                    <i class="bi bi-calendar-event text-primary" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Statistik 7 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="bookingChart" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Distribusi Total Pengguna</h5>
            </div>
            <div class="card-body">
                <canvas id="userChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Data Terbaru & Top Performers -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Booking Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Guru</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings as $booking)
                            <tr>
                                <td>
                                    <small>{{ $booking->siswa->nama_lengkap ?? '-' }}</small>
                                </td>
                                <td>
                                    <small>{{ $booking->guruBk->nama_lengkap ?? '-' }}</small>
                                </td>
                                <td>
                                    <small>{{ $booking->tanggal_booking ? $booking->tanggal_booking->format('d M Y') : '-' }}</small>
                                </td>
                                <td>
                                    @if($booking->status)
                                        <span class="badge bg-{{ $booking->getStatusBadgeClass() }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-trophy me-2"></i>Top 5 Guru BK Teraktif</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($topGurus as $index => $guru)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary me-2">#{{ $index + 1 }}</span>
                            <strong>{{ $guru->nama_lengkap ?? '-' }}</strong>
                        </div>
                        <span class="badge bg-success">{{ $guru->total_booking ?? 0 }} booking</span>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted">Tidak ada data</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-people me-2"></i>Manajemen User
            </div>
            <div class="card-body">
                <p class="text-muted small">Kelola akun siswa, guru BK, dan admin</p>
                <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-right-circle me-1"></i>Masuk
                </a>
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
                <a href="{{ route('admin.settings') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-right-circle me-1"></i>Masuk
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Line Chart - Booking 7 Hari Terakhir
    const bookingCtx = document.getElementById('bookingChart').getContext('2d');
    const bookingChart = new Chart(bookingCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($chartData, 'date')) !!},
            datasets: [{
                label: 'Booking',
                data: {!! json_encode(array_column($chartData, 'bookings')) !!},
                borderColor: 'rgb(13, 110, 253)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4
            }, {
                label: 'Konseling Selesai',
                data: {!! json_encode(array_column($chartData, 'completed')) !!},
                borderColor: 'rgb(25, 135, 84)',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Pie Chart - Distribusi Total Pengguna
    const userCtx = document.getElementById('userChart').getContext('2d');
    const userChart = new Chart(userCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($userDistribution)) !!},
            datasets: [{
                data: {!! json_encode(array_values($userDistribution)) !!},
                backgroundColor: [
                    'rgb(25, 135, 84)',   // Siswa - Success
                    'rgb(255, 193, 7)',    // Guru BK - Warning
                    'rgb(220, 53, 69)'     // Admin - Danger
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.parsed + ' pengguna';
                            return label;
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
