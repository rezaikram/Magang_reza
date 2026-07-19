<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_user' => User::where('role', '!=', 'admin')->count(),
            'total_perusahaan' => User::where('role', 'perusahaan')->count(),
            'total_pelamar' => User::where('role', 'pelamar')->count(),
            'total_lowongan' => Lowongan::count(),
            'lowongan_pending' => Lowongan::where('status', 'pending_review')->count(),
            'total_lamaran' => Lamaran::count(),
        ];

        $lowonganTerbaru = Lowongan::with('perusahaan')->latest()->take(5)->get();
        $userTerbaru = User::where('role', '!=', 'admin')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'lowonganTerbaru', 'userTerbaru'));
    }
}
