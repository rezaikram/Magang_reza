<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->dari ?? now()->subDays(30)->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();

        $stats = [
            'total_user_baru' => User::where('role', '!=', 'admin')->whereBetween('created_at', [$dari, $sampai . ' 23:59:59'])->count(),
            'total_lowongan_baru' => Lowongan::whereBetween('created_at', [$dari, $sampai . ' 23:59:59'])->count(),
            'total_lowongan_approved' => Lowongan::where('status', 'approved')->whereBetween('updated_at', [$dari, $sampai . ' 23:59:59'])->count(),
            'total_lamaran' => Lamaran::whereBetween('created_at', [$dari, $sampai . ' 23:59:59'])->count(),
            'total_lamaran_selected' => Lamaran::where('status', 'selected')->whereBetween('updated_at', [$dari, $sampai . ' 23:59:59'])->count(),
        ];

        return view('admin.laporan.index', compact('stats', 'dari', 'sampai'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $dari = $request->dari ?? now()->subDays(30)->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();

        $lowongans = Lowongan::with('perusahaan')->whereBetween('created_at', [$dari, $sampai . ' 23:59:59'])->get();

        $filename = "laporan-lowongan-{$dari}-sd-{$sampai}.csv";

        return response()->streamDownload(function () use ($lowongans) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Judul', 'Perusahaan', 'Upah', 'Status', 'Tanggal Dibuat']);
            foreach ($lowongans as $l) {
                fputcsv($out, [
                    $l->id,
                    $l->judul,
                    $l->perusahaan->nama_perusahaan ?? $l->perusahaan->name,
                    $l->upah,
                    $l->status,
                    $l->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, $filename);
    }
}
