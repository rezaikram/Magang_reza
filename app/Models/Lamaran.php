<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'lowongan_id',
        'user_id',
        'pesan',
        'status',
    ];

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function pelamar()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
