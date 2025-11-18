@extends('layouts.app')

@section('title', 'Data Siswa')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link active"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-people me-2"></i>Data Siswa</h2>
</div>

<div class="row">
    @forelse($students as $siswa)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="card-title text-center">{{ $siswa->nama_lengkap }}</h5>
                    <div class="text-center mb-3">
                        <span class="badge bg-primary">{{ $siswa->kelas }}</span>
                        @if($siswa->jurusan)
                            <span class="badge bg-secondary">{{ $siswa->jurusan }}</span>
                        @endif
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><strong>NIS:</strong></td>
                            <td>{{ $siswa->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Gender:</strong></td>
                            <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                    </table>
                    <div class="d-grid">
                        <a href="{{ route('guru.students.detail', $siswa->siswa_id) }}" class="btn btn-primary">
                            <i class="bi bi-eye me-2"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">Belum Ada Data Siswa</h5>
                    <p class="text-muted">Siswa akan muncul di sini setelah melakukan booking konseling dengan Anda</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection

