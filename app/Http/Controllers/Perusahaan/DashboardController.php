<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $lowongans = $user->lowongans()->withCount('lamarans')->latest()->get();

        $stats = [
            'total_lowongan' => $lowongans->count(),
            'lowongan_approved' => $lowongans->where('status', 'approved')->count(),
            'lowongan_pending' => $lowongans->where('status', 'pending_review')->count(),
            'total_lamaran_masuk' => $lowongans->sum('lamarans_count'),
        ];

        return view('perusahaan.dashboard', compact('lowongans', 'stats'));
    }
}
