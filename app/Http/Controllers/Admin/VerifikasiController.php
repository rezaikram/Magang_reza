<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notifikasi;
use App\Models\VerifikasiPesantren;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $verifikasis = VerifikasiPesantren::with('user')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);

        return view('admin.verifikasi.index', compact('verifikasis'));
    }

    public function approve(VerifikasiPesantren $verifikasi)
    {
        $verifikasi->update(['status' => 'approved', 'alasan_penolakan' => null]);

        Notifikasi::kirim($verifikasi->user_id, 'Verifikasi Disetujui', 'Verifikasi pesantren kamu telah disetujui admin.', 'verifikasi');
        ActivityLog::catat('Approve Verifikasi Pesantren', "User: {$verifikasi->user->name}");

        return back()->with('success', 'Verifikasi disetujui.');
    }

    public function reject(Request $request, VerifikasiPesantren $verifikasi)
    {
        $request->validate(['alasan_penolakan' => 'required|string|min:10']);

        $verifikasi->update(['status' => 'rejected', 'alasan_penolakan' => $request->alasan_penolakan]);

        Notifikasi::kirim($verifikasi->user_id, 'Verifikasi Ditolak', 'Alasan: ' . $request->alasan_penolakan, 'verifikasi');
        ActivityLog::catat('Reject Verifikasi Pesantren', "User: {$verifikasi->user->name}, Alasan: {$request->alasan_penolakan}");

        return back()->with('success', 'Verifikasi ditolak.');
    }
}
