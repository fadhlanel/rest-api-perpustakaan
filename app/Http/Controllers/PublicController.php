<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use App\Models\Pengumuman;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Tampilkan dashboard katalog publik.
     */
    public function index(Request $request): View
    {
        $settings = [];
        foreach (Pengaturan::DEFAULTS as $key => $default) {
            $settings[$key] = Pengaturan::get($key, $default);
        }

        $popularBooks = Buku::query()
            ->with(['kategori', 'penulis', 'penerbit'])
            ->withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $latestBooks = Buku::query()
            ->with(['kategori', 'penulis', 'penerbit'])
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $featuredBooks = $popularBooks
            ->merge($latestBooks)
            ->unique('id')
            ->take(6)
            ->map(fn (Buku $buku): array => $this->bukuPayload($buku))
            ->values();

        $categories = Kategori::query()->orderBy('nama')->get(['id', 'nama']);

        $pengumuman = Pengumuman::query()
            ->where('aktif', true)
            ->orderByDesc('diterbitkan_pada')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(function (Pengumuman $item): array {
                $tanggal = $item->diterbitkan_pada ?? $item->created_at;

                return [
                    'judul' => $item->judul,
                    'isi' => $item->isi,
                    'tanggal' => $tanggal?->locale('id')->translatedFormat('j F Y') ?? '-',
                    'datetime' => $tanggal?->toDateString() ?? '',
                ];
            });

        $stats = [
            'total_judul' => Buku::query()->count(),
            'total_anggota' => Anggota::query()->where('status', 'active')->count(),
            'peminjaman_bulan_ini' => Peminjaman::query()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        $apk = $this->apkInfo();

        return view('welcome', compact(
            'settings',
            'featuredBooks',
            'categories',
            'pengumuman',
            'stats',
            'apk',
        ));
    }

    /**
     * Pencarian katalog untuk permintaan AJAX.
     */
    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $kategoriId = $request->integer('kategori');
        $tab = (string) $request->query('tab', 'all');
        $perPage = min(max($request->integer('per_page', 12), 1), 50);

        $base = Buku::query()->with(['kategori', 'penulis', 'penerbit']);

        if ($query !== '') {
            $base->where(function ($subQuery) use ($query): void {
                $subQuery->where('judul', 'like', '%'.$query.'%')
                    ->orWhere('isbn', 'like', '%'.$query.'%')
                    ->orWhereHas('penulis', fn ($penulisQuery) => $penulisQuery->where('nama', 'like', '%'.$query.'%'))
                    ->orWhereHas('penerbit', fn ($penerbitQuery) => $penerbitQuery->where('nama', 'like', '%'.$query.'%'))
                    ->orWhereHas('kategori', fn ($kategoriQuery) => $kategoriQuery->where('nama', 'like', '%'.$query.'%'));
            });
        }

        if ($kategoriId > 0) {
            $base->where('kategori_id', $kategoriId);
        }

        if ($tab === 'popular') {
            $base->withCount('peminjaman')
                ->orderByDesc('peminjaman_count')
                ->orderByDesc('id');
        } else {
            $base->orderByDesc('id');
        }

        $bukus = $base->paginate($perPage);

        return response()->json([
            'data' => collect($bukus->items())
                ->map(fn (Buku $buku): array => $this->bukuPayload($buku))
                ->values(),
            'total' => $bukus->total(),
            'current_page' => $bukus->currentPage(),
            'last_page' => $bukus->lastPage(),
        ]);
    }

    /**
     * Detail buku untuk modal di halaman publik.
     */
    public function showBook(Buku $buku): JsonResponse
    {
        $buku->load(['kategori', 'penulis', 'penerbit', 'tags']);

        return response()->json($this->bukuPayload($buku, true));
    }

    /**
     * Data buku yang aman ditampilkan ke publik.
     *
     * @return array<string, mixed>
     */
    private function bukuPayload(Buku $buku, bool $detail = false): array
    {
        $payload = [
            'id' => $buku->id,
            'judul' => $buku->judul,
            'penulis' => $buku->penulis?->nama ?? '-',
            'penerbit' => $buku->penerbit?->nama ?? '-',
            'kategori' => $buku->kategori?->nama ?? '-',
            'kategori_id' => $buku->kategori_id,
            'isbn' => $buku->isbn ?: '-',
            'tahun_terbit' => $buku->tahun_terbit,
            'stok' => (int) $buku->stok,
            'stok_tersedia' => (int) $buku->stok_tersedia,
            'sampul' => $buku->sampul
                ? route('v1.buku.sampul', ['buku' => $buku->id])
                : null,
        ];

        if ($detail) {
            $payload['deskripsi'] = $buku->ringkasan ?: $buku->sinopsis ?: $buku->deskripsi ?: '';
            $payload['tags'] = $buku->tags->pluck('nama')->values();
        }

        return $payload;
    }

    /**
     * Informasi berkas APK yang tersedia untuk diunduh.
     *
     * @return array<string, mixed>
     */
    private function apkInfo(): array
    {
        $configuredUrl = trim(Pengaturan::get('apk_url', ''));

        if ($configuredUrl !== '') {
            return [
                'url' => $configuredUrl,
                'name' => basename(parse_url($configuredUrl, PHP_URL_PATH) ?: 'OurLibrary-release.apk'),
                'size' => '-',
                'version' => Pengaturan::get('apk_version', '-'),
                'released' => null,
                'minimum' => 'Android 8.0 (Oreo)',
            ];
        }

        $candidates = [
            'pustaka-digital-release.apk',
            'OurLibrary-release.apk',
            'OurLibrary-v2.4.1-release.apk',
        ];

        foreach ($candidates as $fileName) {
            $path = public_path('downloads/'.$fileName);

            if (is_file($path)) {
                $bytes = filesize($path);

                return [
                    'url' => asset('downloads/'.$fileName),
                    'name' => $fileName,
                    'size' => $bytes !== false
                        ? number_format($bytes / 1048576, 1, ',', '.').' MB'
                        : '-',
                    'version' => Pengaturan::get('apk_version', '2.4.1'),
                    'released' => Carbon::createFromTimestamp((int) filemtime($path))->locale('id')->translatedFormat('j F Y'),
                    'minimum' => 'Android 8.0 (Oreo)',
                ];
            }
        }

        return [
            'url' => null,
            'name' => 'OurLibrary-release.apk',
            'size' => '-',
            'version' => Pengaturan::get('apk_version', '2.4.1'),
            'released' => null,
            'minimum' => 'Android 8.0 (Oreo)',
        ];
    }
}
