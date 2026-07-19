@extends('layouts.app')
@section('title', 'Pesan - ' . $user->name)

@section('content')
<a href="{{ route('pesan.index') }}" class="text-sm text-emerald-700">&larr; Semua Pesan</a>

<div class="bg-white border rounded-xl mt-3 max-w-2xl flex flex-col h-[65vh]">
    <div class="px-5 py-3 border-b font-medium">{{ $user->name }}</div>

    <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
        @forelse ($pesans as $p)
            <div class="flex {{ $p->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs px-4 py-2 rounded-2xl text-sm {{ $p->sender_id === auth()->id() ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-800' }}">
                    {{ $p->isi }}
                    <p class="text-[10px] mt-1 opacity-70">{{ $p->created_at->format('H:i') }}</p>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-400 text-sm">Belum ada pesan. Mulai percakapan.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('pesan.store', $user) }}" class="border-t p-3 flex gap-2">
        @csrf
        <input type="text" name="isi" required maxlength="1000" placeholder="Tulis pesan..."
            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 rounded-lg">Kirim</button>
    </form>
</div>
@endsection
