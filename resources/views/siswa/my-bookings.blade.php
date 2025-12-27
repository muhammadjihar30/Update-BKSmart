@extends('layouts.app')

@section('title', 'Booking Saya')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link active"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-bookmark me-2"></i>Booking Saya</h2>
    <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Buat Booking Baru
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Active Bookings -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock me-2"></i>Booking Aktif</h5>
    </div>
    <div class="card-body">
        @forelse($activeBookings as $booking)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0">{{ $booking->guruBk->nama_lengkap }}</h5>
                                <span class="badge bg-{{ $booking->getStatusBadgeClass() }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            
                            <div class="mb-2">
                                <i class="bi bi-calendar text-primary me-2"></i>
                                <strong>{{ $booking->tanggal_booking->format('l, d F Y') }}</strong>
                            </div>
                            
                            <div class="mb-2">
                                <i class="bi bi-clock text-primary me-2"></i>
                                {{ substr($booking->waktu_mulai, 0, 5) }} - {{ substr($booking->waktu_selesai, 0, 5) }} WIB
                            </div>
                            
                            @if($booking->jadwal && $booking->jadwal->lokasi)
                                <div class="mb-2">
                                    <i class="bi bi-geo-alt text-primary me-2"></i>
                                    {{ $booking->jadwal->lokasi }}
                                </div>
                            @endif
                            
                            <div class="mb-2">
                                <span class="badge bg-{{ $booking->getPriorityBadgeClass() }} me-2">
                                    {{ ucfirst($booking->tingkat_prioritas) }}
                                </span>
                                <span class="badge bg-secondary">
                                    {{ ucfirst($booking->jenis_masalah) }}
                                </span>
                            </div>
                            
                            <div class="mt-2">
                                <small class="text-muted">
                                    <strong>Deskripsi:</strong> {{ Str::limit($booking->deskripsi_masalah, 150) }}
                                </small>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="d-grid gap-2">
                                @if($booking->canBeCancelled())
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $booking->booking_id }}">
                                        <i class="bi bi-x-circle me-1"></i>Batalkan Booking
                                    </button>
                                @endif
                                
                                @if($booking->status == 'confirmed')
                                    <div class="alert alert-success small mb-0">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Booking sudah dikonfirmasi
                                    </div>
                                @elseif($booking->status == 'completed')
                                    <div class="alert alert-info small mb-0">
                                        <i class="bi bi-check2-all me-1"></i>
                                        Konseling selesai
                                    </div>
                                @elseif($booking->status == 'pending')
                                    <div class="alert alert-warning small mb-0">
                                        <i class="bi bi-hourglass-split me-1"></i>
                                        Menunggu konfirmasi
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Cancel Modal -->
            <div class="modal fade" id="cancelModal{{ $booking->booking_id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Batalkan Booking</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="{{ route('siswa.booking.cancel', $booking->booking_id) }}">
                            @csrf
                            <div class="modal-body">
                                <p>Anda yakin ingin membatalkan booking konseling ini?</p>
                                <div class="mb-3">
                                    <label class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                                    <textarea name="alasan_pembatalan" class="form-control" rows="3" required 
                                              placeholder="Jelaskan alasan pembatalan..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-4">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-2">Tidak ada booking aktif</p>
                <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Buat Booking Baru
                </a>
            </div>
        @endforelse
    </div>
</div>

<!-- Past Bookings -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-archive me-2"></i>Riwayat Booking</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Guru BK</th>
                        <th>Jenis Masalah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pastBookings as $booking)
                        <tr>
                            <td>{{ $booking->tanggal_booking->format('d/m/Y') }}</td>
                            <td>{{ $booking->guruBk->nama_lengkap }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($booking->jenis_masalah) }}</span></td>
                            <td><span class="badge bg-{{ $booking->getStatusBadgeClass() }}">{{ ucfirst($booking->status) }}</span></td>
                            <td>
                                @if($booking->riwayat)
                                    <a href="{{ route('siswa.riwayat.detail', $booking->riwayat->riwayat_id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye me-1"></i>Lihat Riwayat
                                    </a>
                                @else
                                    <span class="text-muted small">Belum ada riwayat</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3">
                                <span class="text-muted">Belum ada riwayat booking</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($pastBookings->hasPages())
            <div class="mt-3">
                {{ $pastBookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

