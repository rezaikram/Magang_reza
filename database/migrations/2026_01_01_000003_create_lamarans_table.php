<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongans')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // pelamar
            $table->text('pesan')->nullable();
            $table->enum('status', ['applied', 'selected', 'not_selected', 'withdrawn'])
                  ->default('applied');
            $table->timestamps();

            $table->unique(['lowongan_id', 'user_id']); // 1x apply per lowongan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
