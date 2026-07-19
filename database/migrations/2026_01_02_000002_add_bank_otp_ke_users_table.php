<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // FSD 4.6 - Prasyarat pelamar sebelum bisa terima pekerjaan berbayar
            $table->string('bank_name')->nullable()->after('cv_path');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_account_holder')->nullable()->after('bank_account_number');

            // FSD 4.1.1 - OTP saat registrasi
            $table->string('otp_code')->nullable()->after('bank_account_holder');
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
            $table->unsignedTinyInteger('otp_attempts')->default(0)->after('otp_expires_at');
            $table->timestamp('phone_verified_at')->nullable()->after('otp_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name', 'bank_account_number', 'bank_account_holder',
                'otp_code', 'otp_expires_at', 'otp_attempts', 'phone_verified_at',
            ]);
        });
    }
};
