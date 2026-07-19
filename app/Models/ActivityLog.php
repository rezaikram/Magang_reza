<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = ['admin_id', 'aksi', 'keterangan'];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public static function catat(string $aksi, ?string $keterangan = null): void
    {
        self::create([
            'admin_id' => Auth::id(),
            'aksi' => $aksi,
            'keterangan' => $keterangan,
        ]);
    }
}
