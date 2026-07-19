<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'deskripsi',
        'upah',
        'durasi',
        'lokasi',
        'tanggal_pekerjaan',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pekerjaan' => 'date',
        ];
    }

    public function perusahaan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
