@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    @foreach ([
        ['label' => 'Total User', 'value' => $stats['total_user']],
        ['label' => 'Perusahaan', 'value' => $stats['total_perusahaan']],
        ['label' => 'Pelamar', 'value' => $stats['total_pelamar']],
        ['label' => 'Total Lowongan', 'value' => $stats['total_lowongan']],
        ['label' => 'Lowongan Pending', 'value' => $stats['lowongan_pending']],
        ['label' => 'Total Lamaran', 'value' => $stats['total_lamaran']],
    ] as $card)
        <div class="bg-white border rounded-xl p-5">
            <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
            <p class="text-2xl font-bold mt-1">{{ $card['value'] }}</p>
        </div>
    @endforeach
</div>

<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white border rounded-xl">
        <div class="px-5 py-4 border-b flex items-center justify-between">
            <h2 class="font-semibold">Lowongan Terbaru</h2>
            <a href="{{ route('admin.lowongan.index') }}" class="text-sm text-emerald-700">Lihat semua →</a>
        </div>
        <div class="divide-y">
            @forelse ($lowonganTerbaru as $l)
                <div class="px-5 py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-medium">{{ $l->judul }}</p>
                        <p class="text-gray-500">{{ $l->perusahaan->nama_perusahaan ?? $l->perusahaan->name }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $l->status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                           ($l->status === 'pending_review' ? 'bg-amber-100 text-amber-700' :
                           ($l->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600')) }}">
                        {{ str_replace('_', ' ', $l->status) }}
                    </span>
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-gray-400">Belum ada lowongan.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white border rounded-xl">
        <div class="px-5 py-4 border-b flex items-center justify-between">
            <h2 class="font-semibold">User Terbaru</h2>
            <a href="{{ route('admin.user.index') }}" class="text-sm text-emerald-700">Lihat semua →</a>
        </div>
        <div class="divide-y">
            @forelse ($userTerbaru as $u)
                <div class="px-5 py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-medium">{{ $u->name }}</p>
                        <p class="text-gray-500">{{ $u->email }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">{{ ucfirst($u->role) }}</span>
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-gray-400">Belum ada user.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
