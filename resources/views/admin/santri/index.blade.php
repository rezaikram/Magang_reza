@extends('layouts.app')
@section('title', 'Manajemen Santri')

@section('content')
<form method="GET" class="flex gap-3 mb-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama santri..."
        class="border border-gray-300 rounded-lg px-3 py-2 text-sm flex-1 max-w-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-5 rounded-lg">Cari</button>
</form>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Email</th>
                <th class="px-5 py-3">Verifikasi</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($santris as $s)
                <tr>
                    <td class="px-5 py-3 font-medium"><a href="{{ route('admin.santri.show', $s) }}" class="hover:text-emerald-700">{{ $s->name }}</a></td>
                    <td class="px-5 py-3 text-gray-500">{{ $s->email }}</td>
                    <td class="px-5 py-3">
                        @php $vs = optional($s->verifikasiPesantren)->status; @endphp
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ $vs === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                               ($vs === 'rejected' ? 'bg-red-100 text-red-700' :
                               ($vs === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500')) }}">
                            {{ $vs ? ucfirst($vs) : 'Belum ajukan' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full {{ $s->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($s->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <form method="POST" action="{{ route('admin.santri.toggleSuspend', $s) }}">
                            @csrf @method('PATCH')
                            <button class="text-sm font-medium {{ $s->status === 'active' ? 'text-red-600' : 'text-emerald-700' }}">
                                {{ $s->status === 'active' ? 'Suspend' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada santri terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $santris->links() }}</div>
@endsection
