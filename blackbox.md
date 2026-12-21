# Pengujian Black-Box Aplikasi

## Metode

Pengujian memakai **Equivalence Partitioning (Partisi Kesetaraan)**. Input dibagi menjadi kelas valid dan tidak valid; setiap kelas diwakili satu atau beberapa nilai uji. Batas angka/tanggal turut diuji memakai **Boundary Value Analysis** sebagai pelengkap. Pengujian dilakukan dari sisi pengguna melalui form dan respons aplikasi, tanpa memeriksa kode internal.

**Hasil yang dicatat:** aktual lulus jika sesuai hasil yang diharapkan. Ganti `Belum diuji` dengan `Lulus` atau `Gagal`, lalu isi hasil aktual.

## A. Pendaftaran peserta kursus

Satu formulir kursus menjadi pengujian rinci. Ulangi kasus valid dan kasus khusus pada kursus lain karena tiap modul memiliki form dan rute tersendiri.

| ID   | Pertanyaan / data uji                                                                                                                                  | Kelas input                         | Hasil yang diharapkan                                         | Aktual      |
| ---- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------- | ------------------------------------------------------------- | ----------- |
| P-01 | Apakah formulir menerima seluruh data valid, NIK 16 digit, kode pos 5 digit, telepon 9 digit, email valid, paket dipilih?                              | Valid                               | Pendaftaran berhasil tersimpan dan tampil pada data peserta.  | Belum diuji |
| P-02 | Apakah formulir menolak NIK kosong?                                                                                                                    | Tidak valid: wajib kosong           | Pesan NIK wajib diisi; data tidak tersimpan.                  | Belum diuji |
| P-03 | Apakah formulir menolak NIK kurang/lebih dari 16 digit atau berisi huruf?                                                                              | Tidak valid: format/panjang         | Pesan kesalahan NIK; data tidak tersimpan.                    | Belum diuji |
| P-04 | Apakah NIK tepat 16 digit diterima?                                                                                                                    | Batas valid                         | Pendaftaran dapat diproses bila data lain valid.              | Belum diuji |
| P-05 | Apakah NISN kosong diterima, sementara NISN berhuruf atau lebih dari 20 digit ditolak?                                                                 | Valid opsional / tidak valid        | Kosong diterima; nilai tidak sesuai ditolak.                  | Belum diuji |
| P-06 | Apakah field wajib lain (nama, tempat/tanggal lahir, jenis kelamin, alamat, kecamatan, kabupaten, agama, status, nama orang tua) menolak nilai kosong? | Tidak valid: wajib kosong           | Validasi menampilkan kesalahan; data tidak tersimpan.         | Belum diuji |
| P-07 | Apakah tanggal lahir dan tanggal mulai menerima tanggal valid serta menolak format tanggal salah?                                                      | Valid / tidak valid: format tanggal | Tanggal valid diterima; tanggal salah ditolak.                | Belum diuji |
| P-08 | Apakah kode pos 5 digit diterima dan nilai selain 5 digit atau nonangka ditolak?                                                                       | Batas valid / tidak valid           | Hanya lima digit diterima.                                    | Belum diuji |
| P-09 | Apakah telepon 9 dan 15 digit diterima, sedangkan 8 dan 16 digit atau berisi huruf ditolak?                                                            | Batas valid / tidak valid           | Hanya 9–15 digit diterima.                                    | Belum diuji |
| P-10 | Apakah email valid diterima dan email tanpa format yang benar atau lebih dari 255 karakter ditolak?                                                    | Valid / tidak valid                 | Email valid diterima; lainnya ditolak.                        | Belum diuji |
| P-11 | Apakah formulir menolak paket yang tidak dipilih?                                                                                                      | Tidak valid: wajib kosong           | Pesan paket wajib diisi; data tidak tersimpan.                | Belum diuji |
| P-12 | Apakah tanggal selesai sama dengan atau setelah tanggal mulai diterima, dan tanggal sebelum tanggal mulai ditolak?                                     | Batas valid / tidak valid           | Tanggal sama/berikutnya diterima; tanggal sebelumnya ditolak. | Belum diuji |
| P-13 | Apakah edit peserta menyimpan perubahan valid dan menolak perubahan invalid tanpa merusak data sebelumnya?                                             | Valid / tidak valid                 | Data valid diperbarui; data invalid tidak tersimpan.          | Belum diuji |

## B. Sertifikat

| ID   | Pertanyaan / data uji                                                                                                  | Kelas input                  | Hasil yang diharapkan                                        | Aktual      |
| ---- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------- | ------------------------------------------------------------ | ----------- |
| S-01 | Apakah sertifikat berhasil dibuat dengan seluruh data wajib valid?                                                     | Valid                        | Sertifikat tersimpan dan muncul di daftar.                   | Belum diuji |
| S-02 | Apakah nomor sertifikat, nama, tempat/tanggal lahir, NIS, program, tanggal, mapel 1, dan nilai 1 menolak nilai kosong? | Tidak valid: wajib kosong    | Validasi tampil; sertifikat tidak tersimpan.                 | Belum diuji |
| S-03 | Apakah NIS menerima 1–20 digit dan menolak huruf atau panjang di luar rentang?                                         | Batas valid / tidak valid    | Hanya 1–20 digit diterima.                                   | Belum diuji |
| S-04 | Apakah mapel dan nilai 2–5 boleh dikosongkan?                                                                          | Valid opsional               | Sertifikat tetap dapat disimpan.                             | Belum diuji |
| S-05 | Apakah tanggal selesai sebelum tanggal mulai ditolak?                                                                  | Tidak valid: rentang tanggal | Validasi tampil; sertifikat tidak tersimpan.                 | Belum diuji |
| S-06 | Apakah edit sertifikat valid tersimpan dan edit invalid ditolak?                                                       | Valid / tidak valid          | Perubahan valid tersimpan; data invalid tetap tidak berubah. | Belum diuji |

