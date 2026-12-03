# Pengujian aktual Tahap 08

Lingkungan: PHP 8.4.24 (di bawah baseline Modul 6 untuk seri 8.4), Node 22.16.0. Composer tidak ditemukan, PDO tidak memiliki driver, vendor/autoload.php dan Vite tidak terinstal. Tidak ada server Laravel yang berhasil diboot. Semua pengujian hanya terhadap source aplikasi sendiri dan test fixture lokal.

| Pemeriksaan | Hasil aktual |
|---|---|
| PHP non-Blade syntax lint | 144/144 lulus |
| JavaScript syntax lint | 5/5 lulus |
| Konfigurasi keamanan dan debug pure PHP | 24/24 lulus |
| Logika tagihan mandiri | 43/43 lulus |
| CSV formula guard mandiri | 15/15 lulus |
| Status workflow mandiri | 81/81 lulus; 9/9 label |
| Aritmetika stok mandiri | 140/140 lulus |
| Fetch API mock HTTP | 10/10 lulus |
| Migration lama | 20/20 identik dengan Tahap 07 |
| Manifest Composer/npm | Identik dengan Tahap 07 |
| Git ignore | Lulus check-ignore di repository sementara |
| Source scan XSS dan demo route | Tidak ditemukan pola raw Blade output, unsafe DOM/eval sink yang diperiksa, atau route demo sengaja rentan |
| Feature Test security | 0/14 dijalankan, vendor/autoload.php tidak tersedia |
| Feature Test kumulatif | 0/110 dijalankan |
| Artisan route list dan security-check | Terblokir oleh dependency |
| Composer audit | Composer tidak ditemukan |
| npm build | vite: not found |
| Integrasi MySQL/PostgreSQL, CSRF HTTP, cookie, Policy, upload bukti, CSP browser | Belum diuji runtime |
| Hosting/Vercel/Supabase | Belum diuji atau dideploy |

Log aktual: `php-lint.txt`, `js-lint.txt`, `TAHAP08-static-tests.txt`, `TAHAP08-source-audit.txt`, `runtime-attempt.txt`. Pengujian konfigurasi pure PHP menguji helper dan config/app.php menggunakan stub env; bukan bootstrap Laravel. Pemeriksaan statis tidak membuktikan aplikasi bebas celah. Tidak ada hasil HTTP yang dikarang.

## Feature Test disiapkan (hasil yang diharapkan, bukan aktual)
1. Stored XSS tampil sebagai teks escaped; tidak ada tag script mentah.
2. Payload SQL search tidak mengubah struktur query; sort invalid 422; binding query terpisah.
3. Web CSRF tanpa bypass test framework: 419, token tepat sukses.
4. Session API write tanpa header CSRF 419; token benar 201.
5. Bearer write tanpa CSRF 201.
6. IDOR/BOLA foreign order/device web/API 403, data tetap.
7. BFLA direct admin/report action 403, role staff tidak naik.
8. Technician lain 403 pada diagnosis/progress.
9. Manipulasi role/status/amount/stock/owner ditolak atau diabaikan; data sensitif tetap.
10. Akun nonaktif dan role ganda fail closed.
11. Bukti pembayaran hanya owner/role sah, private attachment.
12. Password/remember token tidak muncul, error no-store, .env 404, secret di URL ditolak.
13. Demo production ditolak, CSP header, response 500 generik.
14. Rate limiting login dan token ability.

Jalankan `php artisan test --filter=SecurityAuditTest` dan `php artisan test` setelah instalasi dependency pada database test. TestCase mencegah penggunaan DB_URL atau database non-test; default SQLite in-memory. Gunakan MySQL/Pg test terpisah untuk pengujian locking/concurrency dan browser nyata untuk CSP/CSRF/escaping. Jangan menjalankan tes terhadap server atau data production. `composer audit`, `npm.cmd audit`, dan pemeriksaan konfigurasi server aktual tetap diperlukan.
