@extends('layouts.app')
@section('title', 'Manajemen Konten')

@section('content')
<p class="text-sm text-gray-500 mb-4">Daftar laporan dari pengguna terhadap lowongan yang dianggap melanggar kebijakan.</p>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Lowongan</th>
                <th class="px-5 py-3">Dilaporkan Oleh</th>
                <th class="px-5 py-3">Alasan</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($laporans as $l)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $l->lowongan->judul }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $l->reporter->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $l->alasan }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $l->status === 'ditindak' ? 'bg-red-100 text-red-700' :
                               ($l->status === 'ditolak' ? 'bg-gray-100 text-gray-500' : 'bg-amber-100 text-amber-700') }}">
                            {{ ucfirst($l->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if ($l->status === 'pending')
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.konten.tindak', $l) }}" onsubmit="return confirm('Tutup lowongan ini karena melanggar?')">
                                    @csrf @method('PATCH')
                                    <button class="text-red-600 font-medium">Tindak & Tutup</button>
                                </form>
                                <span class="text-gray-300">|</span>
                                <form method="POST" action="{{ route('admin.konten.tolak', $l) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-gray-600 font-medium">Tolak Laporan</button>
                                </form>
                            </div>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada laporan konten.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $laporans->links() }}</div>
@endsection
