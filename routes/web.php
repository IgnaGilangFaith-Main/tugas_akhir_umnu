<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ==================== AUTH & DASHBOARD ====================
Route::get('/', [HomeController::class, 'index']);
Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->middleware(['auth', 'verified', 'blocked']);

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticating'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth', 'verified', 'blocked']);
Route::get('/siswa/login', [SiswaController::class, 'login'])->name('siswa.login');
Route::post('/siswa/login', [SiswaController::class, 'authenticating'])->middleware('throttle:login');
Route::get('/siswa/daftar', [SiswaController::class, 'create'])->name('siswa.daftar');
Route::post('/siswa/daftar', [SiswaController::class, 'store'])->middleware('throttle:pendaftaran');
Route::post('/siswa/logout', [SiswaController::class, 'logout'])->middleware('siswa.auth');
Route::middleware(['siswa.auth', 'verified', 'blocked'])->prefix('siswa')->group(function () {
	Route::get('/profil', [SiswaController::class, 'show']);
	Route::get('/profil/edit', [SiswaController::class, 'edit']);
	Route::put('/profil', [SiswaController::class, 'update']);
	Route::get('/riwayat', [SiswaController::class, 'riwayat']);
});

// ==================== MODUL KURSUS ====================
require __DIR__.'/bahasa_inggris.php';
require __DIR__.'/desain_grafis.php';
require __DIR__.'/digital_marketing.php';
require __DIR__.'/komputer.php';
require __DIR__.'/mengemudi.php';
require __DIR__.'/public_speaking.php';
require __DIR__.'/pemrograman.php';
require __DIR__.'/video_foto.php';

// ==================== MODUL SERTIFIKAT ====================
require __DIR__.'/sertifikat_bahasa_inggris.php';
require __DIR__.'/sertifikat_komputer.php';
require __DIR__.'/sertifikat_desain_grafis.php';
require __DIR__.'/sertifikat_digital_marketing.php';
require __DIR__.'/sertifikat_mengemudi.php';
require __DIR__.'/sertifikat_pemrograman.php';
require __DIR__.'/sertifikat_public_speaking.php';
require __DIR__.'/sertifikat_video_foto.php';

// ==================== MODUL USER ====================
require __DIR__.'/user.php';
