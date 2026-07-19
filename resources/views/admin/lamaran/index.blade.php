@extends('layouts.app')
@section('title', 'Lamaran')

@section('content')
<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Pelamar</th>
                <th class="px-5 py-3">Lowongan</th>
                <th class="px-5 py-3">Perusahaan</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($lamarans as $l)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $l->pelamar->name }}</td>
                    <td class="px-5 py-3">{{ $l->lowongan->judul }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $l->lowongan->perusahaan->nama_perusahaan ?? $l->lowongan->perusahaan->name }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $l->status === 'selected' ? 'bg-emerald-100 text-emerald-700' :
                               ($l->status === 'not_selected' ? 'bg-gray-100 text-gray-500' :
                               ($l->status === 'withdrawn' ? 'bg-gray-100 text-gray-400' : 'bg-amber-100 text-amber-700')) }}">
                            {{ str_replace('_', ' ', $l->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $l->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada lamaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $lamarans->links() }}</div>
@endsection
