@extends('layouts.app')

@section('title', 'Jadwal Konseling')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link active"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-calendar-check me-2"></i>Jadwal Konseling Tersedia</h2>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('siswa.jadwal') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Guru BK</label>
                <select name="guru_id" class="form-select">
                    <option value="">Semua Guru BK</option>
                    @foreach($guruList as $guru)
                        <option value="{{ $guru->guru_id }}" {{ $selectedGuru == $guru->guru_id ? 'selected' : '' }}>
                            {{ $guru->nama_lengkap }}
                            @if($guru->spesialisasi)
                                - {{ $guru->spesialisasi }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}">
            </div>
            
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Schedule Cards -->
<div class="row">
    @forelse($jadwalList as $jadwal)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $jadwal->guruBk->nama_lengkap }}</h5>
                            @if($jadwal->guruBk->spesialisasi)
                                <p class="text-muted small mb-0">{{ $jadwal->guruBk->spesialisasi }}</p>
                            @endif
                        </div>
                        <span class="badge bg-{{ $jadwal->tipe_konseling == 'online' ? 'info' : 'primary' }}">
                            {{ ucfirst($jadwal->tipe_konseling) }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-calendar text-primary me-2"></i>
                            <strong>{{ $jadwal->tanggal->format('l, d F Y') }}</strong>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-clock text-primary me-2"></i>
                            <span>{{ substr($jadwal->waktu_mulai, 0, 5) }} - {{ substr($jadwal->waktu_selesai, 0, 5) }} WIB</span>
                        </div>
                        @if($jadwal->lokasi)
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                <span>{{ $jadwal->lokasi }}</span>
                            </div>
                        @endif
                        <div class="d-flex align-items-center">
                            <i class="bi bi-people text-primary me-2"></i>
                            <span>Kuota: {{ $jadwal->terisi }}/{{ $jadwal->kuota }}</span>
                            @if($jadwal->getRemainingQuota() <= 2 && $jadwal->getRemainingQuota() > 0)
                                <span class="badge bg-warning ms-2">Hampir Penuh</span>
                            @endif
                        </div>
                    </div>
                    
                    @if($jadwal->catatan)
                        <div class="alert alert-info small mb-3">
                            <i class="bi bi-info-circle me-1"></i>{{ $jadwal->catatan }}
                        </div>
                    @endif
                    
                    @if($jadwal->isAvailable())
                        <a href="{{ route('siswa.booking.form', $jadwal->jadwal_id) }}" class="btn btn-primary w-100">
                            <i class="bi bi-calendar-plus me-2"></i>Booking Sekarang
                        </a>
                    @else
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="bi bi-x-circle me-2"></i>Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">Tidak Ada Jadwal Tersedia</h5>
                    <p class="text-muted">Belum ada jadwal konseling yang dibuka untuk kriteria yang dipilih.</p>
                    @if($selectedGuru || $selectedDate != now()->toDateString())
                        <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($jadwalList->count() > 0)
    <div class="mt-3">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Catatan:</strong> Silakan pilih jadwal yang sesuai dengan kebutuhan Anda. Setelah booking, Anda akan menerima konfirmasi dari Guru BK.
        </div>
    </div>
@endif
@endsection

