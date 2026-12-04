<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /** @return array{0: Anggota, 1: array<string, string>} */
    private function anggotaWithToken(): array
    {
        $anggota = Anggota::create(['nis' => '20248888', 'nama' => 'Siswa Kebijakan']);
        $token = 'loan-policy-token';
        $anggota->forceFill(['api_token_hash' => hash('sha256', $token)])->save();

        return [$anggota, ['Authorization' => 'Bearer '.$token]];
    }

    private function makeLoan(Anggota $anggota, array $overrides = []): Peminjaman
    {
        return Peminjaman::create(array_merge([
            'anggota_id' => $anggota->id,
            'nama_peminjam' => $anggota->nama,
            'nis' => $anggota->nis,
            'buku_id' => Buku::firstOrFail()->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addDays(3)->toDateString(),
            'status' => Peminjaman::STATUS_DIPINJAM,
            'status_reservasi' => Peminjaman::STATUS_RESERVASI_DIPINJAM,
            'durasi_pinjam' => 3,
            'jumlah_perpanjangan' => 0,
        ], $overrides));
    }

    public function test_perpanjangan_menambah_satu_hari_dan_hanya_sekali(): void
    {
        [$anggota, $headers] = $this->anggotaWithToken();
        $loan = $this->makeLoan($anggota);

        $this->withHeaders($headers)
            ->postJson("/api/v1/peminjaman/{$loan->id}/perpanjang", ['durasi_hari' => 1])
            ->assertOk();

        $loan->refresh();
        $this->assertSame(4, (int) $loan->durasi_pinjam);
        $this->assertSame(1, (int) $loan->jumlah_perpanjangan);

        $this->withHeaders($headers)
            ->postJson("/api/v1/peminjaman/{$loan->id}/perpanjang", ['durasi_hari' => 1])
            ->assertStatus(400);
    }

    public function test_perpanjangan_diblokir_saat_durasi_sudah_tujuh_hari(): void
    {
        [$anggota, $headers] = $this->anggotaWithToken();
        $loan = $this->makeLoan($anggota, ['durasi_pinjam' => 7]);

        $this->withHeaders($headers)
            ->postJson("/api/v1/peminjaman/{$loan->id}/perpanjang", ['durasi_hari' => 1])
            ->assertStatus(400);
    }

    public function test_perpanjangan_diblokir_saat_terlambat(): void
    {
        [$anggota, $headers] = $this->anggotaWithToken();
        $loan = $this->makeLoan($anggota, [
            'tanggal_pinjam' => now()->subDays(5)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDay()->toDateString(),
        ]);

        $this->withHeaders($headers)
            ->postJson("/api/v1/peminjaman/{$loan->id}/perpanjang", ['durasi_hari' => 1])
            ->assertStatus(400);
    }

    public function test_kuota_tiga_buku_aktif_ditegakkan(): void
    {
        [$anggota, $headers] = $this->anggotaWithToken();
        $buku = Buku::firstOrFail();

        for ($i = 0; $i < 3; $i++) {
            $this->makeLoan($anggota, ['buku_id' => $buku->id]);
        }

        $this->withHeaders($headers)
            ->postJson('/api/v1/peminjaman', [
                'nama_peminjam' => $anggota->nama,
                'nis' => $anggota->nis,
                'buku_id' => $buku->id,
                'mode' => 'booking',
                'durasi_hari' => 2,
            ])
            ->assertStatus(400)
            ->assertJsonPath('success', false);
    }

    public function test_siapkan_buku_ditolak_setelah_tanggal_ambil_lewat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$anggota] = $this->anggotaWithToken();
        $loan = $this->makeLoan($anggota, [
            'status_reservasi' => Peminjaman::STATUS_RESERVASI_BOOKING,
            'tanggal_ambil' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.peminjaman.siapkan-buku', $loan->id))
            ->assertRedirect();

        $this->assertSame(Peminjaman::STATUS_RESERVASI_BOOKING, $loan->fresh()->status_reservasi);
    }

    public function test_batalkan_reservasi_bisa_dilakukan_saat_siap_diambil(): void
    {
        [$anggota, $headers] = $this->anggotaWithToken();
        $loan = $this->makeLoan($anggota, [
            'status_reservasi' => Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL,
            'tanggal_ambil' => now()->toDateString(),
        ]);
        $stokAwal = $loan->buku->fresh()->stok_tersedia;

        $this->withHeaders($headers)
            ->postJson("/api/v1/peminjaman/{$loan->id}/batalkan-reservasi")
            ->assertOk();

        $this->assertSame(Peminjaman::STATUS_RESERVASI_DIBATALKAN, $loan->fresh()->status_reservasi);
        $this->assertSame($stokAwal + 1, $loan->buku->fresh()->stok_tersedia);
    }

    public function test_upload_bukti_ditolak_saat_buku_belum_diserahkan(): void
    {
        [$anggota, $headers] = $this->anggotaWithToken();
        $loan = $this->makeLoan($anggota, ['status_reservasi' => Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL]);

        $this->withHeaders($headers)
            ->postJson("/api/v1/peminjaman/{$loan->id}/upload-bukti", [
                'foto_bukti' => 'data:image/png;base64,'.base64_encode("\x89PNG\r\n\x1a\nfake"),
            ])
            ->assertStatus(400);
    }

    public function test_reservasi_siap_diambil_tidak_masuk_filter_hampir_tenggat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$anggota] = $this->anggotaWithToken();
        $this->makeLoan($anggota, [
            'status_reservasi' => Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL,
            'tanggal_jatuh_tempo' => now()->addHours(3)->toDateString(),
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.peminjaman.index', ['status' => 'hampir_tenggat']))
            ->assertOk();

        $this->assertSame(0, $response->viewData('stats')['hampir_tenggat']);
    }
}
