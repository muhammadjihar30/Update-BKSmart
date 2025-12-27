@extends('layouts.app')

@section('title', 'Booking Masuk')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link active"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-bookmark me-2"></i>Booking Masuk</h2>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('guru.bookings') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}">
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

<!-- Bookings List -->
<div class="card">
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
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->tanggal_booking->format('d/m/Y') }}</td>
                            <td>{{ substr($booking->waktu_mulai, 0, 5) }}</td>
                            <td>
                                <strong>{{ $booking->siswa->nama_lengkap }}</strong><br>
                                <small class="text-muted">{{ $booking->siswa->kelas }} - {{ $booking->siswa->nis }}</small>
                            </td>
                            <td><span class="badge bg-secondary">{{ ucfirst($booking->jenis_masalah) }}</span></td>
                            <td><span class="badge bg-{{ $booking->getPriorityBadgeClass() }}">{{ ucfirst($booking->tingkat_prioritas) }}</span></td>
                            <td><span class="badge bg-{{ $booking->getStatusBadgeClass() }}">{{ ucfirst($booking->status) }}</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('guru.bookings.detail', $booking->booking_id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    @if(in_array($booking->status, ['confirmed', 'completed']))
                                        <a href="{{ route('guru.bookings.export-pdf', $booking->booking_id) }}" class="btn btn-sm btn-danger" target="_blank" title="Export PDF">
                                            <i class="bi bi-file-pdf"></i> PDF
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Tidak ada booking</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($bookings->hasPages())
            <div class="mt-3">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

