# Pemasangan Tahap 1 — Windows/Laragon

Paket ini adalah overlay, bukan Laravel skeleton lengkap. Jangan menggunakannya pada proyek lama tanpa review. Ekstrak ZIP ke folder terpisah, lalu salin isi folder ServiceHub-Tahap-1 ke root Laravel baru (termasuk dotfiles), jangan menimpa .env atau .git. Jalankan semua perintah berikut dari terminal Laragon/PowerShell.

## 1. Buat proyek baru

```powershell
cd C:\laragon\www
composer create-project laravel/laravel servicehub "^13.0" --no-scripts
cd servicehub
composer require "laravel/sanctum:^4.0" "spatie/laravel-permission:^7.0"
```

Salin overlay setelah composer require selesai. Laravel skeleton menyediakan migration users, sessions, cache, jobs, dan file framework lain. Jangan hapus migration bawaan. Setelah salin:

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
composer check-platform-reqs
php artisan --version
```

Jika .env sudah ada dan berisi konfigurasi yang dibutuhkan, jangan copy paksa; sesuaikan manual. Pastikan migration package hanya satu per tabel. Tidak perlu menjalankan install:api sekarang; route API dan middleware baru di tahap selanjutnya. Role/permission dan akun demo autentikasi dibuat Tahap 2. User model sudah memakai trait kedua package.

## 2. Buat database

Di phpMyAdmin (Laragon Start All), buat dua database baru:

```sql
CREATE DATABASE IF NOT EXISTS servicehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS servicehub_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Konfigurasi .env sesuai .env.example; jika MySQL password/port berbeda, sesuaikan. Jangan gunakan database proyek sebelumnya. MySQL minimum 8.0.16 agar CHECK enforced. Timestamp disimpan UTC; config/servicehub.php menyimpan timezone bisnis.

```powershell
php artisan config:clear
php artisan db:show
php artisan migrate
php artisan migrate:status
php artisan db:seed
php artisan db:seed
php artisan tinker
```

Di Tinker:

```php
\App\Models\DeviceCategory::count(); // target 6
\App\Models\Customer::with('devices')->first();
exit
```

## 3. Build

Gunakan versi frontend bawaan skeleton Laravel 13; vite.config.js overlay hanya memasang Laravel plugin dan CSS murni. Jangan downgrade dependency tanpa alasan.

```powershell
npm.cmd install
npm.cmd run build
Test-Path public/build/manifest.json
php artisan serve
```

Buka http://127.0.0.1:8000. Target: halaman ServiceHub berwarna biru tanpa error. Ini halaman smoke test, bukan landing page final.

## 4. Testing terisolasi

```powershell
Copy-Item .env .env.testing
```

Edit .env.testing: APP_ENV=testing, DB_DATABASE=servicehub_test, CACHE_STORE=array, SESSION_DRIVER=array. Di phpunit.xml, hapus override DB_CONNECTION=sqlite dan DB_DATABASE=:memory: bila ada. Pastikan tidak ada DB_URL yang mengarah ke database lain. Jalankan hanya setelah nama database test diverifikasi.

```powershell
php artisan config:clear
php artisan db:show --env=testing
php artisan migrate --env=testing
php artisan migrate:rollback --env=testing --step=1
php artisan migrate --env=testing
php artisan test --filter=FoundationTest
```

Ulangi pada PostgreSQL test yang terisolasi (database berakhiran _test), bukan production. Jangan migrate:fresh pada database aktif. Factory adalah fixture pengujian skema, bukan pengganti aturan transaksi bisnis; factory finansial/inventory tidak membuktikan integritas lintas baris.

## 5. Git (user melakukan sendiri)

Buat repository kosong (tanpa README/gitignore) pada GitHub bernama PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11.

```powershell
git status
git init
git branch -M main
git add .
git diff --cached --stat
git diff --cached --name-only
git commit -m "feat: establish ServiceHub project foundation"
git remote add origin https://github.com/USERNAME/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11.git
git push -u origin main
```

Ganti USERNAME. Jika origin sudah ada, gunakan git remote -v dan jangan menimpa remote yang salah. Pastikan .env/.env.testing/vendor/node_modules tidak ikut commit. composer.lock dan package-lock.json harus ikut commit.

## 6. Deployment smoke test

Buat project Supabase kosong untuk ServiceHub. Gunakan connection string Session pooler port 5432 untuk migration dari lokal; buat salinan .env bernama .env.production, ubah APP_ENV=production, APP_DEBUG=false, DB_CONNECTION=pgsql, DB_HOST/DB_USERNAME/DB_PASSWORD berdasarkan dashboard, DB_PORT=5432, DB_DATABASE=postgres, DB_SSLMODE=require. Pastikan database tujuan benar-benar baru dan terpisah. Buat APP_KEY production unik dengan php artisan key:generate --show; salin nilainya ke .env.production dan Vercel. Pastikan .env.production tidak di-commit. Jalankan php artisan config:clear lalu php artisan db:show --env=production sebelum php artisan migrate --env=production --force dan php artisan db:seed --env=production --force. Seeder production hanya kategori, bukan pelanggan demo. Hapus atau amankan file kredensial lokal setelah selesai.

Vercel: import GitHub repo; Framework Preset Other; Root Directory root proyek; Node 22.x; Build Command npm ci && npm run build; Output Directory public. Runtime komunitas di vercel.json mengikuti Modul 7. Isi Environment Variables APP_ENV=production, APP_DEBUG=false, APP_KEY, APP_URL=https://URL-ASLI, DB_CONNECTION=pgsql, DB_HOST, DB_PORT=6543, DB_DATABASE=postgres, DB_USERNAME, DB_PASSWORD, DB_SSLMODE=require, SESSION_DRIVER=database, CACHE_STORE=database, SESSION_SECURE_COOKIE=true, QUEUE_CONNECTION=sync, LOG_CHANNEL=stderr. Pada transaction pooler, tambahkan opsi PDO::ATTR_EMULATE_PREPARES => true pada koneksi pgsql di config/database.php (jangan menimpa opsi lain); gunakan session pooler jika mode transaksi belum kompatibel. Session pooler dipakai sebagai fallback awal sesuai hasil pengujian, bukan direct connection IPv6. Jangan migrate otomatis pada setiap request/deploy. Pastikan build manifest tersedia juga untuk PHP function; Vercel runtime packaging belum diuji, bila manifest tidak tersedia perlu penyesuaian composer vercel hook atau strategi aset yang telah diverifikasi. Jangan menyatakan deployment sukses sebelum GET /, akses CSS/JS, /up (jika tersedia), dan koneksi DB benar-benar diuji. Konfigurasi Vercel disediakan sebagai kandidat, bukan jaminan.
