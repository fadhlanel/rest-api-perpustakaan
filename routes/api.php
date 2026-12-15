<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\ConfigController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\PenerbitController;
use App\Http\Controllers\Api\PengembalianController;
use App\Http\Controllers\Api\PengumumanController;
use App\Http\Controllers\Api\PenulisController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\UlasanController;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Registration endpoints
    Route::get('register/check-nis', [RegisterController::class, 'checkNis']);
    Route::post('register', [RegisterController::class, 'register']);
    Route::post('register/start', [RegisterController::class, 'start']);
    Route::post('register/verify-staged', [RegisterController::class, 'verifyStaged']);
    Route::post('register/complete', [RegisterController::class, 'complete']);
    Route::post('register/verify', [RegisterController::class, 'verify']);
    Route::post('register/resend', [RegisterController::class, 'resend']);

    // Password reset endpoints
    Route::post('forgot-password', [PasswordResetController::class, 'requestReset']);
    Route::post('reset-password', [PasswordResetController::class, 'reset']);

    // Auth endpoints
    Route::post('login', [AuthController::class, 'login']);
    Route::get('profile', [AuthController::class, 'profile']);
    Route::put('profile', [AuthController::class, 'update']);
    Route::get('profile/edits', [AuthController::class, 'edits']);
    Route::put('profile/password', [AuthController::class, 'changePassword']);
    Route::get('config', [ConfigController::class, 'index']);
    // Modul Master Buku (CRUD lengkap)
    Route::apiResource('buku', BukuController::class);
    Route::get('buku/{buku}/sampul', [BukuController::class, 'sampul'])->name('v1.buku.sampul');
    Route::apiResource('kategori', KategoriController::class);
    Route::apiResource('penulis', PenulisController::class)
        // Laravel meng-singularize "penulis" menjadi "penuli"; paksa agar
        // nama parameter rute cocok dengan nama argumen di controller.
        ->parameters(['penulis' => 'penulis']);
    Route::apiResource('penerbit', PenerbitController::class);

    // Modul Transaksi
    Route::get('peminjaman', [PeminjamanController::class, 'index']);
    Route::get('peminjaman/{peminjaman}', [PeminjamanController::class, 'show']);
    Route::post('peminjaman', [PeminjamanController::class, 'store'])->middleware('operational');
    Route::post('peminjaman/{peminjaman}/perpanjang', [PeminjamanController::class, 'extend'])->middleware('operational');
    Route::post('peminjaman/{peminjaman}/upload-bukti', [PeminjamanController::class, 'uploadBuktiKembali'])->middleware('operational', 'throttle:5,1');
    Route::post('peminjaman/{peminjaman}/batalkan-bukti', [PeminjamanController::class, 'batalkanBuktiKembali'])->middleware('operational');
    Route::post('peminjaman/{peminjaman}/batalkan-reservasi', [PeminjamanController::class, 'batalkanReservasi'])->middleware('operational');
    Route::get('peminjaman/bukti-pending', [PeminjamanController::class, 'buktiPendingKonfirmasi'])->middleware('auth:sanctum');

    // Rating buku (hanya peminjam, buku sudah dikembalikan).
    Route::get('peminjaman/{peminjaman}/rating', [UlasanController::class, 'index']);
    Route::post('peminjaman/{peminjaman}/rating', [UlasanController::class, 'store']);
    Route::get('buku/{buku}/ulasan', [UlasanController::class, 'buku']);
    Route::get('buku/{buku}/rating-stats', [UlasanController::class, 'statsPerBuku']);

    Route::get('pengumuman', [PengumumanController::class, 'index']);
    Route::get('pengumuman/{pengumuman}', [PengumumanController::class, 'show']);

    // Public stats for welcome page
    Route::get('public/stats', function () {
        return response()->json([
            'data' => [
                'total_books' => Buku::where('stok_tersedia', '>', 0)->count(),
                'total_members' => Anggota::where('status', 'active')->count(),
                'loans_today' => Peminjaman::whereDate('created_at', now())->count(),
                'total_categories' => Kategori::count(),
            ],
        ]);
    });

    Route::get('pengembalian', [PengembalianController::class, 'index']);
    Route::post('pengembalian', [PengembalianController::class, 'store']);
    Route::get('pengembalian/{pengembalian}/bukti', [PengembalianController::class, 'buktiFoto'])->name('v1.pengembalian.bukti');
});
