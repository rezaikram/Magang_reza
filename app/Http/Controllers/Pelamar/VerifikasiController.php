<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\User;
use App\Models\VerifikasiPesantren;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function create()
    {
        $verifikasi = Auth::user()->verifikasiPesantren;

        return view('pelamar.verifikasi.create', compact('verifikasi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pesantren' => 'required|string|max:255',
            'alamat_pesantren' => 'required|string|min:10',
            'dokumen' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('dokumen')) {
            $path = $request->file('dokumen')->store('verifikasi-pesantren', 'public');
        }

        VerifikasiPesantren::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'nama_pesantren' => $data['nama_pesantren'],
                'alamat_pesantren' => $data['alamat_pesantren'],
                'dokumen_path' => $path ?? optional(Auth::user()->verifikasiPesantren)->dokumen_path,
                'status' => 'pending',
                'alasan_penolakan' => null,
            ]
        );

        // Notifikasi ke semua admin
        User::where('role', 'admin')->pluck('id')->each(function ($adminId) {
            Notifikasi::kirim($adminId, 'Verifikasi Pesantren Baru', Auth::user()->name . ' mengajukan verifikasi pesantren.', 'verifikasi', route('admin.verifikasi.index'));
        });

        return back()->with('success', 'Pengajuan verifikasi terkirim, menunggu review admin.');
    }
}
