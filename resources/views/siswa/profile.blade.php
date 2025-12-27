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

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Terdapat kesalahan:</h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    @if($siswa->foto_profil)
                        <img src="{{ asset('storage/' . $siswa->foto_profil) }}" alt="Foto Profil" 
                             class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #0d6efd;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <i class="bi bi-person-circle text-primary" style="font-size: 6rem; display: none;"></i>
                    @else
                        <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
                    @endif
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
                <form method="POST" action="{{ route('siswa.profile.update') }}" id="profileForm" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="foto_profil" class="form-control @error('foto_profil') is-invalid @enderror" 
                               accept="image/jpeg,image/png,image/jpg" id="fotoProfil">
                        <small class="form-text text-muted">Format: JPG, PNG. Maksimal 5MB</small>
                        @if($siswa->foto_profil)
                            <div class="mt-2">
                                <small class="text-muted">Foto saat ini:</small><br>
                                <img src="{{ asset('storage/' . $siswa->foto_profil) }}" alt="Foto Profil" 
                                     class="mt-1 rounded" style="max-width: 150px; max-height: 150px; object-fit: cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <small class="text-danger" style="display: none;">Foto tidak dapat dimuat</small>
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
                            <label class="form-label">NIS</label>
                            <input type="tel" class="form-control" value="{{ $siswa->nis }}" disabled 
                                   pattern="[0-9]*" inputmode="numeric">
                            <small class="form-text text-muted">NIS tidak dapat diubah</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" 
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
                            <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $siswa->jurusan ?? '') }}" placeholder="Contoh: Teknik Permesinan">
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
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form && submitBtn) {
        // Debug logging
        form.addEventListener('submit', function(e) {
            console.log('Form submit event triggered');
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            // Check if form is valid
            if (!form.checkValidity()) {
                console.log('Form validation failed');
                e.preventDefault();
                e.stopPropagation();
                form.classList.add('was-validated');
                return false;
            }
            
            // Disable button to prevent double submit
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            
            // Form akan submit secara normal
            return true;
        });
        
        // Re-enable button if form validation fails
        form.addEventListener('invalid', function(e) {
            setTimeout(function() {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Simpan Perubahan';
            }, 100);
        }, true);
    }
});
</script>
@endpush

@endsection


