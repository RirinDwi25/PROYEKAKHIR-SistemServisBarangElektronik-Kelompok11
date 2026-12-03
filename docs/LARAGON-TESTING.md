# Panduan pengujian Laragon — Tahap 10

**Jangan gunakan database production, database kerja `servicehub`, Supabase, atau tunnel ke server production untuk test.** Suite menggunakan RefreshDatabase dan MigrationTest menghapus tabel pada database testing. Backup source dan database lama terlebih dahulu. Pengujian hanya terhadap ServiceHub milik sendiri.

## 1. Instalasi dan pemeriksaan lingkungan

Ekstrak `ServiceHub-Tahap-10.zip` ke `C:\laragon\www\servicehub` setelah backup folder lama. Salin `.env` lama dengan APP_KEY yang sama untuk aplikasi lokal; jangan menyalin vendor, node_modules, public/build atau config cache lama. Bila Tahap 09 memiliki lockfile yang benar-benar mencakup dependency Inertia, salin composer.lock dan package-lock.json. Bila belum ada lockfile, buat lewat instalasi aktual. Jangan menyalin lockfile usang dari tahap sebelum Inertia dan jangan membuat lockfile manual.

Di terminal PowerShell VS Code:

```powershell
cd C:\laragon\www\servicehub
php -v
php --ini
php -m
composer --version
node -v
npm.cmd -v
```

PHP 8.4.27 atau patch lebih baru pada seri 8.4 sesuai baseline Modul 6, Composer 2, Node 22.12+ pada seri 22. Aktifkan `pdo_mysql`, `pdo_sqlite`, `sqlite3`, `pdo_pgsql` (untuk test PG), `mbstring`, `dom`, `xml`, `xmlwriter`, `openssl`, `fileinfo`, `curl`, `ctype`, `tokenizer`, dan extension lain yang diminta Composer (misalnya zip untuk archive). `php --ini` menunjukkan php.ini CLI yang benar. Restart Laragon/terminal setelah mengganti PHP/ext. Periksa koneksi internet ke Packagist/npm; jangan menggunakan `--ignore-platform-reqs`.

```powershell
composer validate --no-check-lock
composer install
composer validate
composer check-platform-reqs
composer audit
```

Jika lockfile lama tidak mencakup Inertia, ikuti upgrade Tahap 09 (`composer update inertiajs/inertia-laravel --with-all-dependencies` jika hanya Inertia yang belum ada). Jika dependency lain belum tercakup, selesaikan upgrade terkait sesuai README dan validasi ulang. Simpan lockfile aktual setelah sukses. Untuk frontend:

```powershell
# Jika package-lock.json BELUM ada atau masih dari sebelum Vue/Inertia:
npm.cmd install
# Setelah package-lock.json sinkron dengan package.json:
npm.cmd ci
npm.cmd audit
npm.cmd run build
```

Jika `npm ci` gagal karena lockfile belum ada, jalankan install dulu, bukan membuat file kosong. Setelah build cek `public/build/manifest.json` (app.css, app.js, inertia.js). Hentikan Vite dev server dan hapus hanya `public/hot` yang stale jika perlu. Jangan abaikan security advisory atau gunakan `npm audit fix --force` tanpa review.

## 2. Database kerja lokal dan smoke test

Laragon Start All. Pastikan `.env` lokal menunjuk database yang benar (`DB_CONNECTION=mysql`, `DB_DATABASE=servicehub`, `APP_ENV=local`, `APP_DEBUG=false`). Jika baru pertama instalasi, buat DB lokal dan salin .env.example lalu `php artisan key:generate`; jangan regenerasi APP_KEY yang sudah ada. Setelah backup:

```powershell
php artisan config:clear
php artisan migrate:status
php artisan migrate
php artisan servicehub:security-check
php artisan route:list
```

Jika database kosong, `php artisan db:seed` untuk data demo lokal. Untuk database yang berasal dari tahap sebelumnya tidak perlu reseed demo; permission seeder hanya bila upgrade sebelumnya belum dijalankan. Tidak ada migration atau permission baru Tahap 10. **Jangan menjalankan migrate:fresh pada database kerja.**

