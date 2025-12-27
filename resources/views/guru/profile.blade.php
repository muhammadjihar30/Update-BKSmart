@extends('layouts.app')

@section('title', 'Profile Guru BK')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link active"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    @if($guru->foto_profil)
                        <img src="{{ asset('storage/' . $guru->foto_profil) }}" alt="Foto Profil" 
                             class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #0d6efd;">
                    @else
                        <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
                    @endif
                </div>
                <h4 class="fw-bold">{{ $guru->nama_lengkap }}</h4>
                <p class="text-muted">{{ Auth::user()->email }}</p>
                <div class="mt-3">
                    <span class="badge bg-primary">Guru BK</span>
                    @if($guru->spesialisasi)
                        <span class="badge bg-secondary mt-2 d-block">{{ $guru->spesialisasi }}</span>
                    @endif
                </div>
                <div class="mt-3">
                    <span class="badge bg-{{ ($guru->is_available ?? false) ? 'success' : 'secondary' }}">
                        {{ ($guru->is_available ?? false) ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>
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
                <form method="POST" action="{{ route('guru.profile.update') }}" id="profileForm" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="foto_profil" class="form-control @error('foto_profil') is-invalid @enderror" 
                               accept="image/jpeg,image/png,image/jpg" id="fotoProfil">
                        <small class="form-text text-muted">Format: JPG, PNG. Maksimal 5MB</small>
                        @if($guru->foto_profil)
                            <div class="mt-2">
                                <small class="text-muted">Foto saat ini:</small><br>
                                <img src="{{ asset('storage/' . $guru->foto_profil) }}" alt="Foto Profil" 
                                     class="mt-1 rounded" style="max-width: 150px; max-height: 150px;">
                            </div>
                        @endif
                        @error('foto_profil')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control" value="{{ $guru->nip }}" disabled>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $guru->nama_lengkap) }}" 
                                   pattern="[a-zA-Z\s]+" 
                                   title="Nama lengkap hanya boleh berisi huruf dan spasi"
                                   onkeypress="return isLetterKey(event)" required>
                            @error('nama_lengkap')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control" value="{{ old('spesialisasi', $guru->spesialisasi ?? '') }}" placeholder="Contoh: Konseling Akademik & Karir">
                        @error('spesialisasi')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="3" placeholder="Ceritakan sedikit tentang Anda...">{{ old('bio', $guru->bio ?? '') }}</textarea>
                        @error('bio')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap...">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="tel" name="phone_number" class="form-control" value="{{ old('phone_number', Auth::user()->phone_number) }}"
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
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Ketersediaan</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_available" value="0">
                                <input class="form-check-input" type="checkbox" name="is_available" id="isAvailable" 
                                       value="1"
                                       {{ old('is_available', $guru->is_available ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isAvailable">
                                    Saya tersedia untuk konseling
                                </label>
                            </div>
                        </div>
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


