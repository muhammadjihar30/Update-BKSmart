<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'siswa_id';
    public $incrementing = true;

    protected $fillable = [
        'user_id',
        'nis',
        'nama_lengkap',
        'kelas',
        'jurusan',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'nama_wali',
        'telepon_wali',
        'foto_profil',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(BookingKonseling::class, 'siswa_id', 'siswa_id');
    }

    public function riwayatKonseling()
    {
        return $this->hasMany(RiwayatKonseling::class, 'siswa_id', 'siswa_id');
    }

    // Helper methods
    public function getActiveBookings()
    {
        return $this->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('waktu_mulai')
            ->get();
    }

    public function getBookingHistory()
    {
        return $this->bookings()
            ->whereIn('status', ['completed', 'cancelled'])
            ->orderBy('tanggal_booking', 'desc')
            ->get();
    }

    public function getUpcomingBooking()
    {
        return $this->bookings()
            ->whereIn('status', ['confirmed'])
            ->where('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('waktu_mulai')
            ->first();
    }
}

