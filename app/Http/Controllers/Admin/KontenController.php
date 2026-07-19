<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LaporanKonten;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class KontenController extends Controller
{
    public function index(Request $request)
    {
        $laporans = LaporanKonten::with(['reporter', 'lowongan.perusahaan'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);

        return view('admin.konten.index', compact('laporans'));
    }

    public function tindak(LaporanKonten $laporan)
    {
        $laporan->update(['status' => 'ditindak']);
        $laporan->lowongan->update(['status' => 'closed']);

        Notifikasi::kirim($laporan->lowongan->user_id, 'Lowongan Ditutup', 'Lowongan "' . $laporan->lowongan->judul . '" ditutup karena melanggar kebijakan.', 'sistem');
        ActivityLog::catat('Tindak Laporan Konten', "Lowongan: {$laporan->lowongan->judul}");

        return back()->with('success', 'Konten telah ditindak & lowongan ditutup.');
    }

    public function tolak(LaporanKonten $laporan)
    {
        $laporan->update(['status' => 'ditolak']);
        ActivityLog::catat('Tolak Laporan Konten', "Lowongan: {$laporan->lowongan->judul}");

        return back()->with('success', 'Laporan ditolak (tidak melanggar).');
    }
}
