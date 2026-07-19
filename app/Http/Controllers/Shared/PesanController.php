<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesanController extends Controller
{
    // Daftar percakapan (dikelompokkan per lawan bicara)
    public function index()
    {
        $userId = Auth::id();

        $lawanBicaraIds = Pesan::where('sender_id', $userId)->pluck('receiver_id')
            ->merge(Pesan::where('receiver_id', $userId)->pluck('sender_id'))
            ->unique();

        $percakapan = User::whereIn('id', $lawanBicaraIds)->get()->map(function ($lawan) use ($userId) {
            $pesanTerakhir = Pesan::where(function ($q) use ($userId, $lawan) {
                    $q->where('sender_id', $userId)->where('receiver_id', $lawan->id);
                })->orWhere(function ($q) use ($userId, $lawan) {
                    $q->where('sender_id', $lawan->id)->where('receiver_id', $userId);
                })->latest()->first();

            $unread = Pesan::where('sender_id', $lawan->id)->where('receiver_id', $userId)->where('is_read', false)->count();

            return (object) ['user' => $lawan, 'terakhir' => $pesanTerakhir, 'unread' => $unread];
        })->sortByDesc(fn ($p) => $p->terakhir?->created_at)->values();

        return view('shared.pesan.index', compact('percakapan'));
    }

    public function show(User $user)
    {
        $userId = Auth::id();

        Pesan::where('sender_id', $user->id)->where('receiver_id', $userId)->update(['is_read' => true]);

        $pesans = Pesan::where(function ($q) use ($userId, $user) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })->orWhere(function ($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })->oldest()->get();

        return view('shared.pesan.show', compact('user', 'pesans'));
    }

    public function store(Request $request, User $user)
    {
        $request->validate(['isi' => 'required|string|max:1000']);

        Pesan::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'lowongan_id' => $request->lowongan_id,
            'isi' => $request->isi,
        ]);

        Notifikasi::kirim($user->id, 'Pesan Baru', Auth::user()->name . ' mengirim pesan kepada kamu.', 'pesan', route('pesan.show', $user));

        return back();
    }
}
