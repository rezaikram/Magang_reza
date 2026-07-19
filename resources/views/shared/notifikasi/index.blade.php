@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500">{{ $notifikasis->total() }} notifikasi</p>
    <form method="POST" action="{{ route('notifikasi.readAll') }}">
        @csrf
        <button class="text-sm text-emerald-700 font-medium">Tandai semua sudah dibaca</button>
    </form>
</div>

<div class="bg-white border rounded-xl divide-y overflow-hidden">
    @forelse ($notifikasis as $n)
        <a href="{{ route('notifikasi.read', $n) }}" class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 {{ !$n->is_read ? 'bg-emerald-50/40' : '' }}">
            <div class="w-2 h-2 rounded-full mt-2 {{ !$n->is_read ? 'bg-emerald-500' : 'bg-transparent' }}"></div>
            <div class="flex-1">
                <p class="text-sm font-medium">{{ $n->judul }}</p>
                <p class="text-sm text-gray-500">{{ $n->pesan }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
            </div>
        </a>
    @empty
        <p class="px-5 py-8 text-center text-gray-400 text-sm">Belum ada notifikasi.</p>
    @endforelse
</div>

<div class="mt-4">{{ $notifikasis->links() }}</div>
@endsection
