@extends('layouts.app')

@section('title', 'Riwayat Konseling')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Konseling</h2>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('guru.riwayat') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cari Siswa</label>
                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Nama atau NIS...">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Riwayat List -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Jenis Masalah</th>
                        <th>Durasi</th>
                        <th>Keberhasilan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatList as $riwayat)
                        <tr>
                            <td>{{ $riwayat->tanggal_konseling->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $riwayat->siswa->nama_lengkap }}</strong><br>
                                <small class="text-muted">{{ $riwayat->siswa->kelas }}</small>
                            </td>
                            <td><span class="badge bg-secondary">{{ ucfirst($riwayat->booking->jenis_masalah) }}</span></td>
                            <td>{{ $riwayat->durasi_menit }} menit</td>
                            <td>
                                <span class="badge bg-{{ $riwayat->getKeberhasilanBadgeClass() }}">
                                    {{ $riwayat->getKeberhasilanText() }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('guru.riwayat.detail', $riwayat->riwayat_id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-journal-x text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Belum ada riwayat konseling</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($riwayatList->hasPages())
            <div class="mt-3">
                {{ $riwayatList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

