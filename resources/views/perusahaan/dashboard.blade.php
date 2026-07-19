@extends('layouts.app')
@section('title', 'Dashboard Perusahaan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 flex-1">
        @foreach ([
            ['label' => 'Total Lowongan', 'value' => $stats['total_lowongan']],
            ['label' => 'Disetujui', 'value' => $stats['lowongan_approved']],
            ['label' => 'Menunggu Review', 'value' => $stats['lowongan_pending']],
            ['label' => 'Total Lamaran Masuk', 'value' => $stats['total_lamaran_masuk']],
        ] as $card)
            <div class="bg-white border rounded-xl p-5">
                <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                <p class="text-2xl font-bold mt-1">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>
</div>

<div class="flex items-center justify-between mb-4">
    <h2 class="font-semibold">Lowongan Saya</h2>
    <a href="{{ route('perusahaan.lowongan.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Buat Lowongan</a>
</div>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Judul</th>
                <th class="px-5 py-3">Upah</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Pelamar</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($lowongans as $l)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $l->judul }}</td>
                    <td class="px-5 py-3">Rp {{ number_format($l->upah, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $l->status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                               ($l->status === 'pending_review' ? 'bg-amber-100 text-amber-700' :
                               ($l->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600')) }}">
                            {{ str_replace('_', ' ', $l->status) }}
                        </span>
                        @if ($l->status === 'rejected' && $l->alasan_penolakan)
                            <p class="text-xs text-red-500 mt-1">{{ $l->alasan_penolakan }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-3">{{ $l->lamarans_count }}</td>
                    <td class="px-5 py-3 space-x-2">
                        <a href="{{ route('perusahaan.lowongan.pelamar', $l) }}" class="text-emerald-700 font-medium">Pelamar</a>
                        @if (in_array($l->status, ['pending_review', 'rejected']))
                            <a href="{{ route('perusahaan.lowongan.edit', $l) }}" class="text-gray-600 font-medium">Edit</a>
                        @endif
                        @if ($l->status === 'approved')
                            <form method="POST" action="{{ route('perusahaan.lowongan.close', $l) }}" class="inline" onsubmit="return confirm('Tutup lowongan ini?')">
                                @csrf @method('PATCH')
                                <button class="text-red-600 font-medium">Tutup</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada lowongan. Yuk buat lowongan pertamamu.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
