@extends('layouts.app')

@section('title', 'Edit Riwayat Konseling')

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
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Riwayat Konseling</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Siswa:</strong> {{ $riwayat->siswa->nama_lengkap }} | 
                    <strong>Tanggal:</strong> {{ $riwayat->tanggal_konseling->format('d/m/Y H:i') }}
                </div>
                
                <form method="POST" action="{{ route('guru.riwayat.update', $riwayat->riwayat_id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Durasi (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="durasi_menit" class="form-control" 
                               value="{{ old('durasi_menit', $riwayat->durasi_menit) }}" min="15" max="180" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Diagnosa</label>
                        <textarea name="diagnosa" class="form-control" rows="3">{{ old('diagnosa', $riwayat->diagnosa) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Intervensi yang Dilakukan <span class="text-danger">*</span></label>
                        <textarea name="intervensi" class="form-control" rows="4" required>{{ old('intervensi', $riwayat->intervensi) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Hasil Konseling</label>
                        <textarea name="hasil_konseling" class="form-control" rows="3">{{ old('hasil_konseling', $riwayat->hasil_konseling) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rekomendasi</label>
                        <textarea name="rekomendasi" class="form-control" rows="3">{{ old('rekomendasi', $riwayat->rekomendasi) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tindak Lanjut</label>
                        <textarea name="tindak_lanjut" class="form-control" rows="2">{{ old('tindak_lanjut', $riwayat->tindak_lanjut) }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tingkat Keberhasilan <span class="text-danger">*</span></label>
                            <select name="tingkat_keberhasilan" class="form-select" required>
                                <option value="1" {{ old('tingkat_keberhasilan', $riwayat->tingkat_keberhasilan) == '1' ? 'selected' : '' }}>1 - Sangat Kurang</option>
                                <option value="2" {{ old('tingkat_keberhasilan', $riwayat->tingkat_keberhasilan) == '2' ? 'selected' : '' }}>2 - Kurang</option>
                                <option value="3" {{ old('tingkat_keberhasilan', $riwayat->tingkat_keberhasilan) == '3' ? 'selected' : '' }}>3 - Cukup</option>
                                <option value="4" {{ old('tingkat_keberhasilan', $riwayat->tingkat_keberhasilan) == '4' ? 'selected' : '' }}>4 - Baik</option>
                                <option value="5" {{ old('tingkat_keberhasilan', $riwayat->tingkat_keberhasilan) == '5' ? 'selected' : '' }}>5 - Sangat Baik</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rujukan</label>
                            <div class="form-check mt-2">
                                <input type="hidden" name="perlu_rujukan" value="0">
                                <input class="form-check-input" type="checkbox" name="perlu_rujukan" id="perluRujukan" value="1"
                                       {{ old('perlu_rujukan', $riwayat->perlu_rujukan) ? 'checked' : '' }}>
                                <label class="form-check-label" for="perluRujukan">
                                    Perlu rujukan ke pihak lain
                                </label>
                            </div>
                            <input type="text" name="rujukan_ke" class="form-control mt-2" 
                                   value="{{ old('rujukan_ke', $riwayat->rujukan_ke) }}" placeholder="Rujuk ke...">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan Rahasia</label>
                        <textarea name="catatan_rahasia" class="form-control" rows="2">{{ old('catatan_rahasia', $riwayat->catatan_rahasia) }}</textarea>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('guru.riwayat.detail', $riwayat->riwayat_id) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Riwayat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