## C. Login dan pengelolaan pengguna

| ID   | Pertanyaan / data uji                                                                                      | Kelas input                  | Hasil yang diharapkan                                                | Aktual      |
| ---- | ---------------------------------------------------------------------------------------------------------- | ---------------------------- | -------------------------------------------------------------------- | ----------- |
| U-01 | Apakah login menerima kredensial yang benar?                                                               | Valid                        | Pengguna masuk dan diarahkan ke halaman sesuai hak akses.            | Belum diuji |
| U-02 | Apakah login menolak email/password kosong, format email salah, atau pasangan kredensial salah?            | Tidak valid                  | Login ditolak; pesan kesalahan tampil tanpa membocorkan password.    | Belum diuji |
| U-03 | Apakah sistem menolak pengguna tanpa izin saat membuka halaman admin atau melakukan aksi terlarang?        | Tidak berwenang              | Akses ditolak; data tidak berubah.                                   | Belum diuji |
| U-04 | Apakah pembuatan pengguna menerima email baru dan menolak email yang sudah terdaftar?                      | Valid / duplikat             | Email baru diterima; duplikat ditolak.                               | Belum diuji |
| U-05 | Apakah pembuatan pengguna menolak email invalid dan password yang tidak cocok dengan konfirmasi?           | Tidak valid                  | Validasi tampil; pengguna tidak dibuat.                              | Belum diuji |
| U-06 | Apakah edit pengguna dapat dilakukan tanpa mengganti password, dan menolak password baru yang tidak cocok? | Valid opsional / tidak valid | Tanpa password, data lain tersimpan; konfirmasi tidak cocok ditolak. | Belum diuji |
| U-07 | Apakah perubahan role/permission hanya dapat dilakukan oleh pengguna berwenang?                            | Berwenang / tidak berwenang  | Admin berizin dapat mengubah; pengguna tanpa izin ditolak.           | Belum diuji |

## D. Filter, ekspor, dan penghapusan

| ID   | Pertanyaan / data uji                                                                | Kelas input         | Hasil yang diharapkan                                                      | Aktual      |
| ---- | ------------------------------------------------------------------------------------ | ------------------- | -------------------------------------------------------------------------- | ----------- |
| D-01 | Apakah filter tanggal valid menampilkan data dalam rentang yang dipilih?             | Valid               | Hanya data sesuai rentang ditampilkan.                                     | Belum diuji |
| D-02 | Apakah filter dengan rentang tanpa data menampilkan kondisi kosong tanpa error?      | Valid: hasil kosong | Halaman tetap normal dan menunjukkan tidak ada data.                       | Belum diuji |
| D-03 | Apakah ekspor menghasilkan file yang dapat dibuka dan berisi data sesuai filter?     | Valid               | File terunduh; isi cocok dengan data yang dipilih.                         | Belum diuji |
| D-04 | Apakah penghapusan memindahkan data ke daftar sampah dan pemulihan mengembalikannya? | Alur valid          | Data tidak tampil di daftar aktif setelah hapus; kembali setelah pulihkan. | Belum diuji |
| D-05 | Apakah hapus permanen menghilangkan data dari daftar aktif dan sampah?               | Alur valid          | Data tidak dapat dipulihkan lagi.                                          | Belum diuji |

## E. Pertanyaan evaluasi pengujian

1. Apakah setiap kelas input valid menghasilkan proses dan penyimpanan yang benar?
2. Apakah setiap kelas input tidak valid menampilkan validasi yang sesuai dan mencegah penyimpanan?
3. Apakah nilai tepat di batas diterima/ditolak sesuai aturan?
4. Apakah aplikasi tetap dapat digunakan setelah input invalid atau hasil pencarian kosong?
5. Apakah hak akses membatasi aksi sesuai role pengguna?
6. Apakah perubahan data, ekspor, hapus, dan pemulihan menghasilkan kondisi data yang benar?
7. Apakah hasil aktual berbeda dari hasil yang diharapkan? Catat ID kasus, langkah, dan bukti tangkapan layar.

## Catatan pelaksanaan

- Gunakan data uji, bukan data pribadi nyata.
- Jalankan kasus yang mengubah/menghapus data pada lingkungan pengujian.
- Form kursus memiliki pola validasi serupa, tetapi tetap lakukan satu pengiriman valid per kursus dan uji field khusus yang berbeda.
- Jangan menyatakan pengujian lulus sebelum hasil aktual dan bukti diperiksa.
