@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<form method="GET" class="flex items-end gap-3 mb-6">
    <div>
        <label class="block text-xs text-gray-500 mb-1">Dari</label>
        <input type="date" name="dari" value="{{ $dari }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">Sampai</label>
        <input type="date" name="sampai" value="{{ $sampai }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg">Filter</button>
    <a href="{{ route('admin.laporan.export', ['dari' => $dari, 'sampai' => $sampai]) }}" class="text-sm border px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50">Export CSV</a>
</form>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4">
    @foreach ([
        ['label' => 'User Baru', 'value' => $stats['total_user_baru']],
        ['label' => 'Lowongan Baru', 'value' => $stats['total_lowongan_baru']],
        ['label' => 'Lowongan Disetujui', 'value' => $stats['total_lowongan_approved']],
        ['label' => 'Total Lamaran', 'value' => $stats['total_lamaran']],
        ['label' => 'Kandidat Terpilih', 'value' => $stats['total_lamaran_selected']],
    ] as $card)
        <div class="bg-white border rounded-xl p-5">
            <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
            <p class="text-2xl font-bold mt-1">{{ $card['value'] }}</p>
        </div>
    @endforeach
</div>

<p class="text-xs text-gray-400 mt-6">Menampilkan data periode {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} — {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}.</p>
@endsection
