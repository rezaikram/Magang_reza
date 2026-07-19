<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sengketas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis')->cascadeOnDelete();
            $table->foreignId('diajukan_oleh')->constrained('users');
            $table->text('alasan'); // minimal 20 karakter, divalidasi di controller
            $table->json('bukti_paths')->nullable(); // maksimal 3 gambar
            $table->enum('status', ['dibuka', 'ditinjau', 'selesai'])->default('dibuka');
            $table->enum('resolusi', ['rilis_penuh_pelamar', 'refund_penuh_perusahaan'])->nullable();
            $table->foreignId('diselesaikan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diselesaikan_at')->nullable();
            $table->timestamps();

            $table->unique('transaksi_id'); // hanya 1 sengketa per transaksi
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sengketas');
    }
};
