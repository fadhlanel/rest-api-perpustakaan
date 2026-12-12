<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\OtpVerificationMail;
use App\Models\Anggota;
use App\Services\EmailDomainService;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function __construct(
        private OtpService $otpService,
        private EmailDomainService $emailDomainService
    ) {}

    public function checkNis(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'digits_between:4,20'],
        ]);

        $anggota = Anggota::where('nis', $data['nis'])->first();

        if (! $anggota) {
            return $this->errorResponse('NIS belum terdaftar.', 404);
        }

        if ($anggota->status === 'blocked') {
            return $this->errorResponse('Akun dengan NIS ini diblokir.', 422);
        }

        $isVerified = filled($anggota->email_verified_at);

        return $this->successResponse([
            'nama' => $anggota->nama,
            'kelas' => $anggota->kelas,
            'email' => $anggota->email,
            'is_verified' => $isVerified,
            // "Terdaftar" berarti email sudah lolos verifikasi OTP. Email yang
            // baru diisi tetapi belum diverifikasi masih boleh didaftarkan ulang.
            'is_registered' => $isVerified,
        ], 'NIS terverifikasi.');
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'nis' => ['required', 'digits_between:4,20'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:25'],
            'password_confirmation' => ['required', 'string'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 25 karakter.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
        ]);

        // Check email domain
        if (! $this->emailDomainService->isAllowed($data['email'])) {
            throw ValidationException::withMessages([
                'email' => 'Domain email tidak diizinkan. Gunakan email dari provider yang valid.',
            ]);
        }

        if ($data['password_confirmation'] !== $data['password']) {
            throw ValidationException::withMessages([
                'password' => 'Konfirmasi password tidak cocok.',
            ]);
        }

        // Email yang sudah terverifikasi tidak boleh didaftarkan ulang. Email
        // yang belum terverifikasi masih boleh diklaim pemiliknya untuk
        // mengirim OTP baru (misalnya OTP sebelumnya gagal terkirim).
        $existingByEmail = Anggota::where('email', $data['email'])->first();

        if ($existingByEmail && filled($existingByEmail->email_verified_at)) {
            throw ValidationException::withMessages([
                'email' => 'Email sudah terdaftar.',
            ]);
        }

        if ($existingByEmail && in_array($existingByEmail->status, ['active', 'blocked', 'pending_approval'], true)) {
            throw ValidationException::withMessages([
                'email' => 'Email sudah terdaftar.',
            ]);
        }

        // Check if NIS already exists
        $existingByNis = Anggota::where('nis', $data['nis'])->first();
        $isClaimablePlaceholder = $existingByNis
            && $existingByNis->status === 'pending'
            && blank($existingByNis->email)
            && blank($existingByNis->password);

        $isSameUnverifiedRow = $existingByEmail && $existingByNis && $existingByEmail->id === $existingByNis->id;

        if ($existingByNis && ! $isClaimablePlaceholder && ! $isSameUnverifiedRow) {
            throw ValidationException::withMessages([
                'nis' => 'NIS sudah terdaftar.',
            ]);
        }

        // Check if NIS is pending approval
        $pendingByTempNis = Anggota::where('temp_nis', $data['nis'])
            ->whereIn('status', ['pending', 'pending_approval'])
            ->first();
        if ($pendingByTempNis && $pendingByTempNis->id !== $existingByEmail?->id) {
            throw ValidationException::withMessages([
                'nis' => 'NIS sedang dalam proses persetujuan.',
            ]);
        }

        $reclaimRow = $existingByEmail ?? ($isClaimablePlaceholder ? $existingByNis : null);

        if ($reclaimRow) {
            if ($existingByEmail) {
                $resendCheck = $this->otpService->canResend($data['email'], 'registration');
                if (! $resendCheck['can_resend']) {
                    return $this->errorResponse(
                        $resendCheck['reason'],
                        429,
                        ['wait_seconds' => $resendCheck['wait_seconds'] ?? null]
                    );
                }
            }

            // Akun belum terverifikasi: klaim baris yang sama agar NIS tidak
            // ganda. Akun hasil bulk add mempertahankan nama/kelas admin;
            // pendaftar ulang memperbarui nama dan NIS sesuai isian.
            $reclaimRow->forceFill([
                'nis' => $isClaimablePlaceholder ? $reclaimRow->nis : $data['nis'],
                'nama' => $isClaimablePlaceholder ? $reclaimRow->nama : $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'email_verified_at' => null,
                'status' => 'pending',
            ])->save();

            $anggota = $reclaimRow;
        } else {
            // Create anggota with pending status
            $anggota = Anggota::create([
                'nis' => $data['nis'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'status' => 'pending',
            ]);
        }

        // Generate OTP
        $otp = $this->otpService->generateOtp();
        $verification = $this->otpService->createVerification(
            email: $data['email'],
            purpose: 'registration',
            anggotaId: $anggota->id
        );

        // Store raw OTP temporarily (will be hashed in DB)
        $verification->update(['otp' => Hash::make($otp)]);

        // Send email
        try {
            Mail::to($data['email'])->send(new OtpVerificationMail(
                nama: $data['nama'],
                otp: $otp,
                expiryMinutes: OtpService::OTP_EXPIRY_MINUTES
            ));
        } catch (\Throwable $e) {
            report($e);

            return $this->errorResponse(
                'Kode OTP gagal dikirim. Periksa konfigurasi email server, lalu coba lagi.',
                503
            );
        }

        // Create encrypted registration token
        $registrationToken = Crypt::encryptString(json_encode([
            'anggota_id' => $anggota->id,
            'email' => $data['email'],
            'created_at' => now()->timestamp,
        ]));

        return $this->successResponse([
            'registration_token' => $registrationToken,
            'email_masked' => $this->maskEmail($data['email']),
        ], 'Kode verifikasi telah dikirim ke email Anda.');
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'otp' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
            'registration_token' => ['nullable', 'string', 'required_without:email'],
            'email' => ['nullable', 'email', 'required_without:registration_token'],
        ]);

        if (! empty($data['registration_token'])) {
            try {
                $tokenData = json_decode(Crypt::decryptString($data['registration_token']), true);
            } catch (\Throwable) {
                return $this->errorResponse('Token registrasi tidak valid.', 400);
            }

            $anggota = Anggota::find($tokenData['anggota_id'] ?? null);
            $email = $tokenData['email'] ?? null;
        } else {
            // Aplikasi mobile hanya menyimpan email setelah pendaftaran.
            $email = $data['email'];
            $anggota = Anggota::where('email', $email)
                ->whereNull('email_verified_at')
                ->first();
        }

        if (! $anggota || ! $email) {
            return $this->errorResponse('Akun tidak ditemukan.', 404);
        }

        // Verify OTP
        $verification = $this->otpService->verifyOtp(
            email: $email,
            purpose: 'registration',
            inputOtp: $data['otp']
        );

        if (! $verification) {
            return $this->errorResponse('Kode verifikasi salah atau sudah kedaluwarsa.', 400);
        }

        // Akun hasil bulk add (pre_registered) langsung aktif setelah klaim NIS
        // dan verifikasi email; akun baru tetap menunggu persetujuan admin.
        $nisExists = Anggota::where('nis', $anggota->nis)
            ->where('id', '!=', $anggota->id)
            ->exists();

        if ($anggota->pre_registered || $nisExists) {
            // NIS sudah terdaftar (pre-registered), aktifkan langsung
            $anggota->update([
                'status' => 'active',
                'email_verified_at' => now(),
                'registered_at' => now(),
            ]);
            $status = 'active';
            $message = 'Akun berhasil diverifikasi. Anda sekarang dapat menggunakan layanan perpustakaan.';
        } else {
            // NIS is new, set to pending approval
            $anggota->update([
                'status' => 'pending_approval',
                'temp_nis' => $anggota->nis,
                'nis' => null, // Clear NIS until approved
                'email_verified_at' => now(),
                'registered_at' => now(),
            ]);
            $status = 'pending_approval';
            $message = 'Akun berhasil diverifikasi. Menunggu persetujuan admin untuk mengaktifkan layanan peminjaman.';
        }

        // Generate API token
        $token = Str::random(60);
        $anggota->api_token_hash = hash('sha256', $token);
        $anggota->save();

        return $this->successResponse([
            'token' => $token,
            'siswa' => $this->profileData($anggota),
            'status' => $status,
        ], $message);
    }

    public function resend(Request $request): JsonResponse
    {
        $data = $request->validate([
            'registration_token' => ['nullable', 'string', 'required_without:email'],
            'email' => ['nullable', 'email', 'required_without:registration_token'],
        ]);

        if (! empty($data['registration_token'])) {
            try {
                $tokenData = json_decode(Crypt::decryptString($data['registration_token']), true);
            } catch (\Throwable) {
                return $this->errorResponse('Token registrasi tidak valid.', 400);
            }

            $anggota = Anggota::find($tokenData['anggota_id'] ?? null);
            $email = $tokenData['email'] ?? null;
        } else {
            $email = $data['email'];
            $anggota = Anggota::where('email', $email)
                ->whereNull('email_verified_at')
                ->first();
        }

        if (! $anggota || ! $email) {
            return $this->errorResponse('Akun tidak ditemukan.', 404);
        }

        // Check resend limits
        $resendCheck = $this->otpService->canResend($email, 'registration');
        if (! $resendCheck['can_resend']) {
            return $this->errorResponse(
                $resendCheck['reason'],
                429,
                ['wait_seconds' => $resendCheck['wait_seconds'] ?? null]
            );
        }

        // Generate new OTP
        $otp = $this->otpService->generateOtp();
        $verification = $this->otpService->createVerification(
            email: $email,
            purpose: 'registration',
            anggotaId: $anggota->id
        );
        $verification->update(['otp' => Hash::make($otp)]);

        // Send email
        try {
            Mail::to($email)->send(new OtpVerificationMail(
                nama: $anggota->nama,
                otp: $otp,
                expiryMinutes: OtpService::OTP_EXPIRY_MINUTES
            ));
        } catch (\Throwable $e) {
            report($e);

            return $this->errorResponse(
                'Kode OTP gagal dikirim. Periksa konfigurasi email server, lalu coba lagi.',
                503
            );
        }

        return $this->successResponse([
            'email_masked' => $this->maskEmail($email),
        ], 'Kode verifikasi baru telah dikirim.');
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }

        $local = $parts[0];
        $domain = $parts[1];

        $maskedLocal = strlen($local) > 2
            ? substr($local, 0, 2).str_repeat('*', strlen($local) - 2)
            : str_repeat('*', strlen($local));

        return $maskedLocal.'@'.$domain;
    }

    private function profileData(Anggota $anggota): array
    {
        return [
            'id' => $anggota->id,
            'nis' => $anggota->nis ?? $anggota->temp_nis,
            'nama' => $anggota->nama,
            'kelas' => $anggota->kelas,
            'email' => $anggota->email,
            'telepon' => $anggota->telepon,
            'status' => $anggota->status,
        ];
    }
}
