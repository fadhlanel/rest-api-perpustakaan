<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_can_login_and_read_profile(): void
    {
        Anggota::create(['nis' => '123', 'nama' => 'Siswa', 'kelas' => 'X', 'status' => 'active', 'password' => Hash::make('password123')]);

        $login = $this->postJson('/api/v1/login', ['nis' => '123', 'password' => 'password123'])->assertOk();
        $token = $login->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.siswa.nis', '123');
    }

    public function test_invalid_siswa_login_is_rejected(): void
    {
        $this->postJson('/api/v1/login', ['nis' => 'missing', 'password' => 'password123'])->assertUnauthorized();
    }

    public function test_pending_member_can_login_but_cannot_borrow(): void
    {
        $anggota = Anggota::create([
            'nis' => '456',
            'nama' => 'Pending',
            'kelas' => 'X',
            'status' => 'pending_approval',
            'password' => Hash::make('password123'),
        ]);
        $buku = Buku::factory()->create(['stok_tersedia' => 5]);

        $token = $this->postJson('/api/v1/login', ['nis' => '456', 'password' => 'password123'])
            ->assertOk()
            ->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.siswa.status', 'pending_approval');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/peminjaman', [
                'nama_peminjam' => $anggota->nama,
                'nis' => $anggota->nis,
                'buku_id' => $buku->id,
                'mode' => 'booking',
            ])
            ->assertStatus(403);
    }

    public function test_profile_counts_are_scoped_to_authenticated_member(): void
    {
        $a = Anggota::create(['nis' => '100', 'nama' => 'A', 'kelas' => 'X', 'status' => 'active', 'password' => Hash::make('password123')]);
        $b = Anggota::create(['nis' => '200', 'nama' => 'B', 'kelas' => 'Y', 'status' => 'active', 'password' => Hash::make('password123')]);
        $buku = Buku::factory()->create(['stok_tersedia' => 5]);
        $buku2 = Buku::factory()->create(['stok_tersedia' => 5]);

        Peminjaman::create([
            'anggota_id' => $a->id,
            'nama_peminjam' => $a->nama,
            'nis' => $a->nis,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
            'status' => Peminjaman::STATUS_DIPINJAM,
        ]);
        Peminjaman::create([
            'anggota_id' => $a->id,
            'nama_peminjam' => $a->nama,
            'nis' => $a->nis,
            'buku_id' => $buku2->id,
            'tanggal_pinjam' => now()->subDays(10)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDays(3)->toDateString(),
            'status' => Peminjaman::STATUS_DIKEMBALIKAN,
        ]);

        $tokenA = $this->postJson('/api/v1/login', ['nis' => '100', 'password' => 'password123'])->json('data.token');
        $tokenB = $this->postJson('/api/v1/login', ['nis' => '200', 'password' => 'password123'])->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$tokenA)
            ->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.siswa.buku_dibaca', 1)
            ->assertJsonPath('data.siswa.buku_aktif', 1);

        $this->withHeader('Authorization', 'Bearer '.$tokenB)
            ->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.siswa.buku_dibaca', 0)
            ->assertJsonPath('data.siswa.buku_aktif', 0);
    }
}
