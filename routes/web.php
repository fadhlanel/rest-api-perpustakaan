<?php

use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\ApiStatusController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MasterController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PermintaanEditController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\PublicController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return match ($request->getHost()) {
        'admin.ourlibrary.my.id' => redirect()->route('admin.login'),
        'api.ourlibrary.my.id' => response()->view('status', [
            'databaseOk' => rescue(fn (): bool => (bool) DB::connection()->getPdo(), false),
            'logs' => array_slice((array) cache()->store('file')->get('api_request_logs', []), 0, 20),
        ]),
        default => app(PublicController::class)->index($request),
    };
})->name('home');

Route::get('/cari', [PublicController::class, 'search'])->name('public.search');
Route::get('/buku/{buku}', [PublicController::class, 'showBook'])->name('public.book.show');

Route::domain('admin.ourlibrary.my.id')->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('status-api', [ApiStatusController::class, 'index'])->name('status-api');

        // Named buku routes MUST come BEFORE Route::resource to avoid being captured by {buku}
        Route::get('buku/export', [BukuController::class, 'export'])->name('buku.export');
        Route::get('buku/export-pdf', [BukuController::class, 'exportLabelPdf'])->name('buku.export-pdf');
        Route::get('buku/template', [BukuController::class, 'template'])->name('buku.template');
        Route::get('buku/import', [BukuController::class, 'importForm'])->name('buku.import');
        Route::post('buku/import/preview', [BukuController::class, 'importPreview'])->name('buku.import.preview');
        Route::post('buku/import/process', [BukuController::class, 'importProcess'])->name('buku.import.process');
        Route::get('buku/{buku}/sampul', [BukuController::class, 'sampul'])->name('buku.sampul');
        Route::resource('buku', BukuController::class);
        Route::get('master/{type}', [MasterController::class, 'index'])->name('master.index');
        Route::get('master/{type}/create', [MasterController::class, 'create'])->name('master.create');
        Route::get('master/{type}/reassign', [MasterController::class, 'reassign'])->name('master.reassign');
        Route::post('master/{type}', [MasterController::class, 'store'])->name('master.store');
        Route::post('master/{type}/reassign/bulk', [MasterController::class, 'reassignBulk'])->name('master.reassign.bulk');
        Route::post('master/{type}/reassign/item', [MasterController::class, 'reassignItem'])->name('master.reassign.item');
        Route::put('master/{type}/{id}', [MasterController::class, 'update'])->name('master.update');
        Route::delete('master/{type}/{id}', [MasterController::class, 'destroy'])->name('master.destroy');
        Route::post('anggota/{anggota}/approve', [AnggotaController::class, 'approve'])->name('anggota.approve');
        Route::post('anggota/{anggota}/reject', [AnggotaController::class, 'reject'])->name('anggota.reject');
        Route::post('anggota/{anggota}/block', [AnggotaController::class, 'block'])->name('anggota.block');
        Route::post('anggota/{anggota}/unblock', [AnggotaController::class, 'unblock'])->name('anggota.unblock');
        Route::get('anggota/bulk', [AnggotaController::class, 'bulkForm'])->name('anggota.bulk');
        Route::post('anggota/bulk/preview', [AnggotaController::class, 'bulkPreview'])->name('anggota.bulk.preview');
        Route::post('anggota/bulk/store', [AnggotaController::class, 'bulkStore'])->name('anggota.bulk.store');
        Route::get('anggota/bulk/template', [AnggotaController::class, 'bulkTemplate'])->name('anggota.bulk.template');
        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota']);
        Route::resource('pengumuman', PengumumanController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('permintaan-profil', [PermintaanEditController::class, 'index'])->name('permintaan.index');
        Route::post('permintaan-profil/{permintaan}/setujui', [PermintaanEditController::class, 'approve'])->name('permintaan.approve');
        Route::post('permintaan-profil/{permintaan}/tolak', [PermintaanEditController::class, 'reject'])->name('permintaan.reject');

        Route::get('pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::get('profil/foto', [ProfilController::class, 'foto'])->name('profil.foto');
        Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');

        Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('peminjaman/{peminjaman}/siapkan-buku', [PeminjamanController::class, 'siapkanBuku'])->name('peminjaman.siapkan-buku');
        Route::post('peminjaman/{peminjaman}/serahkan-buku', [PeminjamanController::class, 'serahkanBuku'])->name('peminjaman.serahkan-buku');
        Route::post('peminjaman/{peminjaman}/return', [PeminjamanController::class, 'return'])->name('peminjaman.return');
        Route::post('peminjaman/{peminjaman}/konfirmasi-kembali', [PeminjamanController::class, 'konfirmasiKembali'])->name('peminjaman.konfirmasi-kembali');
        Route::get('pengembalian/{pengembalian}/bukti', [PeminjamanController::class, 'buktiFoto'])->name('pengembalian.bukti');
    });
});

Route::get('/health', function (): JsonResponse {
    $databaseOk = true;

    try {
        DB::connection()->getPdo();
    } catch (Throwable) {
        $databaseOk = false;
    }

    return response()->json([
        'status' => $databaseOk ? 'ok' : 'error',
        'database' => $databaseOk ? 'ok' : 'unavailable',
    ], $databaseOk ? 200 : 503);
});
