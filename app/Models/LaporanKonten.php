<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKonten extends Model
{
    protected $fillable = ['reporter_id', 'lowongan_id', 'alasan', 'status'];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class);
    }
}
