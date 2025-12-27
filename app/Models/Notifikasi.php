<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';
    protected $primaryKey = 'notifikasi_id';
    
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'user_id',
        'booking_id',
        'tipe',
        'judul',
        'pesan',
        'channel',
        'status_kirim',
        'waktu_kirim',
        'is_read',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
        'is_read' => 'boolean',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function booking()
    {
        return $this->belongsTo(BookingKonseling::class, 'booking_id', 'booking_id');
    }

    // Helper methods
    public function markAsRead()
    {
        $this->is_read = true;
        $this->save();
    }

    public function markAsSent()
    {
        $this->status_kirim = 'sent';
        $this->waktu_kirim = now();
        $this->save();
    }

    public function markAsFailed()
    {
        $this->status_kirim = 'failed';
        $this->save();
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopePending($query)
    {
        return $query->where('status_kirim', 'pending');
    }

    public function getIconClass()
    {
        return match($this->tipe) {
            'reminder' => 'bi-alarm',
            'confirmation' => 'bi-check-circle',
            'cancellation' => 'bi-x-circle',
            'update' => 'bi-info-circle',
            'system' => 'bi-gear',
            default => 'bi-bell',
        };
    }

    public function getTypeColorClass()
    {
        return match($this->tipe) {
            'reminder' => 'primary',
            'confirmation' => 'success',
            'cancellation' => 'danger',
            'update' => 'warning',
            'system' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Get redirect URL based on notification type and booking_id
     */
    public function getRedirectUrl()
    {
        $user = $this->user;
        if (!$user) {
            return route('siswa.dashboard');
        }

        // If notification has booking_id, redirect to booking detail
        if ($this->booking_id) {
            if ($user->isSiswa()) {
                return route('siswa.my-bookings');
            } elseif ($user->isGuruBk()) {
                return route('guru.bookings.detail', $this->booking_id);
            }
        }

        // Default redirect based on user role and notification type
        return match($this->tipe) {
            'confirmation', 'reminder', 'update', 'cancellation' => $user->isSiswa() 
                ? route('siswa.my-bookings') 
                : route('guru.bookings'),
            default => $user->isSiswa() 
                ? route('siswa.dashboard') 
                : route('guru.dashboard'),
        };
    }
}

