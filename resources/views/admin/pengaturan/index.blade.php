@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<form method="POST" action="{{ route('admin.pengaturan.update') }}" class="bg-white border rounded-xl p-6 max-w-xl space-y-4">
    @csrf
    @method('PUT')

    @foreach ($pengaturans as $p)
        <div>
            <label class="block text-sm font-medium mb-1">{{ $p->label }}</label>
            <input type="text" name="values[{{ $p->key }}]" value="{{ old('values.' . $p->key, $p->value) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
    @endforeach

    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">Simpan Pengaturan</button>
</form>
@endsection
