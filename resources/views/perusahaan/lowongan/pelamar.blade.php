@extends('layouts.app')
@section('title', 'Pelamar - ' . $lowongan->judul)

@section('content')
<a href="{{ route('perusahaan.dashboard') }}" class="text-sm text-emerald-700">&larr; Kembali ke Dashboard</a>

<h2 class="text-xl font-bold mt-3 mb-1">{{ $lowongan->judul }}</h2>
<p class="text-gray-500 text-sm mb-6">{{ $lowongan->lamarans->count() }} pelamar</p>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Pesan Lamaran</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($lowongan->lamarans as $lam)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $lam->pelamar->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $lam->pesan ?: '—' }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $lam->status === 'selected' ? 'bg-emerald-100 text-emerald-700' :
                               ($lam->status === 'not_selected' ? 'bg-gray-100 text-gray-500' :
                               ($lam->status === 'withdrawn' ? 'bg-gray-100 text-gray-400' : 'bg-amber-100 text-amber-700')) }}">
                            {{ str_replace('_', ' ', $lam->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if ($lam->status === 'applied' && $lowongan->status === 'approved')
                            <form method="POST" action="{{ route('perusahaan.lowongan.pilihKandidat', [$lowongan, $lam]) }}" onsubmit="return confirm('Pilih kandidat ini? Lowongan akan otomatis ditutup.')">
                                @csrf @method('PATCH')
                                <button class="text-emerald-700 font-medium">Pilih Kandidat</button>
                            </form>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada pelamar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
