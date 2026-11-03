<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

abstract class Controller
{
    /**
     * Mencatat aksi penting ke log: login/logout, hapus data permanen, dan
     * ekspor data pribadi (nama, email, no. HP) ke Excel.
     *
     * Tujuannya agar ada bukti siapa melakukan apa dan kapan, kalau suatu
     * saat perlu diperiksa. Aksi seperti ini tidak tercatat otomatis oleh
     * Laravel, jadi harus dipanggil manual dari controller.
     *
     * Contoh: $this->audit('hapus-permanen-komputer', ['target_id' => $id]);
     * Pelaku (user_id) dan IP perangkat ditambahkan otomatis.
     */
    protected function audit(string $aksi, array $konteks = []): void
    {
        Log::info('audit: '.$aksi, $konteks + [
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
        ]);
    }

    /**
     * Membuat spreadsheet untuk ekspor dengan nilai teks dipaksa bertipe teks.
     *
     * Ini menggantikan trik prefix apostrof yang justru ikut tampil di sel.
     * Dengan binder ini nilai berawalan = + - @ dibaca Excel sebagai teks
     * (formula injection mati), NIK 16 digit tidak berubah jadi notasi
     * ilmiah, dan nol depan No. WA tidak hilang. Angka asli (int/float)
     * tetap numerik supaya kolom No dan rekap bisa dijumlah.
     */
    protected function newSpreadsheet(): Spreadsheet
    {
        Cell::setValueBinder((new StringValueBinder)->setNumericConversion(false));

        return new Spreadsheet;
    }
}
