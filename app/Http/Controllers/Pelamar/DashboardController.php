<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::approved()->with('perusahaan')->latest()->take(6)->get();

        $lamaranSaya = Auth::user()->lamarans()->with('lowongan')->latest()->take(5)->get();

        return view('pelamar.dashboard', compact('lowongans', 'lamaranSaya'));
    }
}
