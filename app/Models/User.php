<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'nama_perusahaan',
        'alamat',
        'cv_path',
        'status',
        'otp_code',
        'otp_expires_at',
        'otp_attempts',
        'phone_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- Role helpers ---
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPerusahaan(): bool
    {
        return $this->role === 'perusahaan';
    }

    public function isPelamar(): bool
    {
        return $this->role === 'pelamar';
    }

    // --- Relasi ---
    public function lowongans()
    {
        return $this->hasMany(Lowongan::class);
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class);
    }

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function verifikasiPesantren()
    {
        return $this->hasOne(VerifikasiPesantren::class);
    }

    public function pesanTerkirim()
    {
        return $this->hasMany(Pesan::class, 'sender_id');
    }

    public function pesanDiterima()
    {
        return $this->hasMany(Pesan::class, 'receiver_id');
    }
}
