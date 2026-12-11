<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Set existing anggota to active status
        DB::table('anggota')
            ->whereNotNull('password')
            ->update(['status' => 'active']);
    }

    public function down(): void
    {
        // No rollback needed for data migration
    }
};
