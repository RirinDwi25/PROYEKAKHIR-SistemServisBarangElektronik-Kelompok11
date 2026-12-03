# ServiceHub — Tahap 01: Foundation & Database

Sistem Informasi Servis Barang Elektronik · Proyek Akhir UAS Praktikum PBWL · Kelompok 11.

Tahap 01 menyediakan kerangka aplikasi Laravel 13, halaman publik sederhana dan fondasi database. **Belum merupakan aplikasi servis operasional:** autentikasi, RBAC, CRUD, workflow, pembayaran, API dan SPA belum diimplementasikan. Data demo adalah fixture pengujian, bukan fitur yang sudah dapat dijalankan melalui UI.

Repository target: `PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11`  
Anggota: [isi nama anggota Kelompok 11]  
Hosting: [belum dideploy — isi URL aktual pada tahap 12]  
Repository URL: [belum tersedia]

## Persyaratan

- Windows + Laragon; PHP 8.4 (CLI dan web harus menggunakan versi yang benar).
- Composer 2.x; Node.js 22 LTS (minimal 22.12 pada major 22), npm.
- MySQL/MariaDB lokal; ekstensi PHP `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `dom`, `xml`, `ctype`, `tokenizer`, `zip` (disarankan). Aktifkan `pdo_sqlite` dan `sqlite3` untuk pengujian default. `pdo_pgsql` untuk PostgreSQL.
- Koneksi internet pada instalasi pertama. Framework/dependency tidak disertakan.

## Instalasi dari awal (Laragon + PowerShell)

1. Ekstrak ZIP. Letakkan folder `servicehub` di `C:\laragon\www\servicehub`. Jangan membuat proyek Laravel baru di dalamnya. Buka Laragon, klik **Start All**; pastikan MySQL berjalan. Jika sudah ada proyek lain dengan nama servicehub, gunakan salinan terpisah dan jangan timpa file/database lama.
2. Buka terminal VS Code (PowerShell), di folder tersebut. Jalankan:

```powershell
cd C:\laragon\www\servicehub
php -v
composer --version
node -v
npm.cmd -v
php -m
```

3. Buat database kosong `servicehub` lewat phpMyAdmin/HeidiSQL (atau jalankan SQL di tab SQL):

```sql
CREATE DATABASE IF NOT EXISTS servicehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jika database tersebut berisi proyek lama, jangan melakukan rollback/fresh; gunakan database baru untuk instalasi percobaan, lalu sesuaikan `DB_DATABASE`.

4. Buat konfigurasi lokal:

```powershell
Copy-Item .env.example .env
```

Edit `.env` sesuai MySQL Laragon: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=servicehub`, `DB_USERNAME=root`, `DB_PASSWORD=`. Ubah port/password jika berbeda. Jangan commit `.env`.

5. Pasang dependency (lockfile belum dibuat di lingkungan pembuat ZIP karena Composer/DNS tidak tersedia):

```powershell
composer validate --no-check-lock
composer install
composer check-platform-reqs
php artisan --version
php artisan key:generate
```

`composer install` tanpa `composer.lock` akan melakukan resolusi dan menghasilkan lockfile. Simpan lockfile yang berhasil dibuat untuk tahap berikutnya. Jangan gunakan `--ignore-platform-reqs`.

6. Migrasikan database dan isi data dummy lokal:

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan migrate:status
php artisan route:list
```

7. Pasang dan build frontend:

```powershell
npm.cmd install
npm.cmd run build
```

`npm.cmd` menghindari masalah ExecutionPolicy `npm.ps1` pada PowerShell tanpa mengubah kebijakan keamanan Windows. Simpan `package-lock.json` hasil instalasi. Build menghasilkan `public/build/manifest.json`.

8. Jalankan aplikasi:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk hot reload, buka terminal kedua di folder yang sama dan jalankan `npm.cmd run dev` (opsional). Jika memakai host virtual Laragon, arahkan document root ke folder `public`, bukan root proyek.

### Hasil yang diharapkan

