@extends('layouts.app')
@section('title', 'Cari Lowongan')

@section('content')
<form method="GET" class="flex gap-3 mb-6">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul pekerjaan..."
        class="border border-gray-300 rounded-lg px-3 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <input type="text" name="kategori" value="{{ request('kategori') }}" placeholder="Kategori"
        class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-48 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-5 rounded-lg">Cari</button>
</form>

<div class="grid md:grid-cols-3 gap-4">
    @forelse ($lowongans as $l)
        <a href="{{ route('lowongan.show', $l) }}" class="bg-white border rounded-xl p-5 hover:border-emerald-400 transition">
            <p class="font-semibold">{{ $l->judul }}</p>
            <p class="text-sm text-gray-500 mt-0.5">{{ $l->perusahaan->nama_perusahaan ?? $l->perusahaan->name }}</p>
            <p class="text-sm text-emerald-700 font-medium mt-3">Rp {{ number_format($l->upah, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $l->lokasi ?? 'Lokasi fleksibel' }}</p>
        </a>
    @empty
        <p class="text-gray-400 text-sm col-span-3">Tidak ada lowongan ditemukan.</p>
    @endforelse
</div>

<div class="mt-6">{{ $lowongans->links() }}</div>
@endsection
