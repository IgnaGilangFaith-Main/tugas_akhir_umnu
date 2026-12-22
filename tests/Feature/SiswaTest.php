<?php

namespace Tests\Feature;

use App\Models\BahasaInggris;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SiswaTest extends TestCase
{
    private function dataSiswa(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Siswa Uji', 'email' => 'siswa@example.com', 'password' => 'password123',
            'password_confirmation' => 'password123', 'nik' => '1234567890123456', 'nisn' => '1234567890',
            'tempat_lahir' => 'Kebumen', 'tanggal_lahir' => '2000-01-15', 'jk' => 'Laki-laki',
            'alamat' => 'Jl. Uji', 'kecamatan' => 'Kebumen', 'kabupaten' => 'Kebumen', 'kode_pos' => '54311',
            'agama' => 'Islam', 'status' => 'Pelajar/Mahasiswa', 'nama_ibu' => 'Ibu Uji',
            'nama_ayah' => 'Ayah Uji', 'telepon' => '628123456789',
        ], $overrides);
    }

    public function test_siswa_bisa_daftar_dan_profil_langsung_terverifikasi(): void
    {
        $this->post('/siswa/daftar', $this->dataSiswa())->assertRedirect('/siswa/profil');

        $this->assertAuthenticatedAs(Siswa::whereEmail('siswa@example.com')->first(), 'siswa');
        $this->assertDatabaseHas('siswas', [
            'email' => 'siswa@example.com', 'nik' => '1234567890123456',
        ]);
        $this->assertNotNull(Siswa::whereEmail('siswa@example.com')->first()->email_verified_at);
        $this->assertTrue(Hash::check('password123', Siswa::whereEmail('siswa@example.com')->first()->password));
    }

    public function test_profil_siswa_mengisi_form_kursus_dan_riwayat_cocokkan_nik(): void
    {
        $user = Siswa::create(collect($this->dataSiswa([
            'email_verified_at' => now(), 'password' => bcrypt('password123'),
        ]))->except('password_confirmation')->all());
        BahasaInggris::create([
            'nik' => $user->nik, 'nama' => $user->name, 'tempat_lahir' => 'Kebumen', 'tanggal_lahir' => '2000-01-15',
            'jk' => 'Laki-laki', 'alamat' => 'Jl. Uji', 'kecamatan' => 'Kebumen', 'kabupaten' => 'Kebumen',
            'kode_pos' => '54311', 'agama' => 'Islam', 'status' => 'Pelajar/Mahasiswa', 'nama_ibu' => 'Ibu',
            'nama_ayah' => 'Ayah', 'telepon' => '628123456789', 'email' => $user->email, 'paket' => '["ELEMENTARY"]',
        ]);

        $this->actingAs($user, 'siswa')->get('/daftar_bahasa_inggris')->assertOk()
            ->assertSee('value="1234567890123456"', false)->assertSee('value="Siswa Uji"', false);
        $this->actingAs($user, 'siswa')->get('/siswa/riwayat')->assertOk()->assertSee('Bahasa Inggris')->assertSee('ELEMENTARY');
    }

    public function test_riwayat_dan_form_kursus_tidak_bisa_diakses_tanpa_login(): void
    {
        $this->get('/siswa/riwayat')->assertRedirect('/siswa/login');
        $this->get('/daftar_bahasa_inggris')->assertRedirect('/siswa/login');
        $this->post('/tambah-bahasa_inggris', [])->assertRedirect('/siswa/login');
    }
}