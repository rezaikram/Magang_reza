<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lowongans', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('lokasi');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            // FSD 4.8 - absensi GPS hanya berlaku untuk pekerjaan on_site
            $table->enum('tipe_pekerjaan', ['on_site', 'remote'])->default('on_site')->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('lowongans', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'tipe_pekerjaan']);
        });
    }
};
