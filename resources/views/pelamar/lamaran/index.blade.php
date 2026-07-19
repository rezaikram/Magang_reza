@extends('layouts.app')
@section('title', 'Lamaran Saya')

@section('content')
<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Pekerjaan</th>
                <th class="px-5 py-3">Perusahaan</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($lamarans as $lam)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $lam->lowongan->judul }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $lam->lowongan->perusahaan->nama_perusahaan ?? $lam->lowongan->perusahaan->name }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $lam->status === 'selected' ? 'bg-emerald-100 text-emerald-700' :
                               ($lam->status === 'not_selected' ? 'bg-gray-100 text-gray-500' :
                               ($lam->status === 'withdrawn' ? 'bg-gray-100 text-gray-400' : 'bg-amber-100 text-amber-700')) }}">
                            {{ str_replace('_', ' ', $lam->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if ($lam->status === 'applied')
                            <form method="POST" action="{{ route('pelamar.lamaran.withdraw', $lam) }}" onsubmit="return confirm('Batalkan lamaran ini?')">
                                @csrf @method('PATCH')
                                <button class="text-red-600 font-medium">Batalkan</button>
                            </form>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Kamu belum melamar pekerjaan apapun.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $lamarans->links() }}</div>
@endsection
