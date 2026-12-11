<?php

namespace Tests\Feature;

use App\Mail\PasswordResetMail;
use App\Models\Anggota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rejects_password_shorter_than_eight_characters(): void
    {
        $this->postJson('/api/v1/login', ['nis' => '1234', 'password' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        Mail::fake();

        $payload = [
            'nama' => 'Siswa Tes',
            'nis' => '123456',
            'email' => 'siswa@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'different123',
        ];

        $this->postJson('/api/v1/register', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $payload['password_confirmation'] = $payload['password'];
        $this->postJson('/api/v1/register', $payload)->assertOk();
    }

    public function test_forgot_password_does_not_send_mail_without_registered_email(): void
    {
        Mail::fake();
        Anggota::create([
            'nis' => '123456',
            'nama' => 'Siswa Tes',
            'password' => Hash::make('password123'),
            'status' => 'active',
        ]);

        $this->postJson('/api/v1/forgot-password', ['nis' => '123456'])->assertUnprocessable();
        Mail::assertNothingOutgoing();
    }

    public function test_forgot_password_finds_pending_account_by_temp_nis(): void
    {
        Mail::fake();
        Anggota::create([
            'temp_nis' => '123456',
            'nama' => 'Siswa Tes',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'status' => 'pending_approval',
        ]);

        $this->postJson('/api/v1/forgot-password', ['nis' => '123456'])->assertOk();
        Mail::assertSent(PasswordResetMail::class);
    }
}
