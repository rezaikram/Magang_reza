@extends('layouts.app')
@section('title', 'Manajemen User')

@section('content')
<div class="flex gap-2 mb-4">
    <a href="{{ route('admin.user.index') }}" class="text-sm px-3 py-1.5 rounded-lg border {{ !request('role') ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white' }}">Semua</a>
    <a href="{{ route('admin.user.index', ['role' => 'perusahaan']) }}" class="text-sm px-3 py-1.5 rounded-lg border {{ request('role') === 'perusahaan' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white' }}">Perusahaan</a>
    <a href="{{ route('admin.user.index', ['role' => 'pelamar']) }}" class="text-sm px-3 py-1.5 rounded-lg border {{ request('role') === 'pelamar' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white' }}">Pelamar</a>
</div>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Email</th>
                <th class="px-5 py-3">Role</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($users as $u)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $u->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $u->email }}</td>
                    <td class="px-5 py-3">{{ ucfirst($u->role) }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($u->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <form method="POST" action="{{ route('admin.user.toggleSuspend', $u) }}">
                            @csrf @method('PATCH')
                            <button class="text-sm font-medium {{ $u->status === 'active' ? 'text-red-600' : 'text-emerald-700' }}">
                                {{ $u->status === 'active' ? 'Suspend' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada user.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection
