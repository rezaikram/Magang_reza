@extends('layouts.app')
@section('title', 'Detail Perusahaan')

@section('content')
<a href="{{ route('admin.perusahaan.index') }}" class="text-sm text-emerald-700">&larr; Kembali</a>

<div class="bg-white border rounded-xl p-6 mt-3 max-w-2xl">
    <h2 class="text-xl font-bold">{{ $perusahaan->nama_perusahaan ?? $perusahaan->name }}</h2>
    <p class="text-gray-500 text-sm">{{ $perusahaan->name }} &middot; {{ $perusahaan->email }} &middot; {{ $perusahaan->phone }}</p>

    <div class="mt-4 pt-4 border-t">
        <p class="text-gray-400 text-sm mb-2">Lowongan yang Diposting ({{ $perusahaan->lowongans->count() }})</p>
        <div class="divide-y">
            @forelse ($perusahaan->lowongans as $l)
                <div class="py-2 flex items-center justify-between text-sm">
                    <span>{{ $l->judul }}</span>
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">{{ str_replace('_', ' ', $l->status) }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-400 py-2">Belum ada lowongan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
