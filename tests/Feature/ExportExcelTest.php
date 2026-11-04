<?php

namespace Tests\Feature;

use App\Models\BahasaInggris;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ExportExcelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Permission::create(['name' => 'admin-user']);
    }

    private function admin(): User
    {
        $admin = User::factory()->create(['email' => 'admin@example.com', 'email_verified_at' => now()]);
        $admin->givePermissionTo('admin-user');

        return $admin;
    }

    public function test_sel_teks_tidak_diberi_apostrof_dan_nik_tetap_teks_penuh(): void
    {
        BahasaInggris::create([
            'nik' => '1234567890123456',
            'nisn' => null,
            'nama' => '=1+1',
            'tempat_lahir' => 'Kebumen',
            'tanggal_lahir' => '2000-01-15',
            'jk' => 'Laki-laki',
            'alamat' => 'Jl. Test',
            'kecamatan' => 'Kebumen',
            'kabupaten' => 'Kebumen',
            'kode_pos' => '54311',
            'agama' => 'Islam',
            'status' => 'Belum Menikah',
            'nama_ibu' => 'Ibu',
            'nama_ayah' => 'Ayah',
            'telepon' => '08123456789',
            'email' => 'peserta@example.com',
            'paket' => json_encode(['Paket A']),
            'tgl_mulai' => '2025-01-01',
            'tgl_selesai' => null,
        ]);

        $response = $this->actingAs($this->admin())
            ->post('/data_bahasa_inggris/export', [
                'tgl_awal' => now()->subDay()->toDateString(),
                'tgl_akhir' => now()->addDay()->toDateString(),
            ]);

        $response->assertOk();

        // Binder penulisan bersifat statis global; reset agar pembacaan berkas
        // di test ini tidak ikut memaksa semua sel jadi teks.
        Cell::setValueBinder(new DefaultValueBinder);

        $sheet = IOFactory::load($this->writeTemp($response->streamedContent()))->getActiveSheet();

        // NIK 16 digit: teks utuh, tanpa apostrof, tanpa notasi ilmiah.
        $this->assertSame('1234567890123456', $sheet->getCell('B2')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('B2')->getDataType());

        // NISN kosong: sel kosong, bukan apostrof telanjang.
        $this->assertContains($sheet->getCell('C2')->getValue(), [null, ''], true);

        // No. WA: nol depan tetap, tanpa apostrof.
        $this->assertSame('08123456789', $sheet->getCell('P2')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('P2')->getDataType());

        // Formula injection: teks, bukan formula.
        $this->assertSame('=1+1', $sheet->getCell('D2')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('D2')->getDataType());

        // Tanggal kosong: strip biasa, bukan "strip".
        $this->assertSame('-', $sheet->getCell('T2')->getValue());

        // Kolom No tetap numerik supaya bisa dijumlah.
        $this->assertSame(DataType::TYPE_NUMERIC, $sheet->getCell('A2')->getDataType());
    }

    private function writeTemp(string $content): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx').'.xlsx';
        file_put_contents($path, $content);

        return $path;
    }
}
