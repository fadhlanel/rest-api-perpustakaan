<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->enum('purpose', ['registration', 'reset_password', 'change_email']);
            $table->string('token')->nullable(); // untuk reset password link
            $table->string('otp', 255); // hash dari OTP
            $table->timestamp('expires_at');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['email', 'purpose']);
            $table->index('token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verifications');
    }
};
