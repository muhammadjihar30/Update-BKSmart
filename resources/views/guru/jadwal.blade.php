@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link active"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-calendar-check me-2"></i>Kelola Jadwal Konseling</h2>
    <a href="{{ route('guru.jadwal.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal Baru
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tipe</th>
                        <th>Lokasi</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalList as $jadwal)
                        <tr>
                            <td>
                                <strong>{{ $jadwal->tanggal->format('d/m/Y') }}</strong><br>
                                <small class="text-muted">{{ $jadwal->tanggal->format('l') }}</small>
                            </td>
                            <td>
                                {{ substr($jadwal->waktu_mulai, 0, 5) }} - {{ substr($jadwal->waktu_selesai, 0, 5) }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $jadwal->tipe_konseling == 'online' ? 'info' : 'primary' }}">
                                    {{ ucfirst($jadwal->tipe_konseling) }}
                                </span>
                            </td>
                            <td>{{ $jadwal->lokasi ?? '-' }}</td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar {{ $jadwal->isFull() ? 'bg-danger' : 'bg-success' }}" 
                                         role="progressbar" 
                                         style="width: {{ ($jadwal->terisi / $jadwal->kuota) * 100 }}%">
                                        {{ $jadwal->terisi }}/{{ $jadwal->kuota }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($jadwal->is_active)
                                    @if($jadwal->isPast())
                                        <span class="badge bg-secondary">Selesai</span>
                                    @elseif($jadwal->isFull())
                                        <span class="badge bg-danger">Penuh</span>
                                    @else
                                        <span class="badge bg-success">Tersedia</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('guru.jadwal.edit', $jadwal->jadwal_id) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($jadwal->terisi == 0)
                                        <form action="{{ route('guru.jadwal.delete', $jadwal->jadwal_id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Belum ada jadwal yang dibuat</p>
                                <a href="{{ route('guru.jadwal.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($jadwalList->hasPages())
            <div class="mt-3">
                {{ $jadwalList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

