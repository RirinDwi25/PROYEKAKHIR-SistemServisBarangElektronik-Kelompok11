# Pengujian aktual Tahap 07

Lingkungan: PHP 8.4.24, Node 22.16.0. Composer tidak ditemukan; PDO::getAvailableDrivers() kosong; vendor/autoload.php dan Vite tidak tersedia. Log lengkap di php-lint.txt, js-lint.txt, TAHAP07-static-tests.txt dan runtime-attempt.txt.

| Pengujian | Hasil aktual |
|---|---|
| PHP non-Blade pada app/bootstrap/config/database/routes/tests/public | 138/138 lulus syntax lint |
| JS (app.js, device-api.js, konfigurasi Vite/Tailwind/PostCSS) | 5/5 lulus node --check |
| JSON dependency + 2 file Postman | Dapat diparse |
| Fetch request/response dan penanganan error (mock HTTP, Node) | 10/10 lulus |
| Logika tagihan mandiri | 43/43 lulus |
| Perlindungan CSV mandiri | 15/15 lulus |
| Logika stok mandiri | 140/140 lulus |
| Matriks transisi servis | 81/81 lulus; 9/9 label |
| Migration lama | 19/19 identik dengan ZIP Tahap 06 |
| Artisan route:list --path=api | Terblokir: vendor/autoload.php tidak ditemukan |
| php artisan test --filter=RestApiTest | Terblokir: vendor/autoload.php tidak ditemukan |
| npm run build | Terblokir: vite not found |
| Postman, browser, HTTP aktual, CSRF, database, Sanctum token | Belum diuji |

96 metode Feature Test tersedia (84 lama + 12 baru), tidak ada yang berhasil dieksekusi pada environment ini. Tes baru mencakup login/token asli, logout/revocation, tanpa token dan token salah, 404, input dan rate limiting login, token kedaluwarsa/ability terbatas/akun nonaktif, CRUD perangkat dan partial PATCH, kepemilikan dan histori, role dan privasi harga beli, status servis dan histori, pengajuan dan dashboard scope, session internal, profil dan revokasi token saat penonaktifan. Tes mandiri JS menggunakan mock fetch, bukan pengujian server atau browser.

## Jalankan di Laragon

Setelah dependency, migration, seeder dan build: `php artisan route:list --path=api`, `php artisan test --filter=RestApiTest`, `php artisan test`, `node tests/static/api-client.mjs`. Gunakan SQLite in-memory atau database testing terpisah dengan suffix `_test` sesuai guard di Tests/TestCase.php. Tes manual Postman sesuai docs/API-V1.md. Uji CSRF sesungguhnya melalui browser (Laravel mematikan middleware CSRF dalam testing default): login lewat web, buka `/klien`, lihat Network untuk GET/POST/PUT/DELETE JSON tanpa Authorization Bearer, coba session kadaluwarsa, pastikan request mutasi tanpa CSRF ditolak pada environment lokal non-testing. Uji juga token kedaluwarsa/cabut pada Postman dan bandingkan data pengguna lain. Pengujian integrasi dan lintas database belum terverifikasi; lockfile belum tersedia.