## 3. Test default SQLite in-memory (direkomendasikan pertama)

`phpunit.xml` memaksa APP_ENV=testing, DB_CONNECTION=sqlite, DB_DATABASE=:memory:, DB_URL kosong, session/cache array, APP_KEY test-only. Tidak perlu membuat file database. Jangan mengubah konfigurasi default untuk menunjuk database kerja.

```powershell
php artisan config:clear
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
php artisan test
```

Alternative: `php vendor/bin/phpunit --configuration=phpunit.xml`. Pastikan output driver tersedia `php -r 'print_r(PDO::getAvailableDrivers());'`. Hasil PHPUnit aktual perlu dicatat (jumlah tests/assertions, failed, skipped). `--filter=RegressionAuditTest` untuk tujuh skenario tambahan. `--filter=MigrationTest` hanya di konfigurasi test. Test guard menolak cached config dan konfigurasi berbahaya.

## 4. Test MySQL dan PostgreSQL lokal

Lakukan setelah test SQLite berhasil, pada DB kosong khusus testing. Buat DB dan user dengan hak terbatas; placeholder password di bawah harus diganti sendiri, jangan commit. Login sebagai admin DB lokal hanya untuk provisioning. SQL MySQL:

```sql
CREATE DATABASE servicehub_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'servicehub_test'@'127.0.0.1' IDENTIFIED BY 'GANTI_PASSWORD_TEST';
GRANT ALL PRIVILEGES ON servicehub_test.* TO 'servicehub_test'@'127.0.0.1';
```

Jika MySQL mencocokkan akun localhost, buat user lokal `@localhost` dengan password test yang sama dan grant hanya pada DB test; jangan berikan hak global. Untuk PostgreSQL lokal gunakan pgAdmin/psql dengan admin DB lokal:

```sql
CREATE ROLE servicehub_test LOGIN PASSWORD 'GANTI_PASSWORD_TEST' NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION;
CREATE DATABASE servicehub_test OWNER servicehub_test;
```

`CREATE DATABASE` PostgreSQL harus dijalankan sebagai statement standalone di luar transaction. User harus dapat membuat tabel dalam schema public pada DB testing; jika perlu, atur izin schema public pada DB test saja. Jangan sambungkan ke Supabase. Konfigurasi `phpunit.mysql.xml` memakai 127.0.0.1:3306 dan `phpunit.pgsql.xml` memakai 127.0.0.1:5432; jika port lokal berbeda, ubah hanya port setelah verifikasi server lokal, bukan host/user/database/schema.

Set password khusus di proses terminal tanpa memasukkannya ke source. Ulangi untuk tiap engine jika password berbeda:

```powershell
$secret = Read-Host 'Password user servicehub_test' -AsSecureString
$env:SERVICEHUB_TEST_DB_PASSWORD = [System.Net.NetworkCredential]::new('', $secret).Password
php vendor/bin/phpunit --configuration=phpunit.mysql.xml
Remove-Item Env:SERVICEHUB_TEST_DB_PASSWORD
# PostgreSQL (set password lagi)
$secret = Read-Host 'Password user servicehub_test PostgreSQL' -AsSecureString
$env:SERVICEHUB_TEST_DB_PASSWORD = [System.Net.NetworkCredential]::new('', $secret).Password
php vendor/bin/phpunit --configuration=phpunit.pgsql.xml
Remove-Item Env:SERVICEHUB_TEST_DB_PASSWORD
```

Setelah selesai hapus DB testing jika tidak lagi digunakan (melalui admin DB lokal, periksa nama dan host terlebih dahulu). Tidak perlu menjalankan migrate:fresh manual. Jangan menjalankan dua suite terhadap DB test yang sama secara bersamaan. Jangan melewati TestDatabaseGuard. Guard bukan pengganti privilege DB dan verifikasi host fisik; 127.0.0.1 tidak boleh berupa tunnel ke production.

## 5. Pengujian logika mandiri dan pemeriksaan source

```powershell
php tests/static/service-status.php
php tests/static/stock-math.php
php tests/static/bill-math.php
php tests/static/csv-guard.php
php tests/static/security-config.php
php tests/static/test-db-guard.php
node tests/static/api-client.mjs
node tests/static/spa.mjs
# Opsional jika Python 3 terinstal:
python tests/static/source-audit.py
```

