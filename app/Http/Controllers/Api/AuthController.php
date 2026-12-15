<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\ProfileEditRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'max:25'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 25 karakter.',
        ]);

        // Find by NIS or temp_nis for pending approval
        $anggota = Anggota::where('nis', $data['nis'])
            ->orWhere('temp_nis', $data['nis'])
            ->first();

        if (! $anggota || ! Hash::check($data['password'], $anggota->password)) {
            return $this->errorResponse('NIS atau password salah.', 401);
        }

        // Check account status
        if ($anggota->status === 'blocked') {
            return $this->errorResponse('Akun Anda diblokir.', 403);
        }

        if ($anggota->status === 'pending') {
            return $this->errorResponse('Email belum diverifikasi. Silakan verifikasi email terlebih dahulu.', 403);
        }

        $token = Str::random(80);
        $anggota->forceFill(['api_token_hash' => hash('sha256', $token)])->save();

        return $this->successResponse([
            'token' => $token,
            'siswa' => $this->profileData($anggota),
            'status' => $anggota->status,
        ], 'Login berhasil.');
    }

    public function profile(Request $request): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);

        return $anggota
            ? $this->successResponse(['siswa' => $this->profileData($anggota)], 'Profil siswa.')
            : $this->errorResponse('Token tidak valid.', 401);
    }

    /**
     * Perubahan profil siswa tidak langsung diterapkan: disimpan sebagai
     * permintaan dan baru berlaku setelah admin menyetujuinya.
     */
    public function update(Request $request): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);

        if (! $anggota) {
            return $this->errorResponse('Token tidak valid.', 401);
        }

        $data = $request->validate([
            'nis' => ['sometimes', 'required', 'string', 'max:20', 'unique:anggota,nis,'.$anggota->id],
            'nama' => ['sometimes', 'required', 'string', 'max:255'],
            'kelas' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:anggota,email,'.$anggota->id],
            'telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'max:25'],
        ]);

        $perubahan = collect($data)->filter(
            fn ($value, $field) => trim((string) $value) !== trim((string) $anggota->{$field})
        )->map(fn ($value) => trim((string) $value))->all();

        if ($perubahan === []) {
            return $this->successResponse(
                ['siswa' => $this->profileData($anggota), 'permintaan_pending' => $this->pendingCount($anggota)],
                'Tidak ada perubahan data profil.'
            );
        }

        ProfileEditRequest::create([
            'anggota_id' => $anggota->id,
            'perubahan' => $perubahan,
            'status' => ProfileEditRequest::STATUS_PENDING,
        ]);

        return $this->successResponse(
            ['siswa' => $this->profileData($anggota), 'permintaan_pending' => $this->pendingCount($anggota)],
            'Perubahan profil terkirim. Data akan berubah setelah disetujui admin.'
        );
    }

    public function edits(Request $request): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);

        if (! $anggota) {
            return $this->errorResponse('Token tidak valid.', 401);
        }

        $permintaan = ProfileEditRequest::where('anggota_id', $anggota->id)
            ->latest()
            ->limit(20)
            ->get(['id', 'perubahan', 'status', 'reviewed_at', 'created_at']);

        return $this->successResponse(
            ['permintaan' => $permintaan, 'permintaan_pending' => $this->pendingCount($anggota)],
            'Daftar permintaan perubahan profil.'
        );
    }

    /**
     * Ganti PIN berlaku langsung, tetapi hanya bila PIN lama benar.
     */
    public function changePassword(Request $request): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);

        if (! $anggota) {
            return $this->errorResponse('Token tidak valid.', 401);
        }

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:25', 'confirmed'],
        ]);

        // Verify current password
        if (! Hash::check($data['current_password'], $anggota->password)) {
            return $this->errorResponse('Password lama tidak sesuai.', 422);
        }

        $anggota->update([
            'password' => Hash::make($data['password']),
        ]);

        return $this->successResponse(['siswa' => $this->profileData($anggota)], 'Password berhasil diperbarui.');
    }

    private function pendingCount(Anggota $anggota): int
    {
        return ProfileEditRequest::where('anggota_id', $anggota->id)
            ->pending()
            ->count();
    }

    private function authenticatedStudent(Request $request): ?Anggota
    {
        $token = $request->bearerToken();

        return $token ? Anggota::where('api_token_hash', hash('sha256', $token))->first() : null;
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
            'buku_dibaca' => $anggota->peminjaman()
                ->where('status', Peminjaman::STATUS_DIKEMBALIKAN)
                ->count(),
            'buku_aktif' => $anggota->peminjaman()
                ->where('status', Peminjaman::STATUS_DIPINJAM)
                ->where(function ($query): void {
                    $query->whereNull('status_reservasi')
                        ->orWhereNotIn('status_reservasi', [
                            Peminjaman::STATUS_RESERVASI_DIBATALKAN,
                            Peminjaman::STATUS_RESERVASI_EXPIRED,
                        ]);
                })
                ->count(),
            'denda' => Denda::where('anggota_id', $anggota->id)->count(),
        ];
    }
}
