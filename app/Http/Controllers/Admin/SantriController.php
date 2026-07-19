<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $santris = User::where('role', 'pelamar')
            ->with('verifikasiPesantren')
            ->when($request->q, fn ($q) => $q->where('name', 'like', "%{$request->q}%"))
            ->latest()
            ->paginate(10);

        return view('admin.santri.index', compact('santris'));
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'pelamar', 404);

        $user->load(['verifikasiPesantren', 'lamarans.lowongan']);

        return view('admin.santri.show', ['santri' => $user]);
    }

    public function toggleSuspend(User $user)
    {
        abort_unless($user->role === 'pelamar', 404);

        $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active']);
        ActivityLog::catat($user->status === 'suspended' ? 'Suspend Santri' : 'Aktifkan Santri', "Nama: {$user->name}");

        return back()->with('success', 'Status akun diperbarui.');
    }
}
