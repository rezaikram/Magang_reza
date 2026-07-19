@extends('layouts.app')
@section('title', 'Manajemen Perusahaan')

@section('content')
<form method="GET" class="flex gap-3 mb-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama perusahaan..."
        class="border border-gray-300 rounded-lg px-3 py-2 text-sm flex-1 max-w-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-5 rounded-lg">Cari</button>
</form>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Perusahaan</th>
                <th class="px-5 py-3">Email</th>
                <th class="px-5 py-3">Total Lowongan</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($perusahaans as $p)
                <tr>
                    <td class="px-5 py-3 font-medium"><a href="{{ route('admin.perusahaan.show', $p) }}" class="hover:text-emerald-700">{{ $p->nama_perusahaan ?? $p->name }}</a></td>
                    <td class="px-5 py-3 text-gray-500">{{ $p->email }}</td>
                    <td class="px-5 py-3">{{ $p->lowongans_count }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full {{ $p->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <form method="POST" action="{{ route('admin.perusahaan.toggleSuspend', $p) }}">
                            @csrf @method('PATCH')
                            <button class="text-sm font-medium {{ $p->status === 'active' ? 'text-red-600' : 'text-emerald-700' }}">
                                {{ $p->status === 'active' ? 'Suspend' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada perusahaan terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $perusahaans->links() }}</div>
@endsection
