<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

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
     * Menetralkan nilai sel Excel agar tidak dieksekusi sebagai formula
     * (CSV/Excel formula injection). Nilai berawalan = + - @ atau karakter
     * kontrol diberi prefix apostrof sehingga dibaca sebagai teks.
     */
    protected function safeCell(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
