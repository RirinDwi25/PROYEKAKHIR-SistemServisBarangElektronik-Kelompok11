# ServiceHub — Tahap 02: Authentication, RBAC dan UI

Sistem Informasi Servis Barang Elektronik · Proyek Akhir UAS Praktikum PBWL · Kelompok 11.

Repository target: `PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11`  
Anggota: [isi nama anggota Kelompok 11]  
Repository URL: [belum tersedia]  
Hosting: [belum dideploy; isi URL aktual pada tahap 12]

Tahap 02 kumulatif: 15 tabel bisnis dan fondasi Tahap 01 tetap ada; ditambahkan autentikasi session, role/permission, manajemen akun dan dashboard berbasis data. CRUD master, workflow servis, inventory, pembayaran, REST API, SPA dan deploy belum tersedia sebagai fitur operasional. Dashboard hanya menampilkan ringkasan database; data seeder adalah data fiktif.

## Persyaratan

Windows, Laragon, PHP 8.4, Composer 2, Node.js 22.12+ pada major 22, MySQL. Aktifkan PHP `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `dom`, `xml`, `ctype`, `tokenizer`, `zip` (disarankan). Untuk test default, aktifkan `pdo_sqlite` dan `sqlite3`; PostgreSQL lokal memerlukan `pdo_pgsql`.

## A. Instalasi baru

Ekstrak ZIP ke `C:\laragon\www\servicehub` (file `artisan` harus langsung di dalamnya). Buka Laragon, Start All; buka terminal PowerShell VS Code di folder tersebut.

```powershell
cd C:\laragon\www\servicehub
php -v
composer --version
node -v
npm.cmd -v
```

Buat database melalui phpMyAdmin (gunakan database berbeda jika sudah berisi aplikasi lain):

```sql
CREATE DATABASE IF NOT EXISTS servicehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```powershell
Copy-Item .env.example .env
composer validate --no-check-lock
composer install
composer check-platform-reqs
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed
npm.cmd install
npm.cmd run build
php artisan route:list
php artisan serve
```

Jalankan perintah satu per satu dan berhenti jika ada error. Default `.env` menggunakan `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=servicehub`, `DB_USERNAME=root`, `DB_PASSWORD=`. Sesuaikan port/password sesuai Laragon. Buka http://127.0.0.1:8000. Jika pakai virtual host, document root harus `public/`.

## B. Upgrade dari Tahap 01 tanpa menghapus data

1. Hentikan `php artisan serve`/Vite. Backup folder proyek dan export database `servicehub` di phpMyAdmin. Simpan `.env` dan APP_KEY lama; jangan unggah ke GitHub.
2. Rename folder lama (contoh `servicehub-tahap01-backup`). Ekstrak folder `servicehub` dari ZIP Tahap 02. Salin `.env` lama ke folder baru. Jika lockfile dari Tahap 01 tersedia, salin juga `composer.lock` dan `package-lock.json` ke folder baru; jangan menyalin vendor/node_modules kecuali sebagai cache lokal yang diketahui benar.
3. Jalankan dari folder baru:

```powershell
composer update laravel/breeze spatie/laravel-permission --with-all-dependencies
composer check-platform-reqs
php artisan config:clear
php artisan migrate
php artisan db:seed
npm.cmd install
npm.cmd run build
php artisan route:list
php artisan serve
```

Jika tidak ada `composer.lock` lama, gunakan `composer install` (resolusi baru). Jangan jalankan `key:generate` jika APP_KEY lama sudah terisi. Jangan gunakan `migrate:fresh`, reset database, atau rollback seluruh migration. Migration baru hanya membuat tabel permission. `db:seed` memberi role pada akun demo Tahap 01 yang masih role-less dan password demo masih cocok; data transaksi lama tidak dihapus. Bila password akun demo telah diubah sebelum upgrade, tetapkan role secara manual dengan Tinker setelah memverifikasi identitas akun. Seeder tidak mengubah role akun yang sudah memiliki role. Akun demo hanya dibuat pada local/testing. Jangan menjalankan perintah seed demo pada produksi.

## Akun demo lokal

| Role | Email | Password |
|---|---|---|
| Admin | admin@servicehub.test | ServiceHubDemo!2026 |
| Staff | staff@servicehub.test | ServiceHubDemo!2026 |
| Technician | technician@servicehub.test | ServiceHubDemo!2026 |
| Customer | customer@servicehub.test | ServiceHubDemo!2026 |

