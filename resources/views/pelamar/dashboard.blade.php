@extends('layouts.app')
@section('title', 'Dashboard Pelamar')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h2 class="font-semibold">Lowongan Terbaru</h2>
    <a href="{{ route('lowongan.browse') }}" class="text-sm text-emerald-700">Lihat semua →</a>
</div>

<div class="grid md:grid-cols-3 gap-4 mb-8">
    @forelse ($lowongans as $l)
        <a href="{{ route('lowongan.show', $l) }}" class="bg-white border rounded-xl p-5 hover:border-emerald-400 transition">
            <p class="font-semibold">{{ $l->judul }}</p>
            <p class="text-sm text-gray-500 mt-0.5">{{ $l->perusahaan->nama_perusahaan ?? $l->perusahaan->name }}</p>
            <p class="text-sm text-emerald-700 font-medium mt-3">Rp {{ number_format($l->upah, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $l->lokasi ?? 'Lokasi fleksibel' }}</p>
        </a>
    @empty
        <p class="text-gray-400 text-sm col-span-3">Belum ada lowongan tersedia saat ini.</p>
    @endforelse
</div>

<h2 class="font-semibold mb-4">Lamaran Terbaru Saya</h2>
<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Pekerjaan</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Tanggal Melamar</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($lamaranSaya as $lam)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $lam->lowongan->judul }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $lam->status === 'selected' ? 'bg-emerald-100 text-emerald-700' :
                               ($lam->status === 'not_selected' ? 'bg-gray-100 text-gray-500' :
                               ($lam->status === 'withdrawn' ? 'bg-gray-100 text-gray-400' : 'bg-amber-100 text-amber-700')) }}">
                            {{ str_replace('_', ' ', $lam->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $lam->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-5 py-8 text-center text-gray-400">Kamu belum melamar pekerjaan apapun.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
