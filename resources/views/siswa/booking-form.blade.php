@extends('layouts.app')

@section('title', 'Form Booking Konseling')

@section('sidebar')
    <li><a href="{{ route('siswa.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('siswa.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="{{ route('siswa.my-bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="{{ route('siswa.riwayat') }}" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('siswa.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Form Booking Konseling</h5>
            </div>
            <div class="card-body">
                <!-- Jadwal Info -->
                <div class="alert alert-info">
                    <h6 class="fw-bold">Detail Jadwal</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Guru BK:</strong> {{ $jadwal->guruBk->nama_lengkap }}</p>
                            <p class="mb-1"><strong>Tanggal:</strong> {{ $jadwal->tanggal->format('d/m/Y') }}</p>
                            <p class="mb-0"><strong>Waktu:</strong> {{ substr($jadwal->waktu_mulai, 0, 5) }} - {{ substr($jadwal->waktu_selesai, 0, 5) }} WIB</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Tipe:</strong> {{ ucfirst($jadwal->tipe_konseling) }}</p>
                            <p class="mb-1"><strong>Lokasi:</strong> {{ $jadwal->lokasi ?? 'Belum ditentukan' }}</p>
                            <p class="mb-0"><strong>Kuota Tersisa:</strong> {{ $jadwal->getRemainingQuota() }}</p>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('siswa.booking.store', $jadwal->jadwal_id) }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Jenis Masalah <span class="text-danger">*</span></label>
                        <select name="jenis_masalah" class="form-select @error('jenis_masalah') is-invalid @enderror" required>
                            <option value="">Pilih jenis masalah...</option>
                            <option value="akademik" {{ old('jenis_masalah') == 'akademik' ? 'selected' : '' }}>Akademik (Belajar, Prestasi)</option>
                            <option value="pribadi" {{ old('jenis_masalah') == 'pribadi' ? 'selected' : '' }}>Pribadi (Personal, Emosional)</option>
                            <option value="sosial" {{ old('jenis_masalah') == 'sosial' ? 'selected' : '' }}>Sosial (Hubungan, Pertemanan)</option>
                            <option value="karir" {{ old('jenis_masalah') == 'karir' ? 'selected' : '' }}>Karir (Masa Depan, Kuliah)</option>
                            <option value="lainnya" {{ old('jenis_masalah') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('jenis_masalah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tingkat Prioritas <span class="text-danger">*</span></label>
                        <select name="tingkat_prioritas" class="form-select @error('tingkat_prioritas') is-invalid @enderror" required>
                            <option value="rendah" {{ old('tingkat_prioritas') == 'rendah' ? 'selected' : '' }}>Rendah (Konsultasi Biasa)</option>
                            <option value="sedang" {{ old('tingkat_prioritas', 'sedang') == 'sedang' ? 'selected' : '' }}>Sedang (Perlu Perhatian)</option>
                            <option value="tinggi" {{ old('tingkat_prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi (Penting)</option>
                            <option value="urgent" {{ old('tingkat_prioritas') == 'urgent' ? 'selected' : '' }}>Urgent (Sangat Mendesak)</option>
                        </select>
                        @error('tingkat_prioritas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Masalah <span class="text-danger">*</span></label>
                        <textarea name="deskripsi_masalah" rows="5" class="form-control @error('deskripsi_masalah') is-invalid @enderror" 
                                  placeholder="Jelaskan masalah atau topik yang ingin Anda konsultasikan..." required>{{ old('deskripsi_masalah') }}</textarea>
                        <div class="form-text">Jelaskan secara singkat masalah atau hal yang ingin dikonsultasikan (maksimal 1000 karakter)</div>
                        @error('deskripsi_masalah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Catatan Penting:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Harap hadir tepat waktu sesuai jadwal yang dipilih</li>
                            <li>Jika berhalangan hadir, batalkan booking minimal 2 jam sebelum jadwal</li>
                            <li>Data konseling Anda bersifat rahasia dan hanya dapat diakses oleh Anda dan Guru BK</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('siswa.jadwal') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

