@extends('layouts.app')
@section('title', 'Buat Lowongan')

@section('content')
<form method="POST" action="{{ route('perusahaan.lowongan.store') }}" class="bg-white border rounded-xl p-6 max-w-2xl space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-1">Judul Pekerjaan</label>
        <input type="text" name="judul" value="{{ old('judul') }}" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="mis. Guru Ngaji, Kurir, Admin"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Upah (Rp)</label>
            <input type="number" name="upah" value="{{ old('upah') }}" min="1" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Deskripsi Pekerjaan</label>
        <textarea name="deskripsi" rows="4" required minlength="20"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('deskripsi') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">Minimal 20 karakter.</p>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Durasi</label>
            <input type="text" name="durasi" value="{{ old('durasi') }}" placeholder="mis. 1 hari / 1 minggu"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Tanggal Pekerjaan</label>
            <input type="date" name="tanggal_pekerjaan" value="{{ old('tanggal_pekerjaan') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi') }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">Kirim untuk Review</button>
        <a href="{{ route('perusahaan.dashboard') }}" class="text-sm text-gray-500">Batal</a>
    </div>
</form>
@endsection
