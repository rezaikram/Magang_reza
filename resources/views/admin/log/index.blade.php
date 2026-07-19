@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-5 py-3">Admin</th>
                <th class="px-5 py-3">Aksi</th>
                <th class="px-5 py-3">Keterangan</th>
                <th class="px-5 py-3">Waktu</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($logs as $log)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $log->admin->name ?? '—' }}</td>
                    <td class="px-5 py-3">{{ $log->aksi }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $log->keterangan }}</td>
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $log->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada aktivitas tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection
