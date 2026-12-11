<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menandai akun yang dibuat massal (bulk add) oleh admin sebelum siswa
     * mendaftar dan memverifikasi email. Akun seperti ini berstatus "pending"
     * dan baru aktif setelah klaim NIS + verifikasi email.
     */
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table): void {
            $table->boolean('pre_registered')->default(false)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table): void {
            $table->dropColumn('pre_registered');
        });
    }
};
