@extends('layouts.app')

@section('title', 'Catat Hasil Konseling')

@section('sidebar')
    <li><a href="{{ route('guru.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('guru.jadwal') }}" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="{{ route('guru.bookings') }}" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="{{ route('guru.riwayat') }}" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="{{ route('guru.students') }}" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="{{ route('guru.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Catat Hasil Konseling</h5>
            </div>
            <div class="card-body">
                <!-- Info Booking -->
                <div class="alert alert-info">
                    <h6 class="fw-bold">Informasi Booking</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Siswa:</strong> {{ $booking->siswa->nama_lengkap }} ({{ $booking->siswa->kelas }})</p>
                            <p class="mb-0"><strong>Tanggal:</strong> {{ $booking->tanggal_booking->format('d/m/Y') }} | {{ substr($booking->waktu_mulai, 0, 5) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Jenis Masalah:</strong> {{ ucfirst($booking->jenis_masalah) }}</p>
                            <p class="mb-0"><strong>Prioritas:</strong> {{ ucfirst($booking->tingkat_prioritas) }}</p>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('guru.riwayat.store', $booking->booking_id) }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal & Waktu Konseling <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="tanggal_konseling" class="form-control @error('tanggal_konseling') is-invalid @enderror" 
                                   value="{{ old('tanggal_konseling', now()->format('Y-m-d\TH:i')) }}" required>
                            @error('tanggal_konseling')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Durasi (Menit) <span class="text-danger">*</span></label>
                            <input type="number" name="durasi_menit" class="form-control @error('durasi_menit') is-invalid @enderror" 
                                   value="{{ old('durasi_menit', 45) }}" min="15" max="180" required>
                            @error('durasi_menit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Diagnosa</label>
                        <textarea name="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror" rows="3" 
                                  placeholder="Identifikasi masalah atau kondisi siswa...">{{ old('diagnosa') }}</textarea>
                        @error('diagnosa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Intervensi yang Dilakukan <span class="text-danger">*</span></label>
                        <textarea name="intervensi" class="form-control @error('intervensi') is-invalid @enderror" rows="4" 
                                  placeholder="Jelaskan teknik atau metode konseling yang digunakan..." required>{{ old('intervensi') }}</textarea>
                        @error('intervensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Hasil Konseling</label>
                        <textarea name="hasil_konseling" class="form-control @error('hasil_konseling') is-invalid @enderror" rows="3" 
                                  placeholder="Hasil dan respon siswa terhadap konseling...">{{ old('hasil_konseling') }}</textarea>
                        @error('hasil_konseling')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rekomendasi</label>
                        <textarea name="rekomendasi" class="form-control @error('rekomendasi') is-invalid @enderror" rows="3" 
                                  placeholder="Saran dan rekomendasi untuk siswa...">{{ old('rekomendasi') }}</textarea>
                        @error('rekomendasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tindak Lanjut</label>
                        <textarea name="tindak_lanjut" class="form-control @error('tindak_lanjut') is-invalid @enderror" rows="2" 
                                  placeholder="Langkah selanjutnya yang perlu dilakukan...">{{ old('tindak_lanjut') }}</textarea>
                        @error('tindak_lanjut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tingkat Keberhasilan <span class="text-danger">*</span></label>
                            <select name="tingkat_keberhasilan" class="form-select @error('tingkat_keberhasilan') is-invalid @enderror" required>
                                <option value="">Pilih...</option>
                                <option value="1" {{ old('tingkat_keberhasilan') == '1' ? 'selected' : '' }}>1 - Sangat Kurang</option>
                                <option value="2" {{ old('tingkat_keberhasilan') == '2' ? 'selected' : '' }}>2 - Kurang</option>
                                <option value="3" {{ old('tingkat_keberhasilan') == '3' ? 'selected' : '' }}>3 - Cukup</option>
                                <option value="4" {{ old('tingkat_keberhasilan') == '4' ? 'selected' : '' }}>4 - Baik</option>
                                <option value="5" {{ old('tingkat_keberhasilan') == '5' ? 'selected' : '' }}>5 - Sangat Baik</option>
                            </select>
                            @error('tingkat_keberhasilan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rujukan</label>
                            <div class="form-check mt-2">
                                <input type="hidden" name="perlu_rujukan" value="0">
                                <input class="form-check-input" type="checkbox" name="perlu_rujukan" id="perluRujukan" value="1"
                                       {{ old('perlu_rujukan', false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="perluRujukan">
                                    Perlu rujukan ke pihak lain
                                </label>
                            </div>
                            <input type="text" name="rujukan_ke" class="form-control mt-2" value="{{ old('rujukan_ke') }}" 
                                   placeholder="Rujuk ke...">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan Rahasia (Hanya Guru BK)</label>
                        <textarea name="catatan_rahasia" class="form-control @error('catatan_rahasia') is-invalid @enderror" rows="2" 
                                  placeholder="Catatan pribadi yang tidak akan ditampilkan ke siswa...">{{ old('catatan_rahasia') }}</textarea>
                        @error('catatan_rahasia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Penting:</strong> Riwayat konseling bersifat rahasia. Pastikan data yang dimasukkan akurat dan lengkap.
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('guru.bookings') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Riwayat Konseling
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

