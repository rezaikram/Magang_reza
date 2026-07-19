<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\LaporanKonten;
use App\Models\Lowongan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanKontenController extends Controller
{
    public function store(Request $request, Lowongan $lowongan)
    {
        $request->validate(['alasan' => 'required|string|min:10']);

        LaporanKonten::create([
            'reporter_id' => Auth::id(),
            'lowongan_id' => $lowongan->id,
            'alasan' => $request->alasan,
        ]);

        User::where('role', 'admin')->pluck('id')->each(function ($adminId) use ($lowongan) {
            Notifikasi::kirim($adminId, 'Laporan Konten Baru', 'Lowongan "' . $lowongan->judul . '" dilaporkan oleh pengguna.', 'sistem', route('admin.konten.index'));
        });

        return back()->with('success', 'Laporan terkirim, tim kami akan meninjau.');
    }
}
