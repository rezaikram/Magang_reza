@extends('layouts.app')
@section('title', $lowongan->judul)

@section('content')
<a href="{{ route('lowongan.browse') }}" class="text-sm text-emerald-700">&larr; Kembali</a>

<div class="bg-white border rounded-xl p-6 mt-3 max-w-2xl">
    <h2 class="text-xl font-bold">{{ $lowongan->judul }}</h2>
    <p class="text-gray-500 mt-1">{{ $lowongan->perusahaan->nama_perusahaan ?? $lowongan->perusahaan->name }} &middot; {{ $lowongan->lokasi ?? 'Lokasi fleksibel' }}</p>

    <div class="flex gap-6 mt-4 text-sm">
        <div>
            <p class="text-gray-400">Upah</p>
            <p class="font-semibold text-emerald-700">Rp {{ number_format($lowongan->upah, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-400">Durasi</p>
            <p class="font-semibold">{{ $lowongan->durasi ?? '—' }}</p>
        </div>
        <div>
            <p class="text-gray-400">Tanggal</p>
            <p class="font-semibold">{{ optional($lowongan->tanggal_pekerjaan)->format('d M Y') ?? '—' }}</p>
        </div>
    </div>

    <div class="mt-5">
        <p class="text-gray-400 text-sm mb-1">Deskripsi</p>
        <p class="text-sm leading-relaxed">{{ $lowongan->deskripsi }}</p>
    </div>

    @auth
        @if (auth()->user()->isPelamar())
            <div class="mt-6 pt-6 border-t">
                @if ($sudahMelamar)
                    <p class="text-sm text-emerald-700 font-medium">✓ Kamu sudah melamar pekerjaan ini.</p>
                @else
                    <form method="POST" action="{{ route('pelamar.lowongan.apply', $lowongan) }}" class="space-y-3">
                        @csrf
                        <textarea name="pesan" rows="3" maxlength="500" placeholder="Pesan lamaran (opsional)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">Lamar Pekerjaan Ini</button>
                    </form>
                @endif

                <div class="flex items-center gap-4 mt-4">
                    <a href="{{ route('pesan.show', $lowongan->perusahaan) }}" class="text-sm text-emerald-700 font-medium">💬 Hubungi Perusahaan</a>
                    <button type="button" onclick="document.getElementById('laporkan-box').classList.toggle('hidden')" class="text-sm text-red-500 font-medium">⚑ Laporkan</button>
                </div>

                <form id="laporkan-box" method="POST" action="{{ route('pelamar.konten.report', $lowongan) }}" class="hidden mt-3 flex gap-2">
                    @csrf
                    <input type="text" name="alasan" placeholder="Alasan laporan (min 10 karakter)" required minlength="10"
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-red-400">
                    <button class="text-xs bg-red-600 text-white px-3 py-2 rounded-lg">Kirim Laporan</button>
                </form>
            </div>
        @endif
    @endauth
</div>
@endsection
