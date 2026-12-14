<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_available(): void
    {
        $this->get('http://admin.ourlibrary.my.id/admin/login')->assertOk();
    }

    public function test_public_announcements_route_is_registered(): void
    {
        $route = app('router')->getRoutes()->match(Request::create('/api/v1/pengumuman', 'GET'));

        $this->assertSame('App\\Http\\Controllers\\Api\\PengumumanController@index', $route->getActionName());
    }

    public function test_public_config_endpoint_returns_settings(): void
    {
        $response = $this->getJson('/api/v1/config');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_perpustakaan', 'OurLibrary')
            ->assertJsonPath('data.status_layanan', 'aktif')
            ->assertJsonPath('data.whatsapp_nomor', '081234567890');
    }

    public function test_admin_can_access_and_update_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.pengaturan.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Sistem Perpustakaan');

        $response = $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), [
                'nama_perpustakaan' => 'Perpustakaan SMK 1',
                'nama_sekolah' => 'SMK Negeri 6 Jember',
                'durasi_peminjaman' => 5,
                'batas_buku' => 4,
                'durasi_perpanjangan' => 1,
                'status_layanan' => 'aktif',
                'whatsapp_nomor' => '628123456789',
                'whatsapp_template' => 'Halo {nama} {nis} {kelas}',
                'tarif_denda_per_hari' => 2000,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pengaturan', [
            'kunci' => 'nama_perpustakaan',
            'nilai' => 'Perpustakaan SMK 1',
        ]);
    }

    public function test_check_nis_finds_pending_member_by_temp_nis(): void
    {
        Anggota::create([
            'nis' => null,
            'temp_nis' => '20241013',
            'nama' => 'Reza Maulana',
            'kelas' => 'X RPL 1',
            'status' => 'pending_approval',
        ]);

        $this->getJson('/api/v1/register/check-nis?nis=20241013')
            ->assertOk()
            ->assertJsonPath('data.nama', 'Reza Maulana')
            ->assertJsonPath('data.kelas', 'X RPL 1');
    }

    public function test_admin_can_store_master_data_via_json_inline(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.master.store', 'kategori'), [
                'nama' => 'Teknologi Informasi',
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama', 'Teknologi Informasi');

        $this->assertDatabaseHas('kategori', [
            'nama' => 'Teknologi Informasi',
        ]);
    }

    public function test_admin_can_open_member_create_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.anggota.create'))
            ->assertOk()
            ->assertSee('Tambah Siswa / Anggota');

        $this->actingAs($admin)
            ->get(route('admin.anggota.index'))
            ->assertOk()
            ->assertSee('Tambah Siswa / Anggota');
    }

    public function test_deleting_member_invalidates_its_api_token(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anggota = Anggota::create([
            'nis' => '999',
            'nama' => 'Siswa Hapus',
            'kelas' => 'X',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $token = $this->postJson('/api/v1/login', ['nis' => '999', 'password' => 'password123'])
            ->assertOk()
            ->json('data.token');

        $this->actingAs($admin)
            ->delete(route('admin.anggota.destroy', $anggota))
            ->assertRedirect();

        $this->assertDatabaseMissing('anggota', ['id' => $anggota->id]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/profile')
            ->assertUnauthorized();
    }
}
