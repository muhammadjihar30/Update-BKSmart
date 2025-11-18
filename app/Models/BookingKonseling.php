<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingKonseling extends Model
{
    use HasFactory;

    protected $table = 'booking_konseling';
    protected $primaryKey = 'booking_id';

    protected $fillable = [
        'jadwal_id',
        'siswa_id',
        'guru_id',
        'tanggal_booking',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'jenis_masalah',
        'deskripsi_masalah',
        'tingkat_prioritas',
        'alasan_pembatalan',
    ];

    protected $casts = [
        'tanggal_booking' => 'date',
    ];

    // Relationships
    public function jadwal()
    {
        return $this->belongsTo(JadwalTersedia::class, 'jadwal_id', 'jadwal_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_id', 'guru_id');
    }

    public function riwayat()
    {
        return $this->hasOne(RiwayatKonseling::class, 'booking_id', 'booking_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'booking_id', 'booking_id');
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function canBeCancelled()
    {
        if ($this->isCancelled() || $this->isCompleted()) {
            return false;
        }

        // Allow cancellation up to 2 hours before the scheduled time
        $bookingDateTime = \Carbon\Carbon::parse($this->tanggal_booking->format('Y-m-d') . ' ' . $this->waktu_mulai);
        return $bookingDateTime->subHours(2)->isFuture();
    }

    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'pending' => 'warning',
            'confirmed' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            'no_show' => 'secondary',
            default => 'secondary',
        };
    }

    public function getPriorityBadgeClass()
    {
        return match($this->tingkat_prioritas) {
            'rendah' => 'info',
            'sedang' => 'primary',
            'tinggi' => 'warning',
            'urgent' => 'danger',
            default => 'secondary',
        };
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed']);
    }

    public function scopeUpcoming($query)
    {
        return $query->active()
            ->where('tanggal_booking', '>=', now()->toDateString());
    }
}

