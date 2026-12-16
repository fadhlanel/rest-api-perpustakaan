<?php

namespace Tests\Feature;

use App\Models\Buku;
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
            ->assertSee('Website masih dalam tahap pengembangan')
            ->assertSee('Laskar Pelangi')
            ->assertSee('pustaka-digital-release.apk')
            ->assertSee('Pertanyaan yang sering diajukan')
            ->assertSee('Unduh APK');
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
}
