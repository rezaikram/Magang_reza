@extends('layouts.app')
@section('title', 'Pesan')

@section('content')
<div class="bg-white border rounded-xl divide-y overflow-hidden max-w-2xl">
    @forelse ($percakapan as $p)
        <a href="{{ route('pesan.show', $p->user) }}" class="flex items-center gap-3 px-5 py-4 hover:bg-gray-50">
            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold shrink-0">
                {{ strtoupper(substr($p->user->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium">{{ $p->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ optional($p->terakhir)->created_at?->diffForHumans() }}</p>
                </div>
                <p class="text-sm text-gray-500 truncate">{{ optional($p->terakhir)->isi }}</p>
            </div>
            @if ($p->unread > 0)
                <span class="bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center shrink-0">{{ $p->unread }}</span>
            @endif
        </a>
    @empty
        <p class="px-5 py-8 text-center text-gray-400 text-sm">Belum ada percakapan. Mulai chat dari halaman detail lowongan.</p>
    @endforelse
</div>
@endsection
