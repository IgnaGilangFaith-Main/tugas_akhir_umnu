# TODO Audit Keamanan

## Selesai

- [x] **Privilege escalation** — `UserController::update`: `permission.*` divalidasi `exists:permissions,name`, `syncPermissions` hanya untuk admin dan bukan target diri sendiri.
- [x] **`UserController::delete` tanpa otorisasi** — sekarang `Gate::authorize('delete')`.
- [x] **PII terbuka** — `permission:admin-user` pada 16 route group kursus/sertifikat; menu sidebar dibungkus `@can`. Pendaftaran publik tetap terbuka.
- [x] **Self-delete** — `UserPolicy::delete` sekarang `admin && bukan diri sendiri`.
- [x] **46 advisory composer** — `composer update`, `composer audit` bersih (framework 12.70.1, guzzle 7.16.0, phpspreadsheet 2.4.8).
- [x] **Throttle endpoint publik** — rate limiter `pendaftaran` (10/menit, 30/jam per IP) di 8 route `POST /tambah-*`.
- [x] **`no_sertifikat` tidak unik** — keputusan pemilik proyek: nomor sertifikat boleh sama, tanpa rule `unique` maupun index unique di 8 tabel `sertifikat_*`.
- [x] **Validasi lemah** — `email|max:255`, `tanggal_lahir|date`, `tgl_*|date|after_or_equal`, `kode_pos|digits:5` di seluruh FormRequest modul.
- [x] **`IsEmailVerified`** — tambah `session()->invalidate()` + `regenerateToken()`.
- [x] **Export melewati Response** — 8 controller pakai `response()->streamDownload()`; header keamanan ikut (diverifikasi test).
- [x] **BOM** — dibuang dari 8 view `admin/sertifikat/*/index.blade.php`.
- [x] **Seeder kredensial keras** — `SuperUserSeeder` baca `SUPERUSER_EMAIL`/`SUPERUSER_PASSWORD`, password acak jika kosong.
- [x] **Konfigurasi produksi** — `SESSION_SECURE_COOKIE` ditambahkan ke `.env`/`.env.example`.
- [x] **HSTS** — ditambahkan di `ContentSecurityPolicy` untuk request HTTPS.
- [x] **Dependency tak terpakai** — `simple-qrcode` dihapus.
- [x] **Pint** — seluruh codebase diformat.
- [x] **CI** — `.github/workflows/tests.yml`: install, `composer audit`, `pint --test`, `artisan test`.
- [x] **Test suite** — `phpunit.xml` SQLite in-memory + `RefreshDatabase`; 77 test lulus (201 assertion).

## Selesai — implementasi audit OWASP 2025

- [x] **A02-2** CSP `frame-ancestors 'none'`.
- [x] **A02-3** Header `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy`, `X-Permitted-Cross-Domain-Policies`.
- [x] **A02-4** `trustProxies(at: '*')` di `bootstrap/app.php` — HSTS berfungsi di belakang proxy TLS.
- [x] **A02-1 (parsial)** `.env.example`: `LOG_STACK=daily`, `SESSION_ENCRYPT=true`.
- [x] **A04-1** `Password::defaults()` → min 8, wajib huruf + angka (`UserStoreRequest`, `UserController::update`).
- [x] **A04-3** `bcrypt()` → `Hash::make()`; `SESSION_ENCRYPT=true`.
- [x] **A05-2** `Controller::newSpreadsheet()` (`StringValueBinder`) dipakai di 8 `export()` — netralkan formula injection.
- [x] **A05-3** `export()` memvalidasi `tgl_awal`/`tgl_akhir` sebagai `date_format:Y-m-d` sebelum masuk nama berkas (8 controller).
- [x] **A10-1** `formatTanggal()` memanggil `report($e)` sebelum `return '-'` (8 controller).
- [x] **R-4** Log `login-gagal` menyimpan `email_hash` (HMAC-SHA256 dengan `APP_KEY`), bukan email mentah.
- [x] **A07-1** Rate limiter `login` per-IP **dan** per-akun.
- [x] **A07-3** `autocomplete` pada form login.
- [x] **A08-1** 16 view: `(array) json_decode(..., true)`.
- [x] **A08-2** 16 FormRequest: `'paket' => 'required|array'`.
- [x] **A09-1** `Controller::audit()` — log login/logout, CRUD user, permission, hapus/restore modul, hapus sertifikat, ekspor PII.
- [x] **A09-2** `LOG_STACK=daily`.
- [x] **A01-3** Dikoreksi: `pendaftaran_id` tidak ada — temuan tidak valid.
- [x] **A05-1** Dikoreksi: false positive (SweetAlert2 menulis `text` via `textContent`).

## Sisa (butuh keputusan / di luar cakupan otomatis)

Prioritas: `<script>` jQuery/Select2 di `layout/admin` dan `layout/main`. Boxicons (CSS) di 5 view error berisiko rendah — tanpa form/token.

- [ ] **Index database** — belum ada migrasi index `created_at`/`nama`/`nik` di `daftar_*` maupun `sertifikat_*` (klaim lama keliru). Performa, bukan keamanan.
- [ ] **Duplikasi masif** — 8 controller modul (~2.750 baris) + 8 controller sertifikat (~1.340 baris) + 16 FormRequest + 8 view index. Refactor ke abstract controller/trait + konfigurasi modul memangkas ~70% tanpa mengubah URL. Risiko regresi tinggi tanpa test perilaku tambahan.
- [ ] **CSP `unsafe-inline`** — inline style/script dipakai banyak view. Perlu nonce/hash atau ekstraksi ke file sebelum `unsafe-inline` bisa dihapus.
- [ ] **SRI untuk CDN** — jQuery/Select2/Boxicons dari `unpkg`/`jsdelivr`/`googleapis`; tambahkan integritas atau host aset lokal.
- [ ] **Alur reset password / verifikasi email mandiri** — belum ada route; verifikasi masih manual oleh admin. Ini fitur, bukan perbaikan.
- [ ] **`APP_DEBUG=false`** — hanya untuk `.env` produksi; jangan diubah di mesin lokal.
- [ ] **Vite/Tailwind** — pipeline ada tetapi tidak dipakai (`@vite` tidak dipanggil). Hapus, atau migrasikan aset `public/` ke Vite.

## Catatan lingkungan

- `php` 8.5 di PATH tidak punya driver PDO. Gunakan `php-legacy` (8.3): `php-legacy artisan test`, `php-legacy /usr/bin/composer ...`.
