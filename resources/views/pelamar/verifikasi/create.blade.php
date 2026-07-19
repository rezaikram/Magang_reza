@extends('layouts.app')
@section('title', 'Verifikasi Pesantren')

@section('content')
<div class="max-w-xl">
    @if ($verifikasi)
        <div class="mb-4 rounded-lg px-4 py-3 text-sm border
            {{ $verifikasi->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' :
               ($verifikasi->status === 'rejected' ? 'bg-red-50 text-red-700 border-red-100' : 'bg-amber-50 text-amber-700 border-amber-100') }}">
            Status verifikasi kamu saat ini: <strong>{{ str_replace('_', ' ', ucfirst($verifikasi->status)) }}</strong>
            @if ($verifikasi->status === 'rejected' && $verifikasi->alasan_penolakan)
                <br>Alasan: {{ $verifikasi->alasan_penolakan }}
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('pelamar.verifikasi.store') }}" enctype="multipart/form-data" class="bg-white border rounded-xl p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Nama Pesantren</label>
            <input type="text" name="nama_pesantren" value="{{ old('nama_pesantren', optional($verifikasi)->nama_pesantren) }}" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat Pesantren</label>
            <textarea name="alamat_pesantren" rows="3" required minlength="10"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('alamat_pesantren', optional($verifikasi)->alamat_pesantren) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Dokumen Pendukung (KTP/Surat, opsional)</label>
            <input type="file" name="dokumen" accept=".jpg,.jpeg,.png,.pdf"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <p class="text-xs text-gray-400 mt-1">Max 2MB. Format: JPG, PNG, PDF.</p>
        </div>

        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
            {{ $verifikasi ? 'Ajukan Ulang' : 'Ajukan Verifikasi' }}
        </button>
    </form>
</div>
@endsection