Scanner memeriksa source ZIP bersih; bila sudah menginstal dependency atau membuat .env, checks `no local/generated file` wajar gagal karena project bukan lagi ZIP bersih. Jalankan scanner di salinan source bersih jika ingin menguji packaging. Pengujian JS memakai mock Fetch; tidak membuktikan browser/HTTP runtime.

## 6. Uji browser dan alur end-to-end

Setelah instalasi/migration/build berhasil, jalankan `php artisan serve`, buka `http://127.0.0.1:8000`. Gunakan DB dev lokal terpisah dari production dan buat data demo/test. Empat akun demo lokal: admin/staff/technician/customer @servicehub.test, password ServiceHubDemo!2026 (kecuali telah diganti). Jangan pernah mengaktifkan demo pada production.

| Skenario | Hasil yang diharapkan | Status awal |
|---|---|---|
| Login, logout, remember, daftar customer, ubah profil/password | Role customer otomatis, akun nonaktif ditolak, hash/token/session benar | NOT RUN |
| Admin, staff, technician, customer dan menu | Dashboard sesuai role; route ilegal 403 | NOT RUN |
| CRUD pelanggan/kategori/perangkat/jasa/akun/spare part | Validasi, owner, FK, search/filter/sort/pagination sesuai | NOT RUN |
| Ajukan, terima, assign, diagnosis, estimasi | Tiket unik, status dan histori tercatat | NOT RUN |
| Tolak estimasi/revisi, persetujuan ulang, pembatalan | State backend sah; revisi mengunci pengerjaan | NOT RUN |
| Mutasi stok, pemakaian, return | Tidak negatif/duplikat; snapshot harga | NOT RUN |
| Pembayaran tunai/transfer/QRIS, verifikasi/koreksi | Nominal backend, revisi anti-duplikasi, bukti privat | NOT RUN |
| Invoice dan serah terima | Hanya selesai + paid dapat delivered, cetak sesuai nominal | NOT RUN |
| Dashboard empat role dan grafik Chart.js | Count/sum/groupBy sesuai query DB, statistik tidak bocor | NOT RUN |
| Lima laporan, period/status, print dan CSV | Filter/otorisasi benar, jumlah cocok DB | NOT RUN |
| Postman Collection | Login, Bearer Token, CRUD, revoke, 401/403/404/422/429 | NOT RUN |
| Fetch `/klien` | GET/POST/PUT/DELETE, loading/empty/error, CSRF | NOT RUN |
| SPA monitor/kanban/tracking/detail | X-Inertia, Fetch REST, filter/pagination/back-forward, aksi sah saja | NOT RUN |
| Security | Uji SecurityAuditTest, CSP pada HTTPS lokal, cookie, proof download, .env tidak terpapar | NOT RUN |
| Responsivitas | Desktop 1440 px, tablet 768 px, mobile 375 px; no horizontal overflow luar tabel, menu dan input berfungsi | NOT RUN |
| Browser console/network | Tidak ada error JS/CSS, asset 200, CSRF dan session bekerja | NOT RUN |

Uji concurrency terpisah pada **dua session lokal** dengan DB MySQL/PG testing yang sama namun bukan ketika suite PHPUnit berjalan: stok awal 1, dua permintaan sah berbeda untuk komponen tersebut, hanya satu boleh sukses; replay UUID tidak mengurangi stok lagi. Dua request verifikasi pembayaran dengan revision sama hanya satu boleh berhasil. Uji pengembalian paralel. Periksa saldo, histori, dan tagihan langsung di DB test; jangan menggunakan production. PHPUnit sequential test tidak membuktikan row locking.

Untuk setiap tes isi hasil aktual (PASS/FAIL/NOT RUN), tanggal, driver, versi paket, output/error, bukti screenshot lokal jika tersedia. Jangan nyatakan siap production jika masih ada kegagalan/NOT RUN pada alur utama. Deployment, CI/CD, provisioning admin production, Supabase/RLS dan Vercel berada di tahap berikutnya, bukan Tahap 10.
