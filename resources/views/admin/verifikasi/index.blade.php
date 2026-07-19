@extends('layouts.app')
@section('title', 'Verifikasi Pesantren')

@section('content')
<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Nama Santri</th>
                <th class="px-5 py-3">Pesantren</th>
                <th class="px-5 py-3">Dokumen</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($verifikasis as $v)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $v->user->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $v->nama_pesantren }}</td>
                    <td class="px-5 py-3">
                        @if ($v->dokumen_path)
                            <a href="{{ asset('storage/' . $v->dokumen_path) }}" target="_blank" class="text-emerald-700">Lihat</a>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $v->status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                               ($v->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ ucfirst($v->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if ($v->status === 'pending')
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.verifikasi.approve', $v) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-emerald-700 font-medium">Setujui</button>
                                </form>
                                <span class="text-gray-300">|</span>
                                <button type="button" onclick="document.getElementById('reject-{{ $v->id }}').classList.toggle('hidden')" class="text-red-600 font-medium">Tolak</button>
                            </div>
                            <form id="reject-{{ $v->id }}" method="POST" action="{{ route('admin.verifikasi.reject', $v) }}" class="hidden mt-2 flex gap-2">
                                @csrf @method('PATCH')
                                <input type="text" name="alasan_penolakan" placeholder="Alasan (min 10 karakter)" class="border rounded-lg px-2 py-1 text-xs flex-1" required minlength="10">
                                <button class="text-xs bg-red-600 text-white px-3 py-1 rounded-lg">Kirim</button>
                            </form>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada pengajuan verifikasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $verifikasis->links() }}</div>
@endsection
