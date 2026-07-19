@extends('layouts.app')
@section('title', 'Tim Admin')

@section('content')
<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500">{{ $admins->count() }} admin terdaftar</p>
    <a href="{{ route('admin.tim.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Tambah Admin</a>
</div>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Email</th>
                <th class="px-5 py-3">Bergabung</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($admins as $a)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $a->name }} @if($a->id === auth()->id()) <span class="text-xs text-gray-400">(kamu)</span> @endif</td>
                    <td class="px-5 py-3 text-gray-500">{{ $a->email }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $a->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        @if ($a->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.tim.destroy', $a) }}" onsubmit="return confirm('Hapus admin ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 font-medium">Hapus</button>
                            </form>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada admin.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