Login: `/login`. Daftar: `/register`. Dashboard umum: `/dashboard` mengarahkan ke dashboard role. Profil: `/profile`. Manajemen pengguna hanya admin: `/admin/users`. Password demo hanya untuk lokal; tidak digunakan pada production. Gunakan password sendiri untuk registrasi atau akun baru. Akun nonaktif tidak dapat login. Admin tidak dapat mengubah akses dirinya sendiri. Pelanggan tidak dapat dipromosikan menjadi akun internal; buat akun internal terpisah jika dibutuhkan.

## Dependency dan Breeze

`laravel/framework ^13.0`, `laravel/breeze ^2.4.2` (dev), `spatie/laravel-permission ^8.0`, PHP 8.4; Vite 7 dan Tailwind 3.4 dipertahankan. Metadata package menunjukkan dukungan Laravel 13. Resolusi dependency nyata, termasuk composer.lock, belum dapat diperiksa di lingkungan pembuat ZIP. Jangan menggunakan `--ignore-platform-reqs`.

Breeze adalah generator scaffolding; file autentikasi pada ZIP ini disusun mengikuti arsitektur Breeze Blade (AuthenticatedSessionController, LoginRequest, RegisteredUserController, routes/auth.php) dan disesuaikan dengan kebutuhan ServiceHub. Package dideklarasikan, tetapi perintah `breeze:install blade` belum bisa dieksekusi di lingkungan pembuat ZIP. **Jangan menjalankan `breeze:install` pada proyek kumulatif ini**, karena generator dapat menimpa file yang sudah disesuaikan. Untuk membuktikan proses instalasi scaffold sesuai modul, jalankan generator pada proyek Laravel 13 sementara yang terpisah, lalu bandingkan dengan file ServiceHub. Reset password melalui email, verifikasi email, dan penghapusan akun mandiri tidak termasuk target Tahap 02. Migration Spatie memakai schema default non-teams yang setara dengan kebutuhan package; jangan publish migration Spatie duplikat.

## Pengujian

```powershell
php artisan config:clear
php artisan test
```

Default menggunakan SQLite memory, session/cache array. TestCase menolak database non-test dan DB_URL. Untuk lintas MySQL/PostgreSQL, gunakan server lokal dan database kosong khusus `servicehub_test`; contoh lihat `docs/TAHAP01-README.md`. Jangan menjalankan test terhadap database kerja atau Supabase production. Pastikan `php artisan route:list` sukses dan `public/build/manifest.json` terbentuk.

Skenario manual: buka `/login`, login masing-masing role, cek dashboard dan menu; coba akses `/admin/users` sebagai staff (403); registrasi customer baru, cek hubungan `customers.user_id`; ubah profil dan password; admin buat akun staff baru, nonaktifkan dan coba login; admin tidak boleh menonaktifkan/mengubah role sendiri; customer tidak boleh melihat data pelanggan lain. Coba lima login salah lalu login benar (sementara ditolak); tunggu cooldown. Uji remember me menggunakan browser asli.

## Dokumentasi

- `docs/TAHAP02-CHANGES.md`: arsitektur, scope, keputusan dan pemetaan materi.
- `docs/TESTING.md`: hasil aktual dan batasan runtime.
- `docs/FILES.md`: daftar file kumulatif.
- `docs/ERD.md`: ERD bisnis dari Tahap 01; tambahan RBAC di `docs/TAHAP02-CHANGES.md`.
- `docs/MODUL-1-2.md`: pemetaan fondasi.
- `docs/TAHAP01-*`: arsip catatan tahap sebelumnya.

## Catatan keamanan

Login dibatasi per email+IP dan rute, sesi diregenerasi, logout menginvalidasi sesi, password menggunakan cast hashed. Guard web dan permission web konsisten. Registrasi memakai transaksi dan tidak mengaitkan histori walk-in. Menu dibatasi `@role`, `@can` dan route dibatasi auth/role/permission/Gate/Policy. Pengubahan role dan status memakai transaksi dan lock pada role admin; admin terakhir tidak bisa diturunkan/nonaktif. Sesi database dicabut saat role berubah/nonaktif; remember token dirotasi. Tidak ada akses penghapusan user atau permission arbitrer. Policy kepemilikan servis sudah disiapkan; dashboard juga query-scoped. Proteksi API, audit keamanan menyeluruh dan deployment merupakan tahap selanjutnya.

Pada production nanti gunakan `APP_DEBUG=false`, HTTPS, `SESSION_SECURE_COOKIE=true`, session database dan kredensial lingkungan terpisah. Jangan gunakan seeder demo, jangan commit `.env`, vendor, node_modules, log atau kredensial. Setup admin production akan dilakukan secara terkontrol pada tahap deploy.
