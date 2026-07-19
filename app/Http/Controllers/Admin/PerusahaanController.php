<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    public function index(Request $request)
    {
        $perusahaans = User::where('role', 'perusahaan')
            ->withCount('lowongans')
            ->when($request->q, fn ($q) => $q->where('name', 'like', "%{$request->q}%")->orWhere('nama_perusahaan', 'like', "%{$request->q}%"))
            ->latest()
            ->paginate(10);

        return view('admin.perusahaan.index', compact('perusahaans'));
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'perusahaan', 404);

        $user->load('lowongans');

        return view('admin.perusahaan.show', ['perusahaan' => $user]);
    }

    public function toggleSuspend(User $user)
    {
        abort_unless($user->role === 'perusahaan', 404);

        $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active']);
        ActivityLog::catat($user->status === 'suspended' ? 'Suspend Perusahaan' : 'Aktifkan Perusahaan', "Nama: {$user->nama_perusahaan}");

        return back()->with('success', 'Status akun diperbarui.');
    }
}
