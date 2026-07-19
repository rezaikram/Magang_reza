<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = Auth::user()->notifikasis()->latest()->paginate(15);

        return view('shared.notifikasi.index', compact('notifikasis'));
    }

    public function read(Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->user_id === Auth::id(), 403);

        $notifikasi->update(['is_read' => true]);

        return $notifikasi->url ? redirect($notifikasi->url) : back();
    }

    public function readAll()
    {
        Auth::user()->notifikasis()->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
