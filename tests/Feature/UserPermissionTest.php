<?php

namespace Tests\Feature;

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UserPermissionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Permission::create(['name' => 'admin-user']);
    }

    private function user(string $email): User
    {
        return User::factory()->create(['email' => $email, 'email_verified_at' => now()]);
    }

    public function test_user_biasa_tidak_bisa_mengangkat_dirinya_jadi_admin(): void
    {
        $attacker = $this->user('attacker@example.com');

        $this->actingAs($attacker)
            ->put("/user/{$attacker->id}/update", [
                'name' => 'Attacker',
                'email' => 'attacker@example.com',
                'permission' => ['admin-user'],
            ])
            ->assertRedirect('/user');

        $this->assertFalse($attacker->fresh()->can('admin-user'));
        $this->assertTrue($attacker->fresh()->name === 'Attacker');
    }

    public function test_user_biasa_tidak_bisa_mengubah_user_lain(): void
    {
        $attacker = $this->user('attacker@example.com');
        $victim = $this->user('victim@example.com');

        $this->actingAs($attacker)
            ->put("/user/{$victim->id}/update", [
                'name' => 'Hacked',
                'email' => 'victim@example.com',
                'permission' => ['admin-user'],
            ])
            ->assertForbidden();

        $this->assertFalse($victim->fresh()->can('admin-user'));
        $this->assertNotSame('Hacked', $victim->fresh()->name);
    }

    public function test_permission_tidak_dikenal_ditolak(): void
    {
        $admin = $this->user('admin@example.com');
        $admin->givePermissionTo('admin-user');
        $target = $this->user('target@example.com');

        $this->actingAs($admin)
            ->put("/user/{$target->id}/update", [
                'name' => 'Target',
                'email' => 'target@example.com',
                'permission' => ['tidak-ada'],
            ])
            ->assertSessionHasErrors('permission.0');

        $this->assertFalse($target->fresh()->can('admin-user'));
    }

    public function test_admin_bisa_memberi_permission_ke_user_lain(): void
    {
        $admin = $this->user('admin@example.com');
        $admin->givePermissionTo('admin-user');
        $target = $this->user('target@example.com');

        $this->actingAs($admin)
            ->put("/user/{$target->id}/update", [
                'name' => 'Target',
                'email' => 'target@example.com',
                'permission' => ['admin-user'],
            ])
            ->assertRedirect('/user');

        $this->assertTrue($target->fresh()->can('admin-user'));
    }

    public function test_user_biasa_tidak_bisa_melihat_halaman_hapus_user_lain(): void
    {
        $attacker = $this->user('attacker@example.com');
        $victim = $this->user('victim@example.com');

        $this->actingAs($attacker)
            ->get("/user/{$victim->id}/delete")
            ->assertForbidden();
    }

    public function test_user_biasa_tidak_bisa_menghapus_dirinya(): void
    {
        $user = $this->user('user@example.com');

        $this->actingAs($user)
            ->get("/user/{$user->id}/delete")
            ->assertForbidden();

        $this->actingAs($user)
            ->delete("/user/{$user->id}/destroy")
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_admin_tidak_bisa_menghapus_dirinya(): void
    {
        $admin = $this->user('admin@example.com');
        $admin->givePermissionTo('admin-user');

        $this->actingAs($admin)
            ->delete("/user/{$admin->id}/destroy")
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_bisa_mengekspor_dan_header_keamanan_ikut(): void
    {
        $admin = $this->user('admin@example.com');
        $admin->givePermissionTo('admin-user');

        $response = $this->actingAs($admin)
            ->post('/data_bahasa_inggris/export', [
                'tgl_awal' => now()->startOfMonth()->toDateString(),
                'tgl_akhir' => now()->toDateString(),
            ]);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_user_biasa_tidak_bisa_mengakses_data_pendaftar_atau_ekspor(): void
    {
        $user = $this->user('user@example.com');

        $this->actingAs($user)->get('/data_bahasa_inggris')->assertForbidden();
        $this->actingAs($user)->post('/data_bahasa_inggris/export')->assertForbidden();
        $this->actingAs($user)->get('/sertifikat/bahasa-inggris')->assertForbidden();
        $this->actingAs($user)->get('/data_bahasa_inggris/terhapus')->assertForbidden();
    }

    public function test_pendaftaran_kursus_memerlukan_login(): void
    {
        $this->get('/daftar_bahasa_inggris')->assertRedirect('/siswa/login');
    }

    public function test_admin_tidak_bisa_mencabut_permission_dirinya_sendiri(): void
    {
        $admin = $this->user('admin@example.com');
        $admin->givePermissionTo('admin-user');

        $this->actingAs($admin)
            ->put("/user/{$admin->id}/update", [
                'name' => 'Admin',
                'email' => 'admin@example.com',
            ])
            ->assertRedirect('/user');

        $this->assertTrue($admin->fresh()->can('admin-user'));
    }
}
