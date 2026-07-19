<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // pemilik = perusahaan
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->text('deskripsi');
            $table->unsignedBigInteger('upah');
            $table->string('durasi')->nullable();
            $table->string('lokasi')->nullable();
            $table->date('tanggal_pekerjaan')->nullable();

            // Status sesuai FSD, disederhanakan
            $table->enum('status', ['pending_review', 'approved', 'rejected', 'closed'])
                  ->default('pending_review');
            $table->text('alasan_penolakan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
