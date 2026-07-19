<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiPesantren extends Model
{
    protected $table = 'verifikasi_pesantrens';

    protected $fillable = [
        'user_id', 'nama_pesantren', 'alamat_pesantren',
        'dokumen_path', 'status', 'alasan_penolakan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
