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
    <div class="text-muted">
        <small>Total: <strong>{{ $students->count() }}</strong> siswa</small>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('guru.students') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Cari</label>
                <input type="text" class="form-control form-control-sm" name="search" 
                       value="{{ request('search') }}" placeholder="Cari nama atau NIS...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Kelas</label>
                <select class="form-select form-select-sm" name="kelas">
                    <option value="">Semua Kelas</option>
                    <option value="10" {{ request('kelas') == '10' ? 'selected' : '' }}>Kelas 10</option>
                    <option value="11" {{ request('kelas') == '11' ? 'selected' : '' }}>Kelas 11</option>
                    <option value="12" {{ request('kelas') == '12' ? 'selected' : '' }}>Kelas 12</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Jurusan</label>
                <select class="form-select form-select-sm" name="jurusan">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan }}" {{ request('jurusan') == $jurusan ? 'selected' : '' }}>
                            {{ $jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary btn-sm w-100" type="submit">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
            @if(request('search') || request('kelas') || request('jurusan'))
            <div class="col-md-12">
                <a href="{{ route('guru.students') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-circle"></i> Reset Filter
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

@if($studentsByClass->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3">Belum Ada Data Siswa</h5>
            <p class="text-muted">Siswa akan muncul di sini setelah melakukan booking konseling dengan Anda</p>
        </div>
    </div>
@else
    <!-- Tampilkan siswa dikelompokkan berdasarkan kelas -->
    @foreach($studentsByClass as $kelas => $siswaKelas)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-book me-2"></i>Kelas {{ $kelas }}
                    <span class="badge bg-light text-primary ms-2">{{ $siswaKelas->count() }} siswa</span>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($siswaKelas as $siswa)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="me-3">
                                            @if($siswa->foto_profil)
                                                <img src="{{ asset('storage/' . $siswa->foto_profil) }}" 
                                                     alt="Foto Profil" 
                                                     class="rounded-circle" 
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <i class="bi bi-person-circle text-primary" style="font-size: 3rem;"></i>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold">{{ $siswa->nama_lengkap }}</h6>
                                            <small class="text-muted">{{ $siswa->user->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <span class="badge bg-primary">Kelas {{ $siswa->kelas }}</span>
                                        @if($siswa->jurusan)
                                            <span class="badge bg-secondary">{{ $siswa->jurusan }}</span>
                                        @endif
                                    </div>
                                    
                                    <table class="table table-sm table-borderless mb-2">
                                        <tr>
                                            <td width="80"><strong>NIS:</strong></td>
                                            <td>{{ $siswa->nis }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Gender:</strong></td>
                                            <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                        </tr>
                                        @if($siswa->user && $siswa->user->phone_number)
                                        <tr>
                                            <td><strong>HP:</strong></td>
                                            <td>{{ $siswa->user->phone_number }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                    
                                    <div class="d-grid">
                                        <a href="{{ route('guru.students.detail', $siswa->siswa_id) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye me-2"></i>Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
@endif
@endsection
