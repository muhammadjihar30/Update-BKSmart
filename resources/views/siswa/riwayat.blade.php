@extends('layouts.app')

@section('title', 'Riwayat Konseling')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Konseling</h2>
</div>

<div class="card">
    <div class="card-body">
        @forelse($riwayatList as $riwayat)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="fw-bold mb-2">Konseling dengan {{ $riwayat->guruBk->nama_lengkap }}</h5>
                            
                            <div class="mb-2">
                                <i class="bi bi-calendar text-primary me-2"></i>
                                <strong>{{ $riwayat->tanggal_konseling->format('l, d F Y') }}</strong>
                            </div>
                            
                            <div class="mb-2">
                                <i class="bi bi-clock text-primary me-2"></i>
                                Durasi: {{ $riwayat->durasi_menit }} menit
                            </div>
                            
                            <div class="mb-2">
                                <span class="badge bg-secondary">
                                    {{ ucfirst($riwayat->booking->jenis_masalah) }}
                                </span>
                                <span class="badge bg-{{ $riwayat->getKeberhasilanBadgeClass() }} ms-2">
                                    Tingkat Keberhasilan: {{ $riwayat->getKeberhasilanText() }}
                                </span>
                            </div>
                            
                            @if($riwayat->hasil_konseling)
                                <div class="mt-3">
                                    <h6 class="fw-bold">Hasil Konseling:</h6>
                                    <p class="text-muted">{{ Str::limit($riwayat->hasil_konseling, 200) }}</p>
                                </div>
                            @endif
                            
                            @if($riwayat->rekomendasi)
                                <div class="mt-2">
                                    <h6 class="fw-bold">Rekomendasi:</h6>
                                    <p class="text-muted">{{ Str::limit($riwayat->rekomendasi, 200) }}</p>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4 text-end">
                            <a href="{{ route('siswa.riwayat.detail', $riwayat->riwayat_id) }}" class="btn btn-primary">
                                <i class="bi bi-eye me-2"></i>Lihat Detail
                            </a>
                            
                            @if($riwayat->perlu_rujukan)
                                <div class="alert alert-warning mt-3 mb-0 small">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Perlu rujukan ke: {{ $riwayat->rujukan_ke }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">Belum Ada Riwayat Konseling</h5>
                <p class="text-muted">Anda belum memiliki riwayat konseling yang tercatat</p>
                <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary">
                    <i class="bi bi-calendar-plus me-2"></i>Buat Booking Konseling
                </a>
            </div>
        @endforelse
        
        @if($riwayatList->hasPages())
            <div class="mt-4">
                {{ $riwayatList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

