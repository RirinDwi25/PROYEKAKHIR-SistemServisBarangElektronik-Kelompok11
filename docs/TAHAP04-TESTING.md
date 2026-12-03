# Testing Tahap 04 — aktual vs rencana

## Aktual di lingkungan pembuat ZIP
| Pemeriksaan | Hasil |
|---|---|
| PHP CLI 8.4.24, Node 22.16.0 | Tersedia |
| Lint file PHP non-Blade (termasuk artisan/index) | 102/102 lulus; `php-lint.txt` |
| Syntax JS dan konfigurasi | 4/4 lulus; `js-lint.txt` |
| Konfigurasi composer.json/package.json | JSON dapat diparse; dependency tidak berubah |
| Graph status murni PHP | 81/81 pasangan dan 9/9 label lulus; `php tests/static/service-status.php` |
| Migration Tahap 03 | 17/17 identik byte-for-byte |
| `php artisan route:list --path=servis` | Exit 255; vendor/autoload.php belum tersedia |
| `php artisan test --filter=ServiceWorkflowTest` | Exit 255 sebelum Laravel/PHPUnit dimulai |
| `npm run build` | Exit 127; vite not found |
| Composer dan PDO drivers | Composer tidak tersedia; daftar PDO drivers kosong |
| Feature tests | 57 skenario kumulatif tersedia (17 baru), 0 dijalankan |

Log perintah ada pada `runtime-attempt.txt`. Lint/graph murni PHP bukan bukti request HTTP, authorization, transaksi database, Blade render atau MySQL/PostgreSQL runtime berhasil. Tidak ada lockfile baru, build frontend, atau deployment yang dihasilkan. Composer/npm dependency harus diinstal di Laragon. Breeze tetap adaptasi scaffold sebelumnya; tidak menjalankan generator pada source kumulatif.

## Skenario baru — ditulis, belum dijalankan
1. Pengajuan customer, kepemilikan, tiket, hash, histori, penolakan duplikat aktif.
2. Tolak perangkat pelanggan lain dan injeksi status/pemilik.
3. Staff menerima walk-in atomik.
4. Workflow normal sampai completed, histori aktor, tidak ada penyerahan.
5. Transisi salah dan assignment akun nonaktif/non-teknisi.
6. Penolakan estimasi, alasan, revisi dan larangan memulai.
7. Keputusan walk-in tercatat dan staff tidak dapat menyetujui pelanggan terdaftar.
8. Persetujuan ulang saat revisi dan penolakan versi basi.
9. Harga snapshot exact cents dan stok tetap.
10. Rincian tidak valid tidak meninggalkan perubahan parsial.
11. Pembatalan sebelum kerja dan histori tetap ada.
12. Pembatalan setelah kerja dimulai ditolak walaupun sedang revisi.
13. Proteksi list, detail dan aksi berdasarkan role/kepemilikan.
14. Reassignment menghilangkan akses teknisi sebelumnya.
15. Tracking secret valid, rotasi, respons tanpa data pribadi.
16. Rate limiting tracking.
17. Form estimasi dan filter daftar.

## Verifikasi lokal
Jalankan dari root proyek Laragon setelah `composer install`, migration, permission seeder, `npm.cmd install`, dan build:
```powershell
php artisan config:clear
php artisan route:list --path=servis
php tests/static/service-status.php
php artisan test --filter=ServiceWorkflowTest
php artisan test
```
Default tests SQLite memory; untuk MySQL/PostgreSQL gunakan database khusus `_test` seperti panduan Tahap 01. Jangan gunakan database kerja/production. Uji manual empat role di browser, termasuk tracking, render halaman, histori, dan verifikasi tombol penyerahan tidak tersedia. Uji concurrency dengan dua request simultan pada database testing MySQL/PostgreSQL sebelum produksi; row locking belum diuji lintas engine.
