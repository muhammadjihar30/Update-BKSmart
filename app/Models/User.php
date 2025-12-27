<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'phone_number',
        'is_active',
        'last_login',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id', 'user_id');
    }

    public function guruBk()
    {
        return $this->hasOne(GuruBk::class, 'user_id', 'user_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'user_id', 'user_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'user_id', 'user_id');
    }

    // Helper methods
    public function isSiswa()
    {
        return $this->role === 'siswa';
    }

    public function isGuruBk()
    {
        return $this->role === 'guru_bk';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function getProfile()
    {
        if ($this->isSiswa()) {
            return $this->siswa;
        } elseif ($this->isGuruBk()) {
            return $this->guruBk;
        }
        return null;
    }

    /**
     * Get the route key for the model.
     * This ensures route model binding works with user_id instead of id
     */
    public function getRouteKeyName()
    {
        return 'user_id';
    }
}

