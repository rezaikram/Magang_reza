<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@santrijobseeker.id'],
            [
                'name' => 'Admin Utama',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // Contoh akun perusahaan & pelamar untuk testing
        User::firstOrCreate(
            ['email' => 'perusahaan@contoh.id'],
            [
                'name' => 'HRD Contoh',
                'phone' => '081200000001',
                'password' => Hash::make('password123'),
                'role' => 'perusahaan',
                'nama_perusahaan' => 'PT Amana Tech',
                'status' => 'active',
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelamar@contoh.id'],
            [
                'name' => 'Ahmad Fauzi',
                'phone' => '081200000002',
                'password' => Hash::make('password123'),
                'role' => 'pelamar',
                'status' => 'active',
            ]
        );
    }
}
