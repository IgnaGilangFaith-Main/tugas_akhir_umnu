<?php

namespace Tests\Feature;

use App\Models\BahasaInggris;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/**
 * Memastikan form edit admin benar-benar dirender dan menandai field
 * yang gagal validasi dengan is-invalid (border merah Bootstrap).
 */
class EditFormErrorStyleTest extends TestCase
{
    private function admin(): User
    {
        Permission::firstOrCreate(['name' => 'admin-user']);
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->givePermissionTo('admin-user');

        return $user;
    }

    private function peserta(): BahasaInggris
    {
        return BahasaInggris::create([
            'nik' => '1234567890123456',
            'nisn' => null,
            'nama' => 'Peserta Uji',
            'tempat_lahir' => 'Kebumen',
            'tanggal_lahir' => '2000-01-15',
            'jk' => 'Laki-laki',
            'alamat' => 'Jl. Uji',
            'kecamatan' => 'Kebumen',
            'kabupaten' => 'Kebumen',
            'kode_pos' => '54311',
            'agama' => 'Islam',
            'status' => 'Bekerja',
            'nama_ibu' => 'Ibu',
            'nama_ayah' => 'Ayah',
            'telepon' => '628123456789',
            'email' => 'peserta@example.com',
            'paket' => json_encode(['ELEMENTARY']),
            'tgl_mulai' => null,
            'tgl_selesai' => null,
        ]);
    }

    public function test_form_edit_memerah_kan_field_yang_gagal_validasi(): void
    {
        $peserta = $this->peserta();

        $response = $this->actingAs($this->admin())
            ->from("/edit_bahasa_inggris/{$peserta->id}")
            ->put("/update-bahasa_inggris/{$peserta->id}", [
                'nik' => '123',              // gagal: size:16
                'nama' => '',                // gagal: required
                'tempat_lahir' => 'Kebumen',
                'tanggal_lahir' => '2000-01-15',
                'jk' => 'Laki-laki',
                'alamat' => 'Jl. Uji',
                'kecamatan' => 'Kebumen',
                'kabupaten' => 'Kebumen',
                'kode_pos' => '54311',
                'agama' => 'Islam',
                'status' => 'Bekerja',
                'nama_ibu' => 'Ibu',
                'nama_ayah' => 'Ayah',
                'telepon' => '628123456789',
                'email' => 'bukan-email',    // gagal: email
                'paket' => ['ELEMENTARY'],
            ]);

        $response->assertSessionHasErrors(['nik', 'nama', 'email']);

        // Ikuti redirect kembali ke form edit: harus 200 dan memerah-kan field.
        $html = $this->actingAs($this->admin())
            ->get("/edit_bahasa_inggris/{$peserta->id}")
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('is-invalid', $html);
        $this->assertStringContainsString('invalid-feedback', $html);
        $this->assertStringContainsString('NIK harus 16 digit angka', $html);
        $this->assertStringContainsString('Nama wajib diisi', $html);
        // nik, nama, email → tiga field ber-border merah.
        $this->assertGreaterThanOrEqual(3, substr_count($html, 'is-invalid'));
    }

    public function test_form_edit_tanpa_error_tidak_memerah_kan_field(): void
    {
        $peserta = $this->peserta();

        $html = $this->actingAs($this->admin())
            ->get("/edit_bahasa_inggris/{$peserta->id}")
            ->assertOk()
            ->getContent();

        // Tidak ada input yang membawa kelas is-invalid (CSS boleh menyebutnya).
        $this->assertStringNotContainsString('form-control is-invalid', $html);
        $this->assertStringContainsString('nikHelp', $html);
        $this->assertStringContainsString('kodePosHelp', $html);
    }

    public function test_form_edit_memakai_placeholder_status_yang_benar(): void
    {
        $peserta = $this->peserta();

        $html = $this->actingAs($this->admin())
            ->get("/edit_bahasa_inggris/{$peserta->id}")
            ->assertOk()
            ->getContent();

        // Select Status harus punya placeholder sendiri, bukan bekas Jenis Kelamin.
        $this->assertStringContainsString('data-placeholder="Pilih Status Pekerjaan"', $html);
        // Jenis Kelamin tetap memakai placeholder-nya sendiri.
        $this->assertSame(1, substr_count($html, 'data-placeholder="Pilih Jenis Kelamin"'));
    }
}
