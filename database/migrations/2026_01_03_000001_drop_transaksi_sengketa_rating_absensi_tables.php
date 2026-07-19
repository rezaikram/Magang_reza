<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Urutan drop memperhatikan foreign key: yang bergantung ke transaksis dulu
        Schema::dropIfExists('sengketas');
        Schema::dropIfExists('ratings');
        Schema::dropIfExists('absensis');
        Schema::dropIfExists('transaksis');
    }

    public function down(): void
    {
        // Fitur ini sudah dihapus permanen dari aplikasi.
        // Jika ingin mengembalikan struktur tabel, lihat migration lama sebelum tanggal ini di git history.
    }
};
