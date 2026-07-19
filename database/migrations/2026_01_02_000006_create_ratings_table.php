<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis')->cascadeOnDelete();
            $table->foreignId('pemberi_id')->constrained('users');
            $table->foreignId('penerima_id')->constrained('users');
            $table->unsignedTinyInteger('bintang'); // 1-5
            $table->string('ulasan', 500)->nullable();
            $table->boolean('tampil')->default(false); // baru tampil setelah 2 arah / 3x24 jam
            $table->timestamps();

            $table->unique(['transaksi_id', 'pemberi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
