<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalTersedia extends Model
{
    use HasFactory;

    protected $table = 'jadwal_tersedia';
    protected $primaryKey = 'jadwal_id';

    protected $fillable = [
        'guru_id',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'kuota',
        'terisi',
        'lokasi',
        'tipe_konseling',
        'catatan',
        'is_active',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_active' => 'boolean',
        'kuota' => 'integer',
        'terisi' => 'integer',
    ];

    // Relationships
    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_id', 'guru_id');
    }

    public function bookings()
    {
        return $this->hasMany(BookingKonseling::class, 'jadwal_id', 'jadwal_id');
    }

    // Helper methods
    public function isAvailable()
    {
        return $this->is_active && $this->terisi < $this->kuota;
    }

    public function getRemainingQuota()
    {
        return $this->kuota - $this->terisi;
    }

    public function isFull()
    {
        return $this->terisi >= $this->kuota;
    }

    public function isPast()
    {
        $jadwalDateTime = \Carbon\Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->waktu_selesai);
        return $jadwalDateTime->isPast();
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->whereRaw('terisi < kuota')
            ->where('tanggal', '>=', now()->toDateString());
    }

    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('tanggal', '>=', now()->toDateString())
            ->where('tanggal', '<=', now()->addDays($days)->toDateString());
    }
}

