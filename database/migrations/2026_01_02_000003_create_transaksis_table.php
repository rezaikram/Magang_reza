<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('lowongan_id')->constrained('lowongans')->cascadeOnDelete();
            $table->foreignId('lamaran_id')->constrained('lamarans')->cascadeOnDelete();
            $table->foreignId('perusahaan_id')->constrained('users');
            $table->foreignId('pelamar_id')->constrained('users');

            $table->unsignedBigInteger('upah');
            $table->unsignedBigInteger('fee_platform')->default(0);
            $table->unsignedBigInteger('total_bayar');

            // FSD 4.6 - flow status pekerjaan & pembayaran
            $table->enum('status_pekerjaan', [
                'siap_mulai', 'berlangsung', 'menunggu_konfirmasi',
                'selesai', 'sengketa', 'dibatalkan',
            ])->default('siap_mulai');

            $table->enum('status_pembayaran', [
                'pending', 'dibayar_escrow', 'ditahan', 'proses_pencairan',
                'dicairkan', 'gagal', 'refund', 'gagal_pencairan',
            ])->default('pending');

            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();

            $table->timestamp('dibayar_at')->nullable();
            $table->timestamp('mulai_kerja_at')->nullable();
            $table->timestamp('selesai_kerja_at')->nullable();
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->timestamp('dicairkan_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
