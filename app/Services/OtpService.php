<?php

namespace App\Services;

use App\Models\EmailVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpService
{
    public const OTP_LENGTH = 6;

    public const OTP_EXPIRY_MINUTES = 5;

    public const MAX_ATTEMPTS = 5;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_RESENDS_PER_HOUR = 5;

    public function generateOtp(): string
    {
        return str_pad((string) random_int(0, 999999), self::OTP_LENGTH, '0', STR_PAD_LEFT);
    }

    public function generateToken(): string
    {
        return Str::random(64);
    }

    public function createVerification(
        string $email,
        string $purpose,
        ?int $anggotaId = null,
        bool $withToken = false
    ): EmailVerification {
        // Invalidate previous verifications for same email and purpose
        EmailVerification::where('email', $email)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->delete();

        $otp = $this->generateOtp();

        return EmailVerification::create([
            'anggota_id' => $anggotaId,
            'email' => $email,
            'purpose' => $purpose,
            'token' => $withToken ? $this->generateToken() : null,
            'otp' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
            'attempts' => 0,
        ]);
    }

    public function verifyOtp(string $email, string $purpose, string $inputOtp): ?EmailVerification
    {
        $verification = EmailVerification::where('email', $email)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->first();

        if (! $verification) {
            return null;
        }

        if ($verification->hasTooManyAttempts()) {
            return null;
        }

        $verification->increment('attempts');

        if (! Hash::check($inputOtp, $verification->otp)) {
            return null;
        }

        $verification->update(['verified_at' => now()]);

        return $verification;
    }

    public function verifyToken(string $token, string $purpose): ?EmailVerification
    {
        return EmailVerification::where('token', $token)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function canResend(string $email, string $purpose): array
    {
        $lastVerification = EmailVerification::where('email', $email)
            ->where('purpose', $purpose)
            ->latest()
            ->first();

        if (! $lastVerification) {
            return ['can_resend' => true];
        }

        // Check cooldown
        $secondsSinceCreated = now()->diffInSeconds($lastVerification->created_at);
        if ($secondsSinceCreated < self::RESEND_COOLDOWN_SECONDS) {
            return [
                'can_resend' => false,
                'wait_seconds' => self::RESEND_COOLDOWN_SECONDS - $secondsSinceCreated,
                'reason' => 'Tunggu beberapa saat sebelum meminta kode baru.',
            ];
        }

        // Check hourly limit
        $countLastHour = EmailVerification::where('email', $email)
            ->where('purpose', $purpose)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($countLastHour >= self::MAX_RESENDS_PER_HOUR) {
            return [
                'can_resend' => false,
                'reason' => 'Terlalu banyak permintaan. Coba lagi dalam 1 jam.',
            ];
        }

        return ['can_resend' => true];
    }

    public function getResendCount(string $email, string $purpose): int
    {
        return EmailVerification::where('email', $email)
            ->where('purpose', $purpose)
            ->where('created_at', '>=', now()->subHour())
            ->count();
    }
}
