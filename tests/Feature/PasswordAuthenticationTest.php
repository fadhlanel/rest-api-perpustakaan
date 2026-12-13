<?php

namespace Tests\Feature;

use App\Mail\OtpVerificationMail;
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

    public function test_staged_registration_does_not_block_on_smtp_timeout(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/register/start', [
            'nama' => 'Siswa Baru',
            'nis' => '123456',
            'email' => 'baru@gmail.com',
        ])->assertOk();

        $this->assertDatabaseHas('email_verifications', [
            'email' => 'baru@gmail.com',
            'purpose' => 'registration',
        ]);
        Mail::assertSent(OtpVerificationMail::class, fn (OtpVerificationMail $mail) => $mail->otp !== '');
    }

    public function test_staged_registration_stores_password_only_after_otp_verification(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/register/start', [
            'nama' => 'Siswa Baru',
            'nis' => '123456',
            'email' => 'baru@gmail.com',
        ])->assertOk();

        $anggota = Anggota::where('email', 'baru@gmail.com')->firstOrFail();
        $this->assertNull($anggota->password);
        $otp = Mail::sent(OtpVerificationMail::class)->first()->otp;

        $this->postJson('/api/v1/register/verify-staged', [
            'email' => 'baru@gmail.com',
            'otp' => $otp,
        ])->assertOk();

        $this->postJson('/api/v1/register/complete', [
            'email' => 'baru@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertOk()->assertJsonStructure(['data' => ['token']]);

        $this->assertTrue(Hash::check('password123', $anggota->fresh()->password));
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

    public function test_unverified_email_can_register_again_and_update_password(): void
    {
        Mail::fake();

        Anggota::create([
            'nis' => '123456',
            'nama' => 'Siswa Tes',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'status' => 'pending',
        ]);

        $this->postJson('/api/v1/register', [
            'nama' => 'Siswa Tes',
            'nis' => '123456',
            'email' => 'siswa@gmail.com',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertOk();

        $this->assertSame(1, Anggota::where('email', 'siswa@gmail.com')->count());
        $this->assertTrue(Hash::check(
            'passwordbaru123',
            Anggota::where('email', 'siswa@gmail.com')->value('password')
        ));
        Mail::assertSent(OtpVerificationMail::class);
    }

    public function test_verified_email_cannot_register_again(): void
    {
        Mail::fake();

        Anggota::create([
            'nis' => '123456',
            'nama' => 'Siswa Tes',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->postJson('/api/v1/register', [
            'nama' => 'Siswa Tes',
            'nis' => '123456',
            'email' => 'siswa@gmail.com',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        Mail::assertNothingOutgoing();
    }

    public function test_reregister_unverified_email_respects_otp_cooldown(): void
    {
        Mail::fake();

        Anggota::create([
            'nis' => '123456',
            'nama' => 'Siswa Tes',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'status' => 'pending',
        ]);

        $payload = [
            'nama' => 'Siswa Tes',
            'nis' => '123456',
            'email' => 'siswa@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $this->postJson('/api/v1/register', $payload)->assertOk();
        $this->postJson('/api/v1/register', $payload)->assertStatus(429);

        $this->assertSame(1, Anggota::where('email', 'siswa@gmail.com')->count());
    }

    public function test_check_nis_counts_only_verified_email_as_registered(): void
    {
        Anggota::create([
            'nis' => '123456',
            'nama' => 'Belum Verifikasi',
            'email' => 'belum@gmail.com',
            'password' => Hash::make('password123'),
            'status' => 'pending',
        ]);

        Anggota::create([
            'nis' => '654321',
            'nama' => 'Sudah Verifikasi',
            'email' => 'sudah@gmail.com',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->getJson('/api/v1/register/check-nis?nis=123456')
            ->assertOk()
            ->assertJsonPath('data.is_registered', false)
            ->assertJsonPath('data.is_verified', false);

        $this->getJson('/api/v1/register/check-nis?nis=654321')
            ->assertOk()
            ->assertJsonPath('data.is_registered', true)
            ->assertJsonPath('data.is_verified', true);
    }

    public function test_verify_accepts_email_without_registration_token(): void
    {
        Mail::fake();

        Anggota::create([
            'nis' => '123456',
            'nama' => 'Siswa Tes',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'status' => 'pending',
        ]);

        $this->postJson('/api/v1/register', [
            'nama' => 'Siswa Tes',
            'nis' => '123456',
            'email' => 'siswa@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertOk();

        $otp = Mail::sent(OtpVerificationMail::class)->first()->otp;

        $this->postJson('/api/v1/register/verify', [
            'email' => 'siswa@gmail.com',
            'otp' => $otp,
        ])->assertOk()->assertJsonStructure(['data' => ['token']]);

        $this->assertNotNull(
            Anggota::where('email', 'siswa@gmail.com')->value('email_verified_at')
        );
    }
}
