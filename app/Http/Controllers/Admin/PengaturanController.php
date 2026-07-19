<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    // Daftar setting default yang dikelola. Kalau belum ada di DB, dibuat otomatis dgn nilai default.
    private array $defaults = [
        'nama_platform' => ['label' => 'Nama Platform', 'value' => 'Santri Jobseeker'],
        'email_kontak' => ['label' => 'Email Kontak Support', 'value' => 'support@santrijobseeker.id'],
        'fee_platform_persen' => ['label' => 'Fee Platform (%)', 'value' => '5'],
        'radius_lokasi_km' => ['label' => 'Radius Pencarian Default (km)', 'value' => '10'],
    ];

    public function index()
    {
        foreach ($this->defaults as $key => $data) {
            Pengaturan::firstOrCreate(['key' => $key], ['label' => $data['label'], 'value' => $data['value']]);
        }

        $pengaturans = Pengaturan::orderBy('label')->get();

        return view('admin.pengaturan.index', compact('pengaturans'));
    }

    public function update(Request $request)
    {
        $request->validate(['values' => 'required|array']);

        foreach ($request->values as $key => $value) {
            Pengaturan::where('key', $key)->update(['value' => $value]);
        }

        ActivityLog::catat('Update Pengaturan', 'Perubahan pengaturan platform');

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
