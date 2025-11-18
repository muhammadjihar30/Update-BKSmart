@extends('layouts.app')

@section('title', 'Profile Siswa')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link active"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
                </div>
                <h4 class="fw-bold">{{ $siswa->nama_lengkap }}</h4>
                <p class="text-muted">{{ Auth::user()->email }}</p>
                <div class="mt-3">
                    <span class="badge bg-primary">{{ $siswa->kelas }}</span>
                    @if($siswa->jurusan)
                        <span class="badge bg-secondary">{{ $siswa->jurusan }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Profile</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('siswa.profile.update') }}" id="profileForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIS</label>
                            <input type="tel" class="form-control" value="{{ $siswa->nis }}" disabled 
                                   pattern="[0-9]*" inputmode="numeric">
                            <small class="form-text text-muted">NIS tidak dapat diubah</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" 
                                   pattern="[a-zA-Z\s\.\']+" 
                                   title="Nama lengkap hanya boleh berisi huruf, spasi, titik, dan apostrof"
                                   required>
                            @error('nama_lengkap')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas" class="form-select" required>
                                <option value="">Pilih Kelas...</option>
                                <option value="10" {{ old('kelas', $siswa->kelas) == '10' ? 'selected' : '' }}>10</option>
                                <option value="11" {{ old('kelas', $siswa->kelas) == '11' ? 'selected' : '' }}>11</option>
                                <option value="12" {{ old('kelas', $siswa->kelas) == '12' ? 'selected' : '' }}>12</option>
                            </select>
                            @error('kelas')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $siswa->jurusan ?? '') }}" placeholder="Contoh: Teknik Informatika">
                            @error('jurusan')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}">
                            @error('tanggal_lahir')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap...">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Wali</label>
                            <input type="text" name="nama_wali" class="form-control" value="{{ old('nama_wali', $siswa->nama_wali ?? '') }}" 
                                   pattern="[a-zA-Z\s\.\']*" 
                                   title="Nama wali hanya boleh berisi huruf, spasi, titik, dan apostrof"
                                   placeholder="Nama wali murid">
                            @error('nama_wali')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon Wali</label>
                            <input type="tel" name="telepon_wali" class="form-control" value="{{ old('telepon_wali', $siswa->telepon_wali ?? '') }}"
                                   pattern="[0-9]*" inputmode="numeric" 
                                   onkeypress="return isNumberKey(event)" 
                                   onpaste="return false" 
                                   placeholder="08xxxxxxxxxx">
                            @error('telepon_wali')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">No. HP Pribadi</label>
                        <input type="tel" name="phone_number" class="form-control" value="{{ old('phone_number', Auth::user()->phone_number ?? '') }}"
                               pattern="[0-9]*" inputmode="numeric" 
                               onkeypress="return isNumberKey(event)" 
                               onpaste="return false" 
                               placeholder="08xxxxxxxxxx">
                        <small class="form-text text-muted">Untuk notifikasi WhatsApp</small>
                        @error('phone_number')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


