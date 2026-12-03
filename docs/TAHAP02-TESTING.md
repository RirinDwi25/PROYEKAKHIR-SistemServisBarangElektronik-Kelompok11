# Hasil pengujian aktual — Tahap 02

Lingkungan Linux, PHP 8.4.24, Node 22.16.0, npm 10.9.2. Bukan Laragon.

| Pemeriksaan | Hasil aktual |
|---|---|
| PHP lint: 79 file PHP non-Blade termasuk artisan | Lulus, tidak ada syntax error |
| JavaScript syntax check: 4 file | Lulus |
| JSON composer.json dan package.json | Lulus parsing |
| Perbandingan dengan ZIP Tahap 01 | Lulus: 37 file kritis identik (16 migration lama, factory dan model bisnis selain User) |
| Composer | Tidak tersedia, exit 127 |
| Packagist HTTPS | Gagal DNS, exit 6 |
| Unduhan source Breeze | Gagal resolusi host, exit 28 |
| php artisan test | Tidak dapat mulai, vendor/autoload.php tidak tersedia, exit 255 |
| PDO database drivers | Tidak ada |
| npm install offline | Gagal ENOTCACHED, autoprefixer tidak ada dalam cache |
| Build Vite, Blade render, route list, migration, rollback dan koneksi DB | Belum dapat diuji |
| Auth, RBAC, remember me, rate limit, akun nonaktif, role, policy | Test disediakan; belum dapat dieksekusi |
| Lockfile Composer/npm | Belum dihasilkan; tidak dibuat secara fiktif |

22 metode feature test disediakan (6 dari Tahap 01, 16 baru). Tidak ada hasil pass PHPUnit yang diklaim. Pengujian baru mencakup registrasi atomik dan penolakan manipulasi role, login/logout/remember, rate limiter, akun nonaktif, profil/password, isolasi data dashboard, akses role dan permission, manajemen akun serta seeder berulang. Uji browser remember-me, responsivitas, dan konfirmasi modal juga masih diperlukan. Lock serialisasi perubahan administrator belum diuji secara concurrent di MySQL/PostgreSQL; uji self-deactivation tersedia. Migration lama tetap utuh, migration baru perlu diuji runtime.

Log aktual: `php-lint.txt`, `js-lint.txt`, `runtime-attempt.txt`. Catatan Tahap 01 diarsipkan terpisah. Jalankan panduan README pada Laragon untuk validasi penuh.
