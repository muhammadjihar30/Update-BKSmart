@extends('layouts.app')

@section('title', 'Notifikasi')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-bell me-2"></i>Notifikasi</h2>
</div>

<div class="card">
    <div class="card-body">
        @forelse($notifications as $notif)
            <a href="{{ route('siswa.notification.show', $notif->notifikasi_id) }}" 
               class="text-decoration-none text-dark notification-item {{ !$notif->is_read ? 'unread' : '' }}"
               style="display: block;">
                <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }} hover-bg-light p-2 rounded">
                    <div class="flex-shrink-0">
                        <div class="bg-{{ $notif->getTypeColorClass() }} bg-opacity-10 rounded p-3">
                            <i class="bi {{ $notif->getIconClass() }} text-{{ $notif->getTypeColorClass() }} fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="mb-1 fw-bold">
                                {{ $notif->judul }}
                                @if(!$notif->is_read)
                                    <span class="badge bg-primary ms-2">Baru</span>
                                @endif
                            </h6>
                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="text-muted mb-1">{{ $notif->pesan }}</p>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $notif->created_at->format('d/m/Y H:i') }}
                            @if($notif->booking)
                                <span class="badge bg-info ms-2">Booking #{{ $notif->booking_id }}</span>
                            @endif
                        </small>
                    </div>
                </div>
            </a>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">Tidak Ada Notifikasi</h5>
                <p class="text-muted">Anda belum memiliki notifikasi</p>
            </div>
        @endforelse
        
        @if($notifications->hasPages())
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.notification-item:hover .hover-bg-light {
    background-color: #f8f9fa !important;
}
.notification-item.unread {
    background-color: #e7f3ff;
}
.notification-item.unread:hover {
    background-color: #d4ebff !important;
}
</style>
@endsection

