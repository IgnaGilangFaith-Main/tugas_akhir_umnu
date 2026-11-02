<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

abstract class Controller
{
    /**
     * Catat aksi sensitif (autentikasi, hapus permanen, ekspor PII) ke log
     * agar dapat diaudit. Tanpa ini tidak ada jejak aktivitas admin.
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
