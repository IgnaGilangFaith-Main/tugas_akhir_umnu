<?php

namespace Tests\Feature;

use App\Models\BahasaInggris;
use App\Models\SertifikatBahasaInggris;
use App\Models\Siswa;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/**
 * Memastikan setiap form (pendaftaran, edit admin, sertifikat tambah/edit,
 * user, login) menandai field yang gagal validasi dengan is-invalid
 * sehingga kolomnya berwarna merah.
 *
 * Catatan: @error adalah direktif Blade, jadi tidak muncul sebagai teks di
 * HTML. Yang diperiksa adalah efeknya — kelas is-invalid pada input.
 */
class SemuaFormErrorStyleTest extends TestCase
{
    private function admin(): User
    {
        $permission = Permission::firstOrCreate(['name' => 'admin-user', 'guard_name' => 'web']);
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->givePermissionTo($permission);

        return $user;
    }

    private function siswa(): Siswa
    {
        static $number = 0;
        $number++;

        return Siswa::create([
            'name' => 'Siswa', 'email' => "siswa{$number}@example.com", 'password' => bcrypt('password123'),
            'email_verified_at' => now(), 'nik' => str_pad((string) $number, 16, '0', STR_PAD_LEFT),
            'tempat_lahir' => 'Kebumen', 'tanggal_lahir' => '2000-01-15', 'jk' => 'Laki-laki',
            'alamat' => 'Alamat', 'kecamatan' => 'Kebumen', 'kabupaten' => 'Kebumen', 'kode_pos' => '54311',
            'agama' => 'Islam', 'status' => 'Bekerja', 'nama_ibu' => 'Ibu', 'nama_ayah' => 'Ayah',
            'telepon' => '628123456789',
        ]);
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

    private function sertifikat(BahasaInggris $peserta): SertifikatBahasaInggris
    {
        return SertifikatBahasaInggris::create([
            'no_sertifikat' => 'UJI-001',
            'nama' => $peserta->nama,
            'tempat_lahir' => $peserta->tempat_lahir,
            'tanggal_lahir' => $peserta->tanggal_lahir,
            'nis' => '9001',
            'program' => 'ELEMENTARY',
            'tgl_mulai' => '2025-01-01',
            'tgl_selesai' => '2025-06-01',
            'mapel1' => 'Grammar',
            'nilai1' => '90',
        ]);
    }

    public function test_form_pendaftaran_publik_memerah_kan_field(): void
    {
        $this->actingAs($this->siswa(), 'siswa')->from('/daftar_bahasa_inggris')
            ->post('/tambah-bahasa_inggris', [])
            ->assertSessionHasErrors([
                'nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'jk', 'alamat',
                'kecamatan', 'kabupaten', 'kode_pos', 'agama', 'status',
                'nama_ibu', 'nama_ayah', 'telepon', 'email', 'paket',
            ]);

        $html = $this->actingAs($this->siswa(), 'siswa')->get('/daftar_bahasa_inggris')->assertOk()->getContent();

        $this->assertStringContainsString('is-invalid', $html);
        $this->assertStringContainsString('invalid-feedback', $html);
        // 15 field wajib (paket memakai text-danger, bukan is-invalid).
        $this->assertGreaterThanOrEqual(15, substr_count($html, 'is-invalid'));
    }

    public function test_form_edit_admin_memerah_kan_field(): void
    {
        $peserta = $this->peserta();

        $this->actingAs($this->admin())
            ->from("/edit_bahasa_inggris/{$peserta->id}")
            ->put("/update-bahasa_inggris/{$peserta->id}", [
                'nik' => '123',
                'nama' => '',
                'tempat_lahir' => '',
                'tanggal_lahir' => '',
                'jk' => '',
                'alamat' => '',
                'kecamatan' => '',
                'kabupaten' => '',
                'kode_pos' => '1',
                'agama' => '',
                'status' => '',
                'nama_ibu' => '',
                'nama_ayah' => '',
                'telepon' => '',
                'email' => 'bukan-email',
                'paket' => [],
            ])
            ->assertSessionHasErrors(['nik', 'nama', 'kode_pos', 'email', 'paket']);

        $html = $this->actingAs($this->admin())
            ->get("/edit_bahasa_inggris/{$peserta->id}")
            ->assertOk()
            ->getContent();

        $this->assertGreaterThanOrEqual(15, substr_count($html, 'is-invalid'));
    }

    public function test_form_tambah_sertifikat_memerah_kan_field(): void
    {
        $peserta = $this->peserta();

        $this->actingAs($this->admin())
            ->from("/sertifikat/tambah/bahasa-inggris/{$peserta->id}")
            ->post('/tambah-sertifikat/bahasa-inggris', [])
            ->assertSessionHasErrors(['no_sertifikat', 'nis', 'program', 'tgl_mulai', 'tgl_selesai', 'mapel1', 'nilai1']);

        $html = $this->actingAs($this->admin())
            ->get("/sertifikat/tambah/bahasa-inggris/{$peserta->id}")
            ->assertOk()
            ->getContent();

        $this->assertGreaterThanOrEqual(7, substr_count($html, 'is-invalid'));
        $this->assertStringContainsString('input.is-invalid', $html);
    }

    public function test_form_edit_sertifikat_memerah_kan_field(): void
    {
        $peserta = $this->peserta();
        $sertifikat = $this->sertifikat($peserta);

        $this->actingAs($this->admin())
            ->from("/sertifikat/bahasa-inggris/edit/{$sertifikat->id}")
            ->put("/edit-sertifikat/bahasa-inggris/{$sertifikat->id}", [])
            ->assertSessionHasErrors(['no_sertifikat', 'nis', 'program', 'tgl_mulai', 'tgl_selesai', 'mapel1', 'nilai1']);

        $html = $this->actingAs($this->admin())
            ->get("/sertifikat/bahasa-inggris/edit/{$sertifikat->id}")
            ->assertOk()
            ->getContent();

        $this->assertGreaterThanOrEqual(7, substr_count($html, 'is-invalid'));
    }

    public function test_form_tambah_user_memerah_kan_konfirmasi_password(): void
    {
        $this->actingAs($this->admin())
            ->from('/user/create')
            ->post('/user/store', [
                'name' => 'User Uji',
                'email' => 'user-uji@example.com',
                'password' => 'rahasia123',
            ])
            ->assertSessionHasErrors(['password_confirmation']);

        $html = $this->actingAs($this->admin())
            ->get('/user/create')
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('is-invalid', $html);
    }

    public function test_css_error_menang_atas_style_fokus_hijau(): void
    {
        // Form pendaftaran: layout.main punya aturan form-control:focus hijau (teal),
        // jadi harus ada override .is-invalid agar border tetap merah saat fokus.
        $pendaftaran = $this->actingAs($this->siswa(), 'siswa')->get('/daftar_bahasa_inggris')->assertOk()->getContent();
        $this->assertStringContainsString('.registration-form .form-control.is-invalid:focus', $pendaftaran);

        // Form admin: layout.admin punya aturan serupa.
        $admin = $this->actingAs($this->admin())
            ->get('/user/create')
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('.admin-edit-form .form-control.is-invalid:focus', $admin);
    }

    public function test_nik_nisn_telepon_kode_pos_wajib_angka(): void
    {
        $base = [
            'nama' => 'Peserta Uji',
            'tempat_lahir' => 'Kebumen',
            'tanggal_lahir' => '2000-01-15',
            'jk' => 'Laki-laki',
            'alamat' => 'Jl. Uji',
            'kecamatan' => 'Kebumen',
            'kabupaten' => 'Kebumen',
            'agama' => 'Islam',
            'status' => 'Bekerja',
            'nama_ibu' => 'Ibu',
            'nama_ayah' => 'Ayah',
            'email' => 'peserta@example.com',
            'paket' => ['ELEMENTARY'],
        ];

        // Huruf di kolom angka → ditolak.
        $this->actingAs($this->siswa(), 'siswa')->from('/daftar_bahasa_inggris')
            ->post('/tambah-bahasa_inggris', $base + [
                'nik' => 'ABCDEFGHIJKLMNOP',
                'nisn' => 'NISN123',
                'kode_pos' => '54A11',
                'telepon' => '0812-3456-789',
            ])
            ->assertSessionHasErrors(['nik', 'nisn', 'kode_pos', 'telepon']);

        // Angka semua → lolos.
        $this->actingAs($this->siswa(), 'siswa')->from('/daftar_bahasa_inggris')
            ->post('/tambah-bahasa_inggris', $base + [
                'nik' => '1234567890123456',
                'nisn' => '1234567890',
                'kode_pos' => '54311',
                'telepon' => '628123456789',
            ])
            ->assertSessionHasNoErrors();

        // NISN kosong tetap boleh (nullable).
        $this->actingAs($this->siswa(), 'siswa')->from('/daftar_bahasa_inggris')
            ->post('/tambah-bahasa_inggris', $base + [
                'nik' => '1234567890123457',
                'nisn' => '',
                'kode_pos' => '54312',
                'telepon' => '628123456780',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_pesan_error_angka_berbahasa_indonesia(): void
    {
        $this->actingAs($this->siswa(), 'siswa')->from('/daftar_bahasa_inggris')
            ->post('/tambah-bahasa_inggris', [
                'nik' => 'bukan-angka',
                'kode_pos' => 'abc',
                'telepon' => 'abc',
                'nisn' => 'abc',
            ])
            ->assertSessionHasErrors([
                'nik' => 'NIK harus 16 digit angka',
                'kode_pos' => 'Kode Pos harus 5 digit angka',
                'telepon' => 'No. WA harus berupa angka 9-15 digit',
                'nisn' => 'NISN harus berupa angka',
            ]);
    }

    public function test_label_field_wajib_punya_bintang_merah(): void
    {
        $pendaftaran = $this->actingAs($this->siswa(), 'siswa')->get('/daftar_bahasa_inggris')->assertOk()->getContent();

        // 16 field wajib → 16 bintang.
        $this->assertSame(16, substr_count($pendaftaran, 'aria-hidden="true">*</span>'));
        $this->assertStringContainsString(
            '<label for="nik" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>',
            $pendaftaran
        );
        // NISN opsional → tanpa bintang.
        $this->assertStringContainsString('<label for="nisn" class="form-label">NISN</label>', $pendaftaran);

        $peserta = $this->peserta();
        $edit = $this->actingAs($this->admin())
            ->get("/edit_bahasa_inggris/{$peserta->id}")
            ->assertOk()
            ->getContent();

        // Edit admin: 16 wajib; NISN + 2 tanggal kursus opsional → tanpa bintang.
        $this->assertSame(16, substr_count($edit, 'aria-hidden="true">*</span>'));
        $this->assertStringContainsString('<label for="nisn" class="form-label">NISN</label>', $edit);
        $this->assertStringContainsString('<label for="tgl_mulai" class="form-label">Tanggal Mulai Kursus</label>', $edit);
        $this->assertStringContainsString('<label for="tgl_selesai" class="form-label">Tanggal Selesai Kursus</label>', $edit);
    }

    public function test_form_login_memerah_kan_email_dan_password(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'bukan-email', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);

        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('is-invalid', $html);
        $this->assertStringContainsString('invalid-feedback', $html);
    }
}
