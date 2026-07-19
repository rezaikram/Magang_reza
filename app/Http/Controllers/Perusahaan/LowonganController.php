<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    public function create()
    {
        return view('perusahaan.lowongan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'required|string|min:20',
            'upah' => 'required|integer|min:1',
            'durasi' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'tanggal_pekerjaan' => 'nullable|date|after_or_equal:today',
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending_review';

        Lowongan::create($data);

        return redirect()->route('perusahaan.dashboard')->with('success', 'Lowongan berhasil dikirim, menunggu review admin.');
    }

    public function edit(Lowongan $lowongan)
    {
        $this->authorizeOwner($lowongan);

        return view('perusahaan.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $this->authorizeOwner($lowongan);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'required|string|min:20',
            'upah' => 'required|integer|min:1',
            'durasi' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'tanggal_pekerjaan' => 'nullable|date|after_or_equal:today',
        ]);

        // edit lowongan yang ditolak akan diajukan ulang
        if ($lowongan->status === 'rejected') {
            $data['status'] = 'pending_review';
            $data['alasan_penolakan'] = null;
        }

        $lowongan->update($data);

        return redirect()->route('perusahaan.dashboard')->with('success', 'Lowongan diperbarui.');
    }

    public function close(Lowongan $lowongan)
    {
        $this->authorizeOwner($lowongan);

        $lowongan->update(['status' => 'closed']);

        return back()->with('success', 'Lowongan ditutup.');
    }

    public function pelamar(Lowongan $lowongan)
    {
        $this->authorizeOwner($lowongan);

        $lowongan->load('lamarans.pelamar');

        return view('perusahaan.lowongan.pelamar', compact('lowongan'));
    }

    public function pilihKandidat(Lowongan $lowongan, \App\Models\Lamaran $lamaran)
    {
        $this->authorizeOwner($lowongan);

        $lamaran->update(['status' => 'selected']);
        Notifikasi::kirim($lamaran->user_id, 'Kamu Terpilih!', 'Selamat, kamu terpilih untuk pekerjaan "' . $lowongan->judul . '".', 'lamaran', route('pelamar.lamaran.index'));

        $lainnya = $lowongan->lamarans()->where('id', '!=', $lamaran->id)->get();
        $lowongan->lamarans()->where('id', '!=', $lamaran->id)->update(['status' => 'not_selected']);
        foreach ($lainnya as $lam) {
            Notifikasi::kirim($lam->user_id, 'Lamaran Tidak Terpilih', 'Lamaran kamu untuk "' . $lowongan->judul . '" tidak terpilih kali ini.', 'lamaran', route('pelamar.lamaran.index'));
        }

        $lowongan->update(['status' => 'closed']);

        return back()->with('success', 'Kandidat dipilih. Lowongan otomatis ditutup.');
    }

    private function authorizeOwner(Lowongan $lowongan): void
    {
        abort_unless($lowongan->user_id === Auth::id(), 403);
    }
}
