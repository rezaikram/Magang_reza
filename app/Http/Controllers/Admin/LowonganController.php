<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Lowongan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $lowongans = Lowongan::with('perusahaan')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);

        return view('admin.lowongan.index', compact('lowongans'));
    }

    public function approve(Lowongan $lowongan)
    {
        $lowongan->update(['status' => 'approved', 'alasan_penolakan' => null]);

        Notifikasi::kirim($lowongan->user_id, 'Lowongan Disetujui', 'Lowongan "' . $lowongan->judul . '" telah disetujui dan tampil di marketplace.', 'lowongan', route('perusahaan.dashboard'));
        ActivityLog::catat('Approve Lowongan', "Judul: {$lowongan->judul}");

        return back()->with('success', 'Lowongan disetujui.');
    }

    public function reject(Request $request, Lowongan $lowongan)
    {
        $request->validate(['alasan_penolakan' => 'required|string|min:10']);

        $lowongan->update([
            'status' => 'rejected',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        Notifikasi::kirim($lowongan->user_id, 'Lowongan Ditolak', 'Alasan: ' . $request->alasan_penolakan, 'lowongan', route('perusahaan.dashboard'));
        ActivityLog::catat('Reject Lowongan', "Judul: {$lowongan->judul}, Alasan: {$request->alasan_penolakan}");

        return back()->with('success', 'Lowongan ditolak.');
    }
}
