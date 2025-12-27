<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatKonseling extends Model
{
    use HasFactory;

    protected $table = 'riwayat_konseling';
    protected $primaryKey = 'riwayat_id';
    public $incrementing = true;

    protected $fillable = [
        'booking_id',
        'siswa_id',
        'guru_id',
        'tanggal_konseling',
        'durasi_menit',
        'diagnosa',
        'intervensi',
        'hasil_konseling',
        'rekomendasi',
        'tindak_lanjut',
        'perlu_rujukan',
        'rujukan_ke',
        'tingkat_keberhasilan',
        'catatan_rahasia',
        'lampiran',
    ];

    protected $casts = [
        'tanggal_konseling' => 'datetime',
        'perlu_rujukan' => 'boolean',
        'durasi_menit' => 'integer',
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(BookingKonseling::class, 'booking_id', 'booking_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_id', 'guru_id');
    }

    // Helper methods
    public function getKeberhasilanText()
    {
        return match($this->tingkat_keberhasilan) {
            '1' => 'Sangat Kurang',
            '2' => 'Kurang',
            '3' => 'Cukup',
            '4' => 'Baik',
            '5' => 'Sangat Baik',
            default => 'Belum Dinilai',
        };
    }

    public function getKeberhasilanBadgeClass()
    {
        return match($this->tingkat_keberhasilan) {
            '1' => 'danger',
            '2' => 'warning',
            '3' => 'info',
            '4' => 'primary',
            '5' => 'success',
            default => 'secondary',
        };
    }
}