- Beranda menampilkan identitas ServiceHub, alur pelayanan konseptual, dan kategori Laptop, Smartphone, Televisi yang diambil dari database.
- `/tentang` menampilkan informasi proyek; `/up` health check bawaan Laravel.
- Tidak ada tombol login atau transaksi palsu. Login baru ditambahkan pada tahap 02.
- Seeder membuat 4 akun dummy yang belum memiliki role/permission, 2 pelanggan (1 tanpa akun), 3 perangkat, 3 tiket, 2 jenis layanan, 2 spare part, dan 1 pembayaran lunas. Semua alamat email berakhiran `.test`; data bersifat fiktif. Password demo lokal `ServiceHubDemo!2026` di-hash melalui cast model; tidak ada endpoint login tahap ini. Seeder hanya berjalan di environment local/testing, dan menghindari pengulangan dataset jika tiket demo pertama sudah ada.

## Pengujian

Jalankan dari folder proyek setelah instalasi dependency. Pastikan PDO SQLite aktif untuk konfigurasi default testing:

```powershell
php artisan config:clear
php artisan test
```

Test suite menggunakan SQLite `:memory:` dan session/cache array secara default. Guard dalam TestCase menolak DB_URL dan database yang tidak berakhiran `_test` (selain SQLite memory). Untuk membuktikan lintas database, buat **database terpisah** bernama `servicehub_test` pada masing-masing server lokal. Contoh MySQL di PowerShell:

```powershell
$env:DB_CONNECTION='mysql'
$env:DB_DATABASE='servicehub_test'
$env:DB_HOST='127.0.0.1'
$env:DB_PORT='3306'
$env:DB_USERNAME='root'
$env:DB_PASSWORD=''
php artisan test
```

Untuk PostgreSQL lokal, buat `servicehub_test` menggunakan pgAdmin/psql, aktifkan `pdo_pgsql`, lalu ganti `DB_CONNECTION=pgsql`, `DB_PORT=5432`, dan username/password sesuai server lokal. Jangan pernah menunjuk Supabase production untuk testing. Setelah selesai, hapus environment override atau tutup terminal:

```powershell
Remove-Item Env:DB_CONNECTION, Env:DB_DATABASE, Env:DB_HOST, Env:DB_PORT, Env:DB_USERNAME, Env:DB_PASSWORD -ErrorAction SilentlyContinue
```

Test migration memakai migrate:fresh dan rollback hanya dalam database test. **Jangan jalankan migrate:fresh pada database production atau data kerja.**

### Memeriksa relasi dengan Tinker

```powershell
php artisan tinker
```

```php
\App\Models\ServiceOrder::withDetails()->get();
\App\Models\Customer::with(['user','devices'])->get();
\App\Models\SparePart::lowStock()->get();
\App\Models\ServiceOrder::where('ticket_number','SH-DEMO-001')->firstOrFail()->spareParts;
exit
```

## Dokumen

- [ERD](docs/ERD.md) — Mermaid, dapat dirender di GitHub.
- [Matriks Modul 1–2](docs/MODUL-1-2.md).
- [Hasil pengujian aktual & kendala](docs/TESTING.md).
- [Daftar file](docs/FILES.md).
- [Keputusan arsitektur](docs/FOUNDATION.md).

## Alur aplikasi final (rencana)

Customer/staff mengajukan servis → staff menerima barang → penugasan teknisi → diagnosis dan estimasi → persetujuan pelanggan → perbaikan/pemakaian spare part → penyelesaian → pembayaran manual → verifikasi → invoice → penyerahan. Status pembayaran dipisahkan dari status servis. Semua tindakan bisnis akan dibangun pada tahap berikutnya sesuai Master Prompt.

## Jika terjadi error

- `vendor/autoload.php` tidak ditemukan: Composer belum berhasil; ulangi `composer install` setelah mengatasi error (jangan menjalankan Artisan dulu).
- `could not find driver`: aktifkan ekstensi PDO yang sesuai melalui menu PHP Extensions Laragon, restart, periksa `php -m`.
- `Unknown database`: buat database dulu dan pastikan `.env` benar.
- `Vite manifest not found`: jalankan `npm.cmd install` dan `npm.cmd run build` atau `npm.cmd run dev`.
- Timeout Packagist/npm: cek DNS, jaringan/proxy/firewall; jangan menonaktifkan TLS atau memakai mirror tidak tepercaya.
