<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('email_verifications')) {
            Schema::create('email_verifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('anggota_id')->nullable();
                $table->string('email');
                $table->enum('purpose', ['registration', 'reset_password', 'change_email']);
                $table->string('token')->nullable();
                $table->string('otp', 255);
                $table->timestamp('expires_at');
                $table->unsignedInteger('attempts')->default(0);
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->index(['email', 'purpose']);
                $table->index('token');
            });
        }

        Schema::table('email_verifications', function (Blueprint $table): void {
            $table->foreign('anggota_id')
                ->references('id')
                ->on('anggota')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verifications');
    }
};
