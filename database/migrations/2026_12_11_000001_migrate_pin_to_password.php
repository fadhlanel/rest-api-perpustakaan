<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table): void {
            // Rename pin to password
            $table->renameColumn('pin', 'password');

            // Add new fields for registration system
            $table->string('temp_nis')->nullable()->after('telepon');
            $table->timestamp('email_verified_at')->nullable()->after('password');
            $table->enum('status', ['pending', 'active', 'pending_approval', 'blocked'])->default('pending')->after('email_verified_at');
            $table->timestamp('registered_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table): void {
            $table->dropColumn(['temp_nis', 'email_verified_at', 'status', 'registered_at']);
            $table->renameColumn('password', 'pin');
        });
    }
};
