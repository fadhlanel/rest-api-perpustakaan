<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetMail;
use App\Models\Anggota;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    public function __construct(private OtpService $otpService) {}

    public function requestReset(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'string'],
        ]);

        $anggota = Anggota::where('nis', $data['nis'])
            ->orWhere('temp_nis', $data['nis'])
            ->first();

        if (! $anggota) {
            return $this->errorResponse('NIS tidak ditemukan.', 404);
        }

        if (! $anggota->email) {
            return $this->errorResponse('Akun tidak memiliki email terdaftar.', 422);
        }

        if (! $anggota->email_verified_at) {
            return $this->errorResponse('Email belum diverifikasi. Verifikasi email terlebih dahulu.', 422);
        }

        $email = $anggota->email;

        // Check resend limits
        $resendCheck = $this->otpService->canResend($email, 'reset_password');
        if (! $resendCheck['can_resend']) {
            return $this->errorResponse(
                $resendCheck['reason'],
                429,
                ['wait_seconds' => $resendCheck['wait_seconds'] ?? null]
            );
        }

        // Create verification with token
        $verification = $this->otpService->createVerification(
            email: $email,
            purpose: 'reset_password',
            anggotaId: $anggota->id,
            withToken: true
        );

        // Build reset URL
        $resetUrl = config('app.frontend_url', config('app.url')).'/reset-password?token='.$verification->token.'&email='.urlencode($email);

        // Send email
        try {
            Mail::to($email)->send(new PasswordResetMail(
                nama: $anggota->nama,
                resetUrl: $resetUrl,
                expiryMinutes: OtpService::OTP_EXPIRY_MINUTES
            ));
        } catch (\Throwable $e) {
            \Log::error('Failed to send password reset email', [
                'error' => $e->getMessage(),
                'email' => $email,
            ]);
        }

        return $this->successResponse([], 'Jika NIS terdaftar dan memiliki email, link reset password telah dikirim.');
    }

    public function reset(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'max:25'],
            'password_confirmation' => ['required', 'string'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 25 karakter.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
        ]);

        if ($data['password_confirmation'] !== $data['password']) {
            return $this->errorResponse('Konfirmasi password tidak cocok.', 422);
        }

        // Find verification by token
        $verification = $this->otpService->verifyToken($data['token'], 'reset_password');

        if (! $verification || $verification->email !== $data['email']) {
            return $this->errorResponse('Token tidak valid atau sudah kedaluwarsa.', 400);
        }

        $anggota = Anggota::find($verification->anggota_id);

        if (! $anggota) {
            return $this->errorResponse('Akun tidak ditemukan.', 404);
        }

        // Update password
        $anggota->update([
            'password' => Hash::make($data['password']),
        ]);

        // Mark verification as used
        $verification->update(['verified_at' => now()]);

        // Invalidate all existing tokens
        $anggota->update(['api_token_hash' => null]);

        return $this->successResponse([], 'Password berhasil diubah. Silakan login dengan password baru.');
    }
}
