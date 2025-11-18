<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuruBk extends Model
{
    use HasFactory;

    protected $table = 'guru_bk';
    protected $primaryKey = 'guru_id';

    protected $fillable = [
        'user_id',
        'nip',
        'nama_lengkap',
        'spesialisasi',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'foto_profil',
        'bio',
        'is_available',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function jadwalTersedia()
    {
        return $this->hasMany(JadwalTersedia::class, 'guru_id', 'guru_id');
    }

    public function bookings()
    {
        return $this->hasMany(BookingKonseling::class, 'guru_id', 'guru_id');
    }

    public function riwayatKonseling()
    {
        return $this->hasMany(RiwayatKonseling::class, 'guru_id', 'guru_id');
    }

    // Helper methods
    public function getTodaySchedule()
    {
        return $this->jadwalTersedia()
            ->where('tanggal', now()->toDateString())
            ->where('is_active', true)
            ->orderBy('waktu_mulai')
            ->get();
    }

    public function getTodayBookings()
    {
        return $this->bookings()
            ->where('tanggal_booking', now()->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('waktu_mulai')
            ->get();
    }

    public function getPendingBookings()
    {
        return $this->bookings()
            ->where('status', 'pending')
            ->where('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('waktu_mulai')
            ->get();
    }

    public function getUpcomingSchedules($days = 7)
    {
        return $this->jadwalTersedia()
            ->where('tanggal', '>=', now()->toDateString())
            ->where('tanggal', '<=', now()->addDays($days)->toDateString())
            ->where('is_active', true)
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->get();
    }
}

