<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Akun dengan status pending_approval menyimpan NIS di kolom temp_nis dan
     * mengosongkan nis sampai disetujui admin, sehingga nis harus nullable.
     */
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table): void {
            $table->string('nis', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table): void {
            $table->string('nis', 20)->nullable(false)->change();
        });
    }
};
