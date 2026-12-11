<?php

namespace Tests\Feature;

use App\Mail\OtpVerificationMail;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminAnggotaManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_open_member_edit_form(): void
    {
        $anggota = Anggota::create([
            'nis' => '1001',
            'nama' => 'Siswa Edit',
            'kelas' => 'X RPL 1',
            'email' => 'siswa@example.com',
            'password' => Hash::make('password123'),
            'status' => 'active',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.anggota.edit', $anggota))
            ->assertOk()
            ->assertSee('Edit Siswa / Anggota')
            ->assertSee('Siswa Edit')
            ->assertSee('siswa@example.com');
    }

    public function test_admin_can_update_member_data(): void
    {
        $anggota = Anggota::create([
            'nis' => '1001',
            'nama' => 'Siswa Lama',
            'kelas' => 'X RPL 1',
            'email' => 'lama@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.anggota.update', $anggota), [
                'nis' => '1002',
                'nama' => 'Siswa Baru',
                'kelas' => 'XI RPL 2',
                'email' => 'baru@example.com',
                'telepon' => '08123456789',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('anggota', [
            'id' => $anggota->id,
            'nis' => '1002',
            'nama' => 'Siswa Baru',
            'kelas' => 'XI RPL 2',
            'email' => 'baru@example.com',
            'telepon' => '08123456789',
        ]);

        // Mengubah email menghapus status verifikasi agar reset password diamankan.
        $this->assertNull($anggota->fresh()->email_verified_at);
    }

    public function test_admin_can_filter_members_by_class(): void
    {
        Anggota::create(['nis' => '2001', 'nama' => 'Siswa Kelas Satu', 'kelas' => 'X RPL 1', 'status' => 'active']);
        Anggota::create(['nis' => '2002', 'nama' => 'Siswa Kelas Dua', 'kelas' => 'XI TKJ 2', 'status' => 'active']);

        $this->actingAs($this->admin())
            ->get(route('admin.anggota.index', ['kelas' => 'X RPL 1']))
            ->assertOk()
            ->assertSee('Siswa Kelas Satu')
            ->assertDontSee('Siswa Kelas Dua');
    }

    public function test_admin_can_block_and_unblock_member(): void
    {
        $anggota = Anggota::create([
            'nis' => '3001',
            'nama' => 'Siswa Blokir',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'status' => 'active',
            'api_token_hash' => hash('sha256', 'token-lama'),
        ]);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.anggota.block', $anggota))
            ->assertRedirect();

        $this->assertDatabaseHas('anggota', [
            'id' => $anggota->id,
            'status' => 'blocked',
            'api_token_hash' => null,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.anggota.unblock', $anggota))
            ->assertRedirect();

        $this->assertDatabaseHas('anggota', [
            'id' => $anggota->id,
            'status' => 'active',
        ]);
    }

    public function test_unblock_restores_pending_approval_status(): void
    {
        $anggota = Anggota::create([
            'nis' => null,
            'temp_nis' => '3101',
            'nama' => 'Pendaftar Ditolak',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'status' => 'blocked',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.anggota.unblock', $anggota))
            ->assertRedirect();

        $this->assertDatabaseHas('anggota', [
            'id' => $anggota->id,
            'status' => 'pending_approval',
        ]);
    }

    public function test_bulk_preview_flags_invalid_rows(): void
    {
        Anggota::create(['nis' => '4001', 'nama' => 'Sudah Ada', 'status' => 'active']);

        $csv = "Nama,NIS,Kelas\n"
            ."Siswa Valid,4002,X RPL 1\n"
            ."Siswa Duplikat,4001,X RPL 1\n"
            .",4003,X RPL 1\n";

        $file = UploadedFile::fake()->createWithContent('anggota.csv', $csv);

        $this->actingAs($this->admin())
            ->post(route('admin.anggota.bulk.preview'), ['file' => $file])
            ->assertOk()
            ->assertSee('Siswa Valid')
            ->assertSee('NIS sudah terdaftar')
            ->assertSee('Nama kosong');
    }

    public function test_bulk_store_creates_pending_pre_registered_members(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.anggota.bulk.store'), [
                'selected' => ['0'],
                'rows' => [
                    ['nama' => 'Bulk Satu', 'nis' => '5001', 'kelas' => 'XII RPL 1'],
                ],
            ])
            ->assertRedirect(route('admin.anggota.index'));

        $this->assertDatabaseHas('anggota', [
            'nis' => '5001',
            'nama' => 'Bulk Satu',
            'kelas' => 'XII RPL 1',
            'status' => 'pending',
            'pre_registered' => true,
        ]);
    }

    public function test_bulk_added_member_activates_after_claiming_nis_and_verifying_email(): void
    {
        Mail::fake();

        $placeholder = Anggota::create([
            'nis' => '6001',
            'nama' => 'Nama Dari Admin',
            'kelas' => 'XII RPL 1',
            'status' => 'pending',
            'pre_registered' => true,
        ]);

        $response = $this->postJson('/api/v1/register', [
            'nama' => 'Nama Siswa',
            'nis' => '6001',
            'email' => 'siswa6001@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertOk();

        $token = $response->json('data.registration_token');
        $otp = Mail::sent(OtpVerificationMail::class)->first()->otp;

        $this->postJson('/api/v1/register/verify', [
            'registration_token' => $token,
            'otp' => $otp,
        ])->assertOk()
            ->assertJsonPath('data.status', 'active');

        $claimed = $placeholder->fresh();

        $this->assertSame('active', $claimed->status);
        $this->assertSame('siswa6001@gmail.com', $claimed->email);
        $this->assertSame('Nama Dari Admin', $claimed->nama);
        $this->assertNotNull($claimed->email_verified_at);
        $this->assertSame('XII RPL 1', $claimed->kelas);
    }
}
