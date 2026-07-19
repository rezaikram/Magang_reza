@extends('layouts.app')
@section('title', 'Tambah Admin')

@section('content')
<form method="POST" action="{{ route('admin.tim.store') }}" class="bg-white border rounded-xl p-6 max-w-md space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">No. HP</label>
        <input type="text" name="phone" value="{{ old('phone') }}" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Kata Sandi</label>
        <input type="password" name="password" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">Tambah Admin</button>
        <a href="{{ route('admin.tim.index') }}" class="text-sm text-gray-500">Batal</a>
    </div>
</form>
@endsection
