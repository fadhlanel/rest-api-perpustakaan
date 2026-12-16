<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Penerbit;
use App\Models\Penulis;
use App\Models\Ulasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_page_shows_book_and_apk_section(): void
    {
        $buku = Buku::factory()->create([
            'judul' => 'Laskar Pelangi',
            'stok' => 4,
            'stok_tersedia' => 3,
        ]);

        $this->get('https://ourlibrary.my.id/')
            ->assertOk()
            ->assertSee('Jelajahi koleksi buku perpustakaan')
            ->assertSee('Laskar Pelangi')
            ->assertSee('pustaka-digital-release.apk')
            ->assertSee('Pertanyaan yang sering diajukan')
            ->assertSee('Unduh APK')
            ->assertSee(route('public.book.show', $buku, false), false);
    }

    public function test_public_catalog_initial_tab_shows_twelve_books(): void
    {
        for ($nomor = 1; $nomor <= 12; $nomor++) {
            Buku::factory()->create(['judul' => 'Koleksi Nomor '.$nomor]);
        }

        $response = $this->get('https://ourlibrary.my.id/')
            ->assertOk()
            ->assertSee('Semua (12)')
            ->assertSee('Menampilkan 12 buku pilihan.');

        for ($nomor = 1; $nomor <= 12; $nomor++) {
            $response->assertSee('Koleksi Nomor '.$nomor);
        }
    }

    public function test_public_catalog_search_returns_matching_books(): void
    {
        Buku::factory()->create(['judul' => 'Fisika Dasar SMA']);
        Buku::factory()->create(['judul' => 'Sejarah Indonesia']);

        $this->getJson(route('public.search', ['q' => 'Fisika']))
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.judul', 'Fisika Dasar SMA');
    }

    public function test_public_book_detail_returns_synopsis_and_tags(): void
    {
        $buku = Buku::factory()->create([
            'judul' => 'Matematika XI',
            'ringkasan' => 'Buku pelajaran matematika kelas XI.',
        ]);

        $this->getJson(route('public.book.show', $buku))
            ->assertOk()
            ->assertJsonPath('judul', 'Matematika XI')
            ->assertJsonPath('deskripsi', 'Buku pelajaran matematika kelas XI.');
    }

    public function test_public_book_detail_page_renders_information_reviews_and_related_books(): void
    {
        $kategori = Kategori::factory()->create(['nama' => 'Fiksi & Sastra']);
        $penulis = Penulis::factory()->create(['nama' => 'Andrea Hirata']);
        $penerbit = Penerbit::factory()->create(['nama' => 'Bentang Pustaka']);

        $buku = Buku::factory()->create([
            'judul' => 'Laskar Pelangi',
            'sinopsis' => 'Kisah sepuluh anak dari keluarga sederhana di Pulau Belitung.',
            'isbn' => '978-979-3062-79-2',
            'tahun_terbit' => 2005,
            'stok' => 4,
            'stok_tersedia' => 3,
            'kategori_id' => $kategori->id,
            'penulis_id' => $penulis->id,
            'penerbit_id' => $penerbit->id,
        ]);

        Buku::factory()->create([
            'judul' => 'Bumi Manusia',
            'kategori_id' => $kategori->id,
        ]);

        $anggota = Anggota::create([
            'nis' => '1234567890',
            'nama' => 'Nadia Putri',
            'kelas' => 'XI IPA 2',
        ]);

        $peminjaman = Peminjaman::create([
            'nama_peminjam' => $anggota->nama,
            'nis' => $anggota->nis,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->subDays(20)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDays(13)->toDateString(),
            'status' => Peminjaman::STATUS_DIKEMBALIKAN,
        ]);

        Ulasan::create([
            'peminjaman_id' => $peminjaman->id,
            'buku_id' => $buku->id,
            'anggota_id' => $anggota->id,
            'nis' => $anggota->nis,
            'rating' => 5,
            'komentar' => 'Ceritanya sangat menyentuh dan memotivasi untuk terus belajar.',
        ]);

        $this->get('/buku/'.$buku->id)
            ->assertOk()
            ->assertSee('Detail Buku: Laskar Pelangi')
            ->assertSee('Fiksi &amp; Sastra', false)
            ->assertSee('Oleh Andrea Hirata')
            ->assertSee('Kisah sepuluh anak dari keluarga sederhana di Pulau Belitung.')
            ->assertSee('Bentang Pustaka')
            ->assertSee('978-979-3062-79-2')
            ->assertSee('Stok: 3 dari 4 buku')
            ->assertSee('Tersedia')
            ->assertSee('Nadia Putri')
            ->assertSee('Kelas XI IPA 2')
            ->assertSee('Ceritanya sangat menyentuh dan memotivasi untuk terus belajar.')
            ->assertSee('Bumi Manusia')
            ->assertDontSee('1234567890');
    }

    public function test_public_book_detail_page_shows_empty_state_without_reviews_or_related_books(): void
    {
        $buku = Buku::factory()->create([
            'judul' => 'Matematika XI',
            'stok' => 2,
            'stok_tersedia' => 0,
        ]);

        $this->get('/buku/'.$buku->id)
            ->assertOk()
            ->assertSee('Matematika XI')
            ->assertSee('Dipinjam')
            ->assertSee('Belum ada ulasan anggota sekolah')
            ->assertSee('Belum ada ulasan pembaca')
            ->assertDontSee('Koleksi lain yang mungkin Anda cari');
    }
}
