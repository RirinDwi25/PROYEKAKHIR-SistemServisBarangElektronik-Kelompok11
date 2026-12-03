# Pengujian aktual Tahap 09

Lingkungan: PHP 8.4.24, Node 22.16.0, npm 10.9.2. Composer tidak ditemukan, PDO tidak memiliki driver, npm registry gagal DNS, cache npm tidak memiliki @inertiajs/vue3. Instalasi offline ENOTCACHED. Laravel tidak berhasil boot. Tidak ada pengujian terhadap server eksternal.

| Pemeriksaan | Hasil aktual |
|---|---|
| PHP non-Blade syntax lint | 148/148 lulus |
| JS/MJS syntax lint | 11/11 lulus |
| Script setup Vue (ekstraksi dan node --check) | 9/9 lulus; template tidak dikompilasi |
| SPA helper dan mock Fetch | 42/42 lulus |
| Fetch API sebelumnya (mock HTTP) | 10/10 lulus |
| Konfigurasi keamanan pure PHP | 24/24 lulus |
| Aritmetika tagihan | 43/43 lulus |
| CSV guard | 15/15 lulus |
| Status workflow | 81/81 lulus; 9 label |
| Aritmetika stok | 140/140 lulus |
| Migration lama | 20/20 identik |
| Manifest Composer/npm dan Postman | JSON dapat diparse |
| Feature test khusus SPA | 0/9 dieksekusi, vendor/autoload.php tidak ditemukan |
| Feature test kumulatif | 0/119 dieksekusi |
| Artisan route:list | Terblokir |
| npm install offline | ENOTCACHED |
| npm run build | vite: not found |
| Vue SFC compilation, browser navigation, CSS, responsiveness, HMR, CSRF actual, role scope/database | Belum diuji runtime |

`tests/static/spa.mjs` menguji grouping 9 status, affordance tindakan berdasarkan can_work/status, filter URL, tanggal, mock PATCH, CSRF header, referrer origin root, serta penanganan error 401/403/404/419/422/429. Tidak menguji Vue DOM, navigasi router atau server. `tests/Feature/SpaTest.php` berisi sembilan metode: guest/Blade login, monitoring props, Inertia JSON navigation, proteksi role, halaman kanban/tracking, detail ownership, session API scope, PATCH workflow dengan CSRF serta transisi invalid, akun nonaktif. Hasil yang diharapkan bukan hasil aktual. Uji browser checklist ada di TAHAP09-CHANGES.md.

Log: `php-lint.txt`, `js-lint.txt`, `TAHAP09-vue-script-lint.txt`, `TAHAP09-static-tests.txt`, `runtime-attempt.txt`, `TAHAP09-source-check.txt`. Dependency resolution dan lockfile belum tersedia. PHP 8.4.24 masih di bawah baseline Modul 6; upgrade patch PHP sebelum penggunaan. Tidak ada hasil build atau pengujian runtime yang dikarang.
