<?php

namespace Tests\Feature;

use App\Models\BahasaInggris;
use App\Models\DesainGrafis;
use App\Models\DigitalMarketing;
use App\Models\Komputer;
use App\Models\Mengemudi;
use App\Models\Pemrograman;
use App\Models\PublicSpeaking;
use App\Models\User;
use App\Models\VideoFoto;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class TesFiturTest extends TestCase
{
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['name' => 'admin-user']);

        /** @var User $user */
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->givePermissionTo('admin-user');

        $this->user = $user;
    }

    private function assertSmoke($route)
    {
        $response = $this->actingAs($this->user)->get($route);
        $this->assertNotEquals(500, $response->status(), "Route $route returned 500 Internal Server Error.");

        // Ambil nama fungsi test (contoh: test_halaman_utama -> Halaman Utama)
        $namaTest = ucwords(str_replace(['test_', '_'], ['', ' '], $this->name()));

        // Cetak notifikasi custom ke terminal dengan warna hijau
        $pass = "\033[42;30m PASS \033[0m";
        echo "$pass $namaTest\n \n";

        // Force output ke terminal dan beri jeda 200ms
        @ob_flush();
        flush();
        usleep(100000);
    }

    /** ================= AUTH & DASHBOARD ================= **/
    public function test_halaman_utama()
    {
        $this->assertSmoke('/');
    }

    public function test_halaman_login()
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_halaman_dashboard()
    {
        $this->assertSmoke('/dashboard');
    }

    /** ================= BAHASA INGGRIS ================= **/
    public function test_halaman_data_bahasa_inggris()
    {
        $this->assertSmoke('/data_bahasa_inggris');
    }

    public function test_halaman_daftar_bahasa_inggris()
    {
        $this->assertSmoke('/daftar_bahasa_inggris');
    }

    public function test_halaman_terhapus_bahasa_inggris()
    {
        $this->assertSmoke('/data_bahasa_inggris/terhapus');
    }

    public function test_halaman_edit_bahasa_inggris()
    {
        $id = BahasaInggris::value('id') ?? 1;
        $this->assertSmoke("/edit_bahasa_inggris/$id");
    }

    public function test_halaman_hapus_bahasa_inggris()
    {
        $id = BahasaInggris::value('id') ?? 1;
        $this->assertSmoke("/hapus_bahasa_inggris/$id");
    }

    public function test_halaman_hapus_permanen_bahasa_inggris()
    {
        $id = BahasaInggris::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_bahasa_inggris/$id");
    }

    /** ================= DESAIN GRAFIS ================= **/
    public function test_halaman_data_desain_grafis()
    {
        $this->assertSmoke('/data_desain_grafis');
    }

    public function test_halaman_daftar_desain_grafis()
    {
        $this->assertSmoke('/daftar_desain_grafis');
    }

    public function test_halaman_terhapus_desain_grafis()
    {
        $this->assertSmoke('/data_desain_grafis/terhapus');
    }

    public function test_halaman_edit_desain_grafis()
    {
        $id = DesainGrafis::value('id') ?? 1;
        $this->assertSmoke("/edit_desain_grafis/$id");
    }

    public function test_halaman_hapus_desain_grafis()
    {
        $id = DesainGrafis::value('id') ?? 1;
        $this->assertSmoke("/hapus_desain_grafis/$id");
    }

    public function test_halaman_hapus_permanen_desain_grafis()
    {
        $id = DesainGrafis::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_desain_grafis/$id");
    }

    /** ================= DIGITAL MARKETING ================= **/
    public function test_halaman_data_digital_marketing()
    {
        $this->assertSmoke('/data_digital_marketing');
    }

    public function test_halaman_daftar_digital_marketing()
    {
        $this->assertSmoke('/daftar_digital_marketing');
    }

    public function test_halaman_terhapus_digital_marketing()
    {
        $this->assertSmoke('/data_digital_marketing/terhapus');
    }

    public function test_halaman_edit_digital_marketing()
    {
        $id = DigitalMarketing::value('id') ?? 1;
        $this->assertSmoke("/edit_digital_marketing/$id");
    }

    public function test_halaman_hapus_digital_marketing()
    {
        $id = DigitalMarketing::value('id') ?? 1;
        $this->assertSmoke("/hapus_digital_marketing/$id");
    }

    public function test_halaman_hapus_permanen_digital_marketing()
    {
        $id = DigitalMarketing::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_digital_marketing/$id");
    }

    /** ================= KOMPUTER ================= **/
    public function test_halaman_data_komputer()
    {
        $this->assertSmoke('/data_komputer');
    }

    public function test_halaman_daftar_komputer()
    {
        $this->assertSmoke('/daftar_komputer');
    }

    public function test_halaman_terhapus_komputer()
    {
        $this->assertSmoke('/data_komputer/terhapus');
    }

    public function test_halaman_edit_komputer()
    {
        $id = Komputer::value('id') ?? 1;
        $this->assertSmoke("/edit_komputer/$id");
    }

    public function test_halaman_hapus_komputer()
    {
        $id = Komputer::value('id') ?? 1;
        $this->assertSmoke("/hapus_komputer/$id");
    }

    public function test_halaman_hapus_permanen_komputer()
    {
        $id = Komputer::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_komputer/$id");
    }

    /** ================= MENGEMUDI ================= **/
    public function test_halaman_data_mengemudi()
    {
        $this->assertSmoke('/data_mengemudi');
    }

    public function test_halaman_daftar_mengemudi()
    {
        $this->assertSmoke('/daftar_mengemudi');
    }

    public function test_halaman_terhapus_mengemudi()
    {
        $this->assertSmoke('/data_mengemudi/terhapus');
    }

    public function test_halaman_edit_mengemudi()
    {
        $id = Mengemudi::value('id') ?? 1;
        $this->assertSmoke("/edit_mengemudi/$id");
    }

    public function test_halaman_hapus_mengemudi()
    {
        $id = Mengemudi::value('id') ?? 1;
        $this->assertSmoke("/hapus_mengemudi/$id");
    }

    public function test_halaman_hapus_permanen_mengemudi()
    {
        $id = Mengemudi::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_mengemudi/$id");
    }

    /** ================= PUBLIC SPEAKING ================= **/
    public function test_halaman_data_public_speaking()
    {
        $this->assertSmoke('/data_public_speaking');
    }

    public function test_halaman_daftar_public_speaking()
    {
        $this->assertSmoke('/daftar_public_speaking');
    }

    public function test_halaman_terhapus_public_speaking()
    {
        $this->assertSmoke('/data_public_speaking/terhapus');
    }

    public function test_halaman_edit_public_speaking()
    {
        $id = PublicSpeaking::value('id') ?? 1;
        $this->assertSmoke("/edit_public_speaking/$id");
    }

    public function test_halaman_hapus_public_speaking()
    {
        $id = PublicSpeaking::value('id') ?? 1;
        $this->assertSmoke("/hapus_public_speaking/$id");
    }

    public function test_halaman_hapus_permanen_public_speaking()
    {
        $id = PublicSpeaking::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_public_speaking/$id");
    }

    /** ================= PEMROGRAMAN ================= **/
    public function test_halaman_data_pemrograman()
    {
        $this->assertSmoke('/data_pemrograman');
    }

    public function test_halaman_daftar_pemrograman()
    {
        $this->assertSmoke('/daftar_pemrograman');
    }

    public function test_halaman_terhapus_pemrograman()
    {
        $this->assertSmoke('/data_pemrograman/terhapus');
    }

    public function test_halaman_edit_pemrograman()
    {
        $id = Pemrograman::value('id') ?? 1;
        $this->assertSmoke("/edit_pemrograman/$id");
    }

    public function test_halaman_hapus_pemrograman()
    {
        $id = Pemrograman::value('id') ?? 1;
        $this->assertSmoke("/hapus_pemrograman/$id");
    }

    public function test_halaman_hapus_permanen_pemrograman()
    {
        $id = Pemrograman::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_pemrograman/$id");
    }

    /** ================= VIDEO EDITING & FOTOGRAFI ================= **/
    public function test_halaman_data_video_foto()
    {
        $this->assertSmoke('/data_video_editing_fotografi');
    }

    public function test_halaman_daftar_video_foto()
    {
        $this->assertSmoke('/daftar_video_editing_fotografi');
    }

    public function test_halaman_terhapus_video_foto()
    {
        $this->assertSmoke('/data_video_editing_fotografi/terhapus');
    }

    public function test_halaman_edit_video_foto()
    {
        $id = VideoFoto::value('id') ?? 1;
        $this->assertSmoke("/edit_video_editing_fotografi/$id");
    }

    public function test_halaman_hapus_video_foto()
    {
        $id = VideoFoto::value('id') ?? 1;
        $this->assertSmoke("/hapus_video_editing_fotografi/$id");
    }

    public function test_halaman_hapus_permanen_video_foto()
    {
        $id = VideoFoto::withTrashed()->value('id') ?? 1;
        $this->assertSmoke("/hapus_permanen_video_editing_fotografi/$id");
    }

    /** ================= LAINNYA ================= **/
    public function test_halaman_user()
    {
        $this->assertSmoke('/user');
    }
}
