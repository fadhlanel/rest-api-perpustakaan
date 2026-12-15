<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Resources\PeminjamanResource;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman (support pagination & filter).
     *
     * Query string: search (nama/NIS peminjam), status (dipinjam|dikembalikan), per_page, page.
     */
    public function index(Request $request): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);

        $search = $request->string('search');

        /** @var LengthAwarePaginator<Peminjaman> $peminjamans */
        $peminjamans = Peminjaman::query()
            ->when($anggota, fn ($query) => $query->where('anggota_id', $anggota->id))
            ->with($this->relations())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('buku_id'), fn ($query) => $query->where('buku_id', $request->integer('buku_id')))
            ->when($request->filled('search'), function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama_peminjam', 'like', '%'.$search.'%')
                        ->orWhereHas('buku', fn ($q) => $q->where('judul', 'like', '%'.$search.'%'));
                });
            })
            ->orderByDesc('id')
            ->paginate($this->perPage($request));

        return $this->paginatedResponse($peminjamans, PeminjamanResource::class, 'Daftar peminjaman buku.', $request);
    }

    private function authenticatedStudent(Request $request): ?Anggota
    {
        $token = $request->bearerToken();

        return $token ? Anggota::where('api_token_hash', hash('sha256', $token))->first() : null;
    }

    /**
     * Mencatat peminjaman buku oleh siswa.
     * Mode 'booking': reservasi (stok dikunci/dikurangi, status_reservasi = booking)
     * Mode 'pinjam': langsung pinjam (stok dikurangi, status_reservasi = dipinjam)
     */
    public function store(StorePeminjamanRequest $request): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);
        if (! $anggota) {
            return $this->errorResponse('Sesi tidak valid. Silakan masuk kembali.', 401);
        }

        if ($anggota->status !== 'active') {
            return $this->errorResponse('Akun anda belum diaktifkan. Menunggu persetujuan Admin.', 403);
        }

        $validated = $request->validated();
        $validated['anggota_id'] = $anggota->id;
        $validated['nis'] = $anggota->nis;
        $validated['nama_peminjam'] = $anggota->nama;

        $mode = $validated['mode'] ?? 'booking'; // default: reservasi; pinjaman aktif hanya setelah buku diserahkan

        $durasiDipilih = (int) ($validated['durasi_hari'] ?? Pengaturan::get('durasi_peminjaman', '7'));
        $tanggalAmbil = $validated['tanggal_ambil'] ?? now()->toDateString();
        $tanggalJatuhTempo = Carbon::parse($tanggalAmbil)->addDays($durasiDipilih)->toDateString();

        $batasBuku = (int) Pengaturan::get('batas_buku', '3');
        $pinjamanAktif = Peminjaman::query()
            ->where('anggota_id', $anggota->id)
            ->where('status', Peminjaman::STATUS_DIPINJAM)
            ->whereIn('status_reservasi', [
                Peminjaman::STATUS_RESERVASI_BOOKING,
                Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL,
                Peminjaman::STATUS_RESERVASI_DIPINJAM,
            ])
            ->count();

        if ($pinjamanAktif >= $batasBuku) {
            return $this->errorResponse("Batas maksimal {$batasBuku} buku aktif sudah tercapai.", 400);
        }

        $hasil = DB::transaction(function () use ($validated, $mode, $durasiDipilih, $tanggalAmbil, $tanggalJatuhTempo) {
            $buku = Buku::whereKey($validated['buku_id'])->lockForUpdate()->first();

            if (! $buku instanceof Buku) {
                return ['error' => $this->errorResponse('Buku tidak ditemukan.', 404)];
            }

            if ($mode === 'booking') {
                $this->expireOverdueBookings($buku->id);
                $buku->refresh();
            }

            if ($mode === 'booking') {
                if ($buku->stok_tersedia < 1) {
                    return ['error' => $this->errorResponse('Stok buku ini sedang habis atau sudah direservasi siswa lain.', 400)];
                }

                $buku->decrement('stok_tersedia');

                $peminjaman = Peminjaman::create([
                    'anggota_id' => $validated['anggota_id'],
                    'nama_peminjam' => $validated['nama_peminjam'],
                    'nis' => $validated['nis'],
                    'buku_id' => $buku->id,
                    'tanggal_pinjam' => $tanggalAmbil,
                    'tanggal_ambil' => $tanggalAmbil,
                    'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                    'durasi_pinjam' => $durasiDipilih,
                    'durasi_reservasi' => $durasiDipilih,
                    'tanggal_kembali_rencana' => $tanggalJatuhTempo,
                    'status' => Peminjaman::STATUS_DIPINJAM,
                    'status_reservasi' => Peminjaman::STATUS_RESERVASI_BOOKING,
                ]);

                return ['data' => new PeminjamanResource($peminjaman->load('buku')), 'mode' => 'booking'];
            }

            // Mode pinjam langsung: stok dikurangi
            if ($buku->stok_tersedia < 1) {
                return ['error' => $this->errorResponse('Stok buku ini sedang habis, tidak dapat dipinjam.', 400)];
            }

            $buku->decrement('stok_tersedia');

            $peminjaman = Peminjaman::create([
                'anggota_id' => $validated['anggota_id'],
                'nama_peminjam' => $validated['nama_peminjam'],
                'nis' => $validated['nis'],
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_ambil' => $tanggalAmbil,
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                'durasi_pinjam' => $durasiDipilih,
                'durasi_reservasi' => $durasiDipilih,
                'tanggal_kembali_rencana' => $tanggalJatuhTempo,
                'status' => Peminjaman::STATUS_DIPINJAM,
                'status_reservasi' => Peminjaman::STATUS_RESERVASI_DIPINJAM,
            ]);

            return ['data' => new PeminjamanResource($peminjaman->load('buku')), 'mode' => 'pinjam'];
        });

        if (isset($hasil['error'])) {
            return $hasil['error'];
        }

        $message = $hasil['mode'] === 'booking'
            ? 'Reservasi buku berhasil. Ambil buku paling lambat tanggal '.$tanggalAmbil.'.'
            : 'Peminjaman buku berhasil dicatat.';

        return $this->successResponse($hasil['data'], $message, 201);
    }

    /**
     * Siswa membatalkan reservasi booking yang belum diserahkan petugas.
     * Stok yang sempat dikunci dikembalikan tepat satu kali.
     */
    public function batalkanReservasi(Request $request, Peminjaman $peminjaman): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);
        if (! $anggota || $peminjaman->anggota_id !== $anggota->id) {
            return $this->errorResponse('Reservasi tidak ditemukan.', 404);
        }

        if (! $peminjaman->bisa_batalkan_reservasi) {
            return $this->errorResponse('Reservasi ini tidak bisa dibatalkan.', 400);
        }

        DB::transaction(function () use ($peminjaman): void {
            $locked = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->first();
            if (! $locked || ! $locked->bisa_batalkan_reservasi) {
                return;
            }

            $locked->update(['status_reservasi' => Peminjaman::STATUS_RESERVASI_DIBATALKAN]);
            $locked->buku()->lockForUpdate()->first()?->increment('stok_tersedia');
        });

        return $this->successResponse(
            new PeminjamanResource($peminjaman->fresh()->load('buku')),
            'Reservasi dibatalkan. Stok buku kembali tersedia.'
        );
    }

    /**
     * Memperpanjang peminjaman dengan durasi hari yang dapat ditentukan pengguna.
     */
    public function extend(Request $request, Peminjaman $peminjaman): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);
        if (! $anggota || $peminjaman->anggota_id !== $anggota->id) {
            return $this->errorResponse('Peminjaman tidak ditemukan.', 404);
        }

        if ($peminjaman->status !== Peminjaman::STATUS_DIPINJAM
            || $peminjaman->status_reservasi !== Peminjaman::STATUS_RESERVASI_DIPINJAM) {
            return $this->errorResponse('Perpanjangan hanya bisa diajukan saat buku sedang dipinjam.', 400);
        }

        $requestDays = (int) request()->input('durasi_hari', 1);
        $durasiPerpanjangMax = (int) Pengaturan::get('durasi_perpanjangan', '1');

        if ($requestDays !== $durasiPerpanjangMax) {
            return $this->errorResponse("Perpanjangan hanya boleh {$durasiPerpanjangMax} hari.", 400);
        }

        if ($peminjaman->jumlah_perpanjangan >= 1) {
            return $this->errorResponse('Peminjaman ini sudah pernah diperpanjang. Maksimal 1 kali.', 400);
        }

        if ($peminjaman->tanggal_jatuh_tempo !== null
            && now()->startOfDay()->greaterThan($peminjaman->tanggal_jatuh_tempo)) {
            return $this->errorResponse('Peminjaman sudah melewati jatuh tempo, tidak dapat diperpanjang.', 400);
        }

        $durasiSaatIni = (int) ($peminjaman->durasi_pinjam ?? Pengaturan::get('durasi_peminjaman', '7'));
        $durasiPeminjamanMax = (int) Pengaturan::get('durasi_peminjaman', '7');

        if ($durasiSaatIni + $requestDays > $durasiPeminjamanMax) {
            return $this->errorResponse("Durasi peminjaman sudah {$durasiPeminjamanMax} hari (batas maksimal), tidak dapat diperpanjang.", 400);
        }

        $peminjaman->update([
            'tanggal_jatuh_tempo' => $peminjaman->tanggal_jatuh_tempo->addDays($requestDays),
            'durasi_pinjam' => $durasiSaatIni + $requestDays,
            'jumlah_perpanjangan' => $peminjaman->jumlah_perpanjangan + 1,
        ]);

        return $this->successResponse(
            new PeminjamanResource($peminjaman->fresh()->load('buku')),
            'Peminjaman berhasil diperpanjang.',
        );
    }

    /**
     * Menampilkan detail satu peminjaman.
     */
    public function show(Peminjaman $peminjaman): JsonResponse
    {
        return $this->successResponse(
            new PeminjamanResource($peminjaman->load($this->relations())),
            'Detail peminjaman.'
        );
    }

    /**
     * Upload bukti foto pengembalian oleh siswa (Android).
     * Status peminjaman TIDAK berubah, menunggu konfirmasi admin.
     * Menerima multipart file 'foto_bukti' ATAU JSON base64 string 'foto_bukti' (data URI: data:image/...;base64,...).
     */
    public function uploadBuktiKembali(Request $request, Peminjaman $peminjaman): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);
        if (! $anggota) {
            return $this->errorResponse('Sesi tidak valid. Silakan masuk kembali.', 401);
        }

        // Cek ownership
        if ($peminjaman->anggota_id !== $anggota->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke peminjaman ini.', 403);
        }

        if ($peminjaman->status === 'dikembalikan') {
            return $this->errorResponse('Buku sudah dikembalikan dan dikonfirmasi.', 400);
        }

        if ($peminjaman->booking_menunggu_ambil) {
            return $this->errorResponse('Buku belum diserahkan petugas, belum bisa mengunggah bukti pengembalian.', 400);
        }

        // Validasi fleksibel: multipart file atau JSON base64
        $fotoBuktiBase64 = $request->input('foto_bukti');
        $hasFile = $request->hasFile('foto_bukti');
        $hasBase64 = $fotoBuktiBase64 !== null && is_string($fotoBuktiBase64) && strlen($fotoBuktiBase64) > 0;

        if (! $hasFile && ! $hasBase64) {
            return $this->errorResponse('Foto bukti wajib diunggah (file atau base64).', 422);
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        // Proses foto: prioritas multipart file, fallback base64
        $path = null;
        if ($hasFile) {
            $file = $request->file('foto_bukti');
            $validatedFile = $request->validate([
                'foto_bukti' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
            ]);
            // Hapus foto lama jika ada
            $pengembalian = $peminjaman->pengembalian;
            if ($pengembalian && $pengembalian->foto_bukti) {
                Storage::disk('public')->delete($pengembalian->foto_bukti);
            }
            $path = $file->store('bukti-kembali', 'public');
        } elseif ($hasBase64) {
            // Decode base64 data URI
            if (! preg_match('/^data:image\/(jpeg|png|jpg);base64,/', $fotoBuktiBase64)) {
                return $this->errorResponse('Format base64 tidak valid. Gunakan data:image/jpeg;base64,... atau data:image/png;base64,...', 422);
            }
            $base64Data = substr($fotoBuktiBase64, strpos($fotoBuktiBase64, ',') + 1);
            $decoded = base64_decode($base64Data, true);
            if ($decoded === false) {
                return $this->errorResponse('Data base64 tidak valid.', 422);
            }
            // Validasi ukuran (5MB max)
            if (strlen($decoded) > 5 * 1024 * 1024) {
                return $this->errorResponse('Ukuran foto melebihi 5MB.', 422);
            }
            // Validasi magic bytes (JPEG/PNG)
            $isJpeg = substr($decoded, 0, 3) === "\xFF\xD8\xFF";
            $isPng = substr($decoded, 0, 8) === "\x89PNG\r\n\x1a\n";
            if (! $isJpeg && ! $isPng) {
                return $this->errorResponse('Format gambar tidak didukung. Hanya JPEG/PNG.', 422);
            }
            // Simpan ke disk
            $pengembalian = $peminjaman->pengembalian;
            if ($pengembalian && $pengembalian->foto_bukti) {
                Storage::disk('public')->delete($pengembalian->foto_bukti);
            }
            $ext = $isJpeg ? 'jpg' : 'png';
            $filename = 'bukti_'.$peminjaman->id.'_'.time().'.'.$ext;
            $path = 'bukti-kembali/'.$filename;
            Storage::disk('public')->put($path, $decoded);
        }

        // Update atau create pengembalian
        $pengembalian = $peminjaman->pengembalian;
        if (! $pengembalian) {
            $pengembalian = Pengembalian::create([
                'peminjaman_id' => $peminjaman->id,
                'tanggal_kembali' => now()->toDateString(),
                'foto_bukti' => $path,
                'tipe_kembali' => 'mandiri',
                'catatan' => $validated['catatan'] ?? 'Dikembalikan mandiri oleh siswa di perpustakaan',
                'dikonfirmasi' => false,
            ]);
        } else {
            $pengembalian->update([
                'foto_bukti' => $path,
                'tipe_kembali' => 'mandiri',
                'catatan' => $validated['catatan'] ?? 'Dikembalikan mandiri oleh siswa di perpustakaan',
                'dikonfirmasi' => false,
                'tanggal_konfirmasi' => null,
            ]);
        }

        return $this->successResponse(
            [
                'peminjaman_id' => $peminjaman->id,
                'foto_bukti_url' => $pengembalian->foto_bukti_url,
                'dikonfirmasi' => false,
                'message' => 'Bukti pengembalian berhasil diunggah. Menunggu konfirmasi admin.',
            ],
            'Bukti pengembalian berhasil diunggah. Menunggu konfirmasi admin.'
        );
    }

    /**
     * Batalkan/Edit bukti pengembalian (sebelum dikonfirmasi admin).
     */
    public function batalkanBuktiKembali(Request $request, Peminjaman $peminjaman): JsonResponse
    {
        $anggota = $this->authenticatedStudent($request);
        if (! $anggota) {
            return $this->errorResponse('Sesi tidak valid. Silakan masuk kembali.', 401);
        }

        if ($peminjaman->anggota_id !== $anggota->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke peminjaman ini.', 403);
        }

        $pengembalian = $peminjaman->pengembalian;

        if (! $pengembalian || ! $pengembalian->foto_bukti) {
            return $this->errorResponse('Tidak ada bukti yang bisa dibatalkan.', 400);
        }

        if ($pengembalian->dikonfirmasi) {
            return $this->errorResponse('Bukti sudah dikonfirmasi admin, tidak bisa dibatalkan.', 400);
        }

        Storage::disk('public')->delete($pengembalian->foto_bukti);

        $pengembalian->update([
            'foto_bukti' => null,
            'dikonfirmasi' => false,
            'tanggal_konfirmasi' => null,
        ]);

        return $this->successResponse(
            ['peminjaman_id' => $peminjaman->id],
            'Bukti pengembalian dibatalkan. Anda bisa unggah ulang bukti baru.'
        );
    }

    /**
     * Daftar peminjaman dengan bukti kembalikan menunggu konfirmasi (Admin panel).
     */
    public function buktiPendingKonfirmasi(Request $request): JsonResponse
    {
        $peminjamans = Peminjaman::buktiPendingKonfirmasi()
            ->with($this->relations())
            ->orderBy('id')
            ->paginate($this->perPage($request));

        return $this->paginatedResponse($peminjamans, PeminjamanResource::class, 'Daftar bukti pengembalian menunggu konfirmasi.', $request);
    }

    /**
     * Relasi yang dimuat bersama peminjaman. Relasi `ulasan` opsional:
     * hanya dimuat bila tabelnya sudah ada, supaya daftar peminjaman tetap
     * tampil saat migrasi database produksi tertinggal.
     *
     * @return array<int, string>
     */
    private function relations(): array
    {
        $relations = ['buku.kategori', 'buku.penulis', 'buku.penerbit', 'pengembalian', 'denda'];

        if (Schema::hasTable('ulasan')) {
            $relations[] = 'ulasan';
        }

        return $relations;
    }

    /**
     * Mengembalikan stok dari reservasi booking yang sudah lewat tanggal ambil.
     * Dipanggil secara internal dari store() agar stok tidak diblokir oleh booking kedaluwarsa.
     */
    private function expireOverdueBookings(int $bukuId): void
    {
        Peminjaman::query()
            ->where('buku_id', $bukuId)
            ->whereIn('status_reservasi', [
                Peminjaman::STATUS_RESERVASI_BOOKING,
                Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL,
            ])
            ->whereDate('tanggal_ambil', '<=', today()->subDay())
            ->chunkById(100, function ($bookings) {
                foreach ($bookings as $booking) {
                    DB::transaction(function () use ($booking): void {
                        $locked = Peminjaman::whereKey($booking->id)->lockForUpdate()->first();
                        if (! $locked || ! $locked->booking_menunggu_ambil) {
                            return;
                        }

                        $locked->update(['status_reservasi' => Peminjaman::STATUS_RESERVASI_EXPIRED]);
                        $locked->buku()->lockForUpdate()->first()?->increment('stok_tersedia');
                    });
                }
            });
    }

    /**
     * Hitung jumlah data per halaman (1-100).
     */
    private function perPage(Request $request): int
    {
        $perPage = (int) $request->input('per_page', 10);

        return max(1, min(100, $perPage));
    }
}
