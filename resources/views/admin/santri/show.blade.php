@extends('layouts.app')
@section('title', 'Detail Santri')

@section('content')
<a href="{{ route('admin.santri.index') }}" class="text-sm text-emerald-700">&larr; Kembali</a>

<div class="bg-white border rounded-xl p-6 mt-3 max-w-2xl">
    <h2 class="text-xl font-bold">{{ $santri->name }}</h2>
    <p class="text-gray-500 text-sm">{{ $santri->email }} &middot; {{ $santri->phone }}</p>

    @if ($santri->verifikasiPesantren)
        <div class="mt-4 pt-4 border-t text-sm">
            <p class="text-gray-400 mb-1">Verifikasi Pesantren</p>
            <p><strong>{{ $santri->verifikasiPesantren->nama_pesantren }}</strong> — {{ $santri->verifikasiPesantren->alamat_pesantren }}</p>
            <span class="inline-block mt-1 text-xs px-2 py-1 rounded-full
                {{ $santri->verifikasiPesantren->status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                   ($santri->verifikasiPesantren->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                {{ ucfirst($santri->verifikasiPesantren->status) }}
            </span>
        </div>
    @endif

    <div class="mt-4 pt-4 border-t">
        <p class="text-gray-400 text-sm mb-2">Riwayat Lamaran ({{ $santri->lamarans->count() }})</p>
        <div class="divide-y">
            @forelse ($santri->lamarans as $lam)
                <div class="py-2 flex items-center justify-between text-sm">
                    <span>{{ $lam->lowongan->judul }}</span>
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">{{ str_replace('_', ' ', $lam->status) }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-400 py-2">Belum pernah melamar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
