<?php

use App\Models\Anggota;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah anggota_id FK untuk consistency.
     * Migrate dari nis string ke anggota_id FK.
     */
    public function up(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->foreignId('anggota_id')->nullable()->after('peminjaman_id')->constrained('anggota')->nullOnDelete();
        });

        // Backfill anggota_id dari nis (per row, sqlite/mysql compatible)
        $rows = DB::table('ulasan')->select('id', 'nis')->get();
        foreach ($rows as $ulasan) {
            $anggotaId = DB::table('anggota')->where('nis', $ulasan->nis)->value('id');
            if ($anggotaId) {
                DB::table('ulasan')->where('id', $ulasan->id)->update(['anggota_id' => $anggotaId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->dropForeignIdFor(Anggota::class);
            $table->dropColumn('anggota_id');
        });
    }
};
