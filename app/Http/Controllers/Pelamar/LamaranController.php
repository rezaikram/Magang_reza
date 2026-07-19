<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LamaranController extends Controller
{
    public function browse(Request $request)
    {
        $lowongans = Lowongan::approved()
            ->with('perusahaan')
            ->when($request->kategori, fn ($q) => $q->where('kategori', $request->kategori))
            ->when($request->q, fn ($q) => $q->where('judul', 'like', "%{$request->q}%"))
            ->latest()
            ->paginate(9);

        return view('lowongan.browse', compact('lowongans'));
    }

    public function show(Lowongan $lowongan)
    {
        abort_unless($lowongan->status === 'approved', 404);

        $sudahMelamar = Lamaran::where('lowongan_id', $lowongan->id)
            ->where('user_id', Auth::id())
            ->exists();

        return view('lowongan.show', compact('lowongan', 'sudahMelamar'));
    }

    public function apply(Request $request, Lowongan $lowongan)
    {
        abort_unless($lowongan->status === 'approved', 404);
        abort_if($lowongan->user_id === Auth::id(), 403, 'Tidak bisa melamar lowongan sendiri.');

        $request->validate(['pesan' => 'nullable|string|max:500']);

        Lamaran::firstOrCreate(
            ['lowongan_id' => $lowongan->id, 'user_id' => Auth::id()],
            ['pesan' => $request->pesan, 'status' => 'applied']
        );

        Notifikasi::kirim($lowongan->user_id, 'Lamaran Baru', Auth::user()->name . ' melamar untuk "' . $lowongan->judul . '".', 'lamaran', route('perusahaan.lowongan.pelamar', $lowongan));

        return back()->with('success', 'Lamaran berhasil dikirim.');
    }

    public function myApplications()
    {
        $lamarans = Auth::user()->lamarans()->with('lowongan.perusahaan')->latest()->paginate(10);

        return view('pelamar.lamaran.index', compact('lamarans'));
    }

    public function withdraw(Lamaran $lamaran)
    {
        abort_unless($lamaran->user_id === Auth::id(), 403);
        abort_unless($lamaran->status === 'applied', 403, 'Lamaran ini sudah tidak bisa dibatalkan.');

        $lamaran->update(['status' => 'withdrawn']);

        return back()->with('success', 'Lamaran dibatalkan.');
    }
}
