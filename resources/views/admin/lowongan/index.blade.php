@extends('layouts.app')
@section('title', 'Moderasi Lowongan')

@section('content')
<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Judul</th>
                <th class="px-5 py-3">Perusahaan</th>
                <th class="px-5 py-3">Upah</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($lowongans as $l)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $l->judul }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $l->perusahaan->nama_perusahaan ?? $l->perusahaan->name }}</td>
                    <td class="px-5 py-3">Rp {{ number_format($l->upah, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $l->status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                               ($l->status === 'pending_review' ? 'bg-amber-100 text-amber-700' :
                               ($l->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600')) }}">
                            {{ str_replace('_', ' ', $l->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if ($l->status === 'pending_review')
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.lowongan.approve', $l) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-emerald-700 font-medium">Setujui</button>
                                </form>
                                <span class="text-gray-300">|</span>
                                <button type="button" onclick="document.getElementById('reject-{{ $l->id }}').classList.toggle('hidden')" class="text-red-600 font-medium">Tolak</button>
                            </div>
                            <form id="reject-{{ $l->id }}" method="POST" action="{{ route('admin.lowongan.reject', $l) }}" class="hidden mt-2 flex gap-2">
                                @csrf @method('PATCH')
                                <input type="text" name="alasan_penolakan" placeholder="Alasan penolakan (min 10 karakter)" class="border rounded-lg px-2 py-1 text-xs flex-1" required minlength="10">
                                <button class="text-xs bg-red-600 text-white px-3 py-1 rounded-lg">Kirim</button>
                            </form>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada lowongan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $lowongans->links() }}</div>
@endsection
