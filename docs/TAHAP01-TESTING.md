# Laporan pengujian aktual — Tahap 01

Lingkungan pembuat ZIP: Linux, PHP 8.4.24, Node 22.16.0, npm 10.9.2. Bukan Laragon/Windows.

| Pemeriksaan | Hasil aktual |
|---|---|
| PHP lint (55 file PHP source dan Artisan, tidak termasuk Blade) | Lulus: tidak ada syntax error |
| node --check (4 file JS/config) | Lulus |
| Composer | Tidak tersedia (exit 127) |
| Packagist HTTPS | DNS gagal, curl exit 6 |
| npm install offline | Gagal ENOTCACHED; autoprefixer tidak ada dalam cache |
| PDO::getAvailableDrivers() | [] — tidak ada driver PDO database |
| php artisan --version | Gagal exit 255, vendor/autoload.php tidak tersedia |
| Routing, Blade, migration, rollback, seeder, relasi, query scope, constraint, koneksi MySQL/PostgreSQL | Belum bisa dijalankan |
| Production asset build | Belum bisa dijalankan |
| composer.lock dan package-lock.json | Belum dihasilkan; tidak membuat lockfile fiktif |

Test suite yang disediakan: 6 feature test methods, mencakup route/headers, seed idempotensi dan relasi, factory, FK kepemilikan, unique ticket, serta siklus migrate/rollback/migrate. Tidak ada klaim test suite lulus. Jalankan langkah README di Laragon untuk verifikasi.

Log mentah: `php-lint.txt` dan `runtime-attempt.txt` di folder docs. Log runtime menunjukkan kendala lingkungan, bukan diagnosis kegagalan aplikasi setelah instalasi.
