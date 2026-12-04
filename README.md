# ServiceHub
### Sistem Informasi Servis Barang Elektronik

**Proyek Akhir UAS Praktikum Pemrograman Berbasis Web Lanjut (PBWL) — Kelompok 11**

> **Status rilis Tahap 12:** paket source kumulatif final, belum siap dinyatakan sepenuhnya layak dikumpulkan. Lockfile asli, hasil PHPUnit, build aktual, CI, dan hosting terverifikasi masih belum tersedia. Lihat [laporan testing](docs/TESTING-REPORT.md) dan [checklist rilis](docs/FINAL-AUDIT.md).

| Informasi | Isi |
|---|---|
| Aplikasi | ServiceHub |
| Kelompok | 11 |
| Mata kuliah | Praktikum Pemrograman Berbasis Web Lanjut |
| Anggota | [Isi daftar nama dan NIM seluruh anggota Kelompok 11 sebelum pengumpulan] |
| Repository | [PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11](https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11) — URL yang telah diberikan pengguna, belum diverifikasi akses/commit terbaru |
| Hosting | [Isi URL Vercel aktual setelah deployment terverifikasi; belum tersedia] |

## Deskripsi dan fitur utama
Aplikasi pengelolaan jasa servis elektronik yang mengintegrasikan data pelanggan, barang, teknisi, diagnosis, estimasi, pemakaian komponen, pembayaran dan penyerahan. Aplikasi memakai MPA Blade dan SPA Vue/Inertia dengan desain Simple Industrial Tech Dashboard: navy #1E293B, biru #2563EB, oranye #F59E0B, background #F8FAFC, font Plus Jakarta Sans. Tampilan browser belum diverifikasi.

- Authentication session, registrasi customer, RBAC empat role, pengelolaan akun aktif/nonaktif, profil.
- CRUD pelanggan, kategori, perangkat dan layanan; teknisi melalui akun internal.
- Pengajuan, penerimaan walk-in, penugasan, diagnosis, estimasi berversi, persetujuan, pengerjaan, pembatalan, tracking privat dan histori.
- Master inventory, mutasi stok, permintaan/pemakaian dan pengembalian komponen, snapshot harga dan peringatan stok minimum.
- Tagihan otomatis, pembayaran tunai/transfer/QRIS manual, bukti privat, verifikasi staff, koreksi admin, cetak invoice dan serah terima setelah lunas.
- Dashboard empat role dan grafik Chart.js, laporan transaksi/pendapatan/inventory/pemakaian/performa teknisi dengan filter, cetak dan CSV.
- REST API v1 Sanctum dengan CRUD perangkat, Postman, Fetch API; SPA monitoring, Kanban dan tracking.
- GitHub Actions matrix database dan konfigurasi Vercel/Supabase dengan staged deployment.

Daftar ini merupakan fitur yang memiliki source, bukan klaim bahwa semua fitur sudah lulus uji runtime.

## Role dan permission
| Role | Akses utama | Batas penting |
|---|---|---|
| Admin | Pengelolaan pengguna, master data, penugasan teknisi, inventory, koreksi pembayaran, dan laporan | Tidak melakukan verifikasi pembayaran sebagai staff dan tidak dapat menonaktifkan admin terakhir |
| Staff | Pengelolaan pelanggan, perangkat, penerimaan barang, penugasan teknisi, verifikasi pembayaran, dan penyerahan barang | Tidak mengelola role, harga master, atau laporan global |
| Technician | Diagnosis, estimasi biaya, progres pengerjaan, penggunaan spare part, dan penyelesaian servis | Hanya dapat mengerjakan transaksi yang ditugaskan |
| Customer | Pengelolaan perangkat sendiri, pengajuan servis, persetujuan estimasi, tracking, pembayaran, dan invoice | Tidak dapat mengakses atau mengubah data milik pengguna lain |

Pengaturan hak akses menggunakan Spatie Laravel Permission, Middleware, Gate, dan Policy.

Konfigurasi permission terdapat pada `config/servicehub.php`, sedangkan aturan otorisasi terdapat pada `app/Policies/` dan `app/Providers/AppServiceProvider.php`.

## Technology Stack

| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.4, Laravel 13, Eloquent ORM |
| Frontend | HTML, Laravel Blade, JavaScript |
| Styling | Tailwind CSS 3.4 |
| Single Page Application | Vue.js 3.5 dan Inertia.js 3 |
| Authentication | Laravel Breeze-style Authentication dan Laravel Sanctum |
| Authorization | Spatie Laravel Permission 8 |
| REST API | Laravel REST API, JSON, Fetch API |
| Data Visualization | Chart.js 4 |
| Build Tool | Vite 7 |
| Database Lokal | MySQL |
| Database Production | PostgreSQL melalui Supabase |
| Dependency Manager | Composer dan npm |
| Testing | PHPUnit dan Postman |
| CI/CD | GitHub Actions |
| Deployment | Vercel dan Supabase |
| Development Environment | Laragon dan Visual Studio Code |
| Version Control | Git dan GitHub |

### Desain Antarmuka

ServiceHub menggunakan konsep Simple Industrial Tech Dashboard dengan tampilan yang sederhana, modern, dan konsisten.

| Elemen | Spesifikasi |
|---|---|
| Primary Color | Navy — #1E293B |
| Secondary Color | Blue — #2563EB |
| Accent Color | Orange — #F59E0B |
| Background Color | #F8FAFC |
| Typography | Plus Jakarta Sans |
| Icon | Inline SVG bergaya Lucide |
| Interface | Light Dashboard |

## Arsitektur Sistem

ServiceHub menggunakan arsitektur Model-View-Controller (MVC) dengan tambahan Service Layer untuk memisahkan logika bisnis dari controller.

- Model: mengelola data dan relasi database menggunakan Eloquent ORM.
- View: menampilkan antarmuka menggunakan Blade dan Vue.js.
- Controller: menerima request dan mengatur response.
- Service: menjalankan logika bisnis aplikasi.
- Middleware: memeriksa authentication dan hak akses.
- Form Request: melakukan validasi data masukan.
- Policy: mengatur otorisasi terhadap resource.
- Resource: mengatur format response REST API.

Alur komunikasi sistem:

```text
User / Browser
      |
      v
Frontend (Blade / Vue.js)
      |
      v
Routes dan Middleware
      |
      v
Controller dan Validation
      |
      v
Service Layer
      |
      v
Model / Eloquent ORM
      |
      v
Database
```

## Persyaratan Instalasi

Pastikan perangkat telah memiliki:

- PHP 8.4 (baseline modul dan CI: minimal PHP 8.4.27).
- Composer 2.
- Node.js 22.12 atau versi lebih baru pada seri 22.
- npm.
- MySQL.
- Git.
- Laragon.
- Visual Studio Code.

Aktifkan ekstensi PHP yang diperlukan, seperti PDO MySQL, PDO SQLite, PDO PostgreSQL, mbstring, dom, xml, xmlwriter, curl, fileinfo, openssl, sodium, intl, dan zip sesuai kebutuhan instalasi dan pengujian.

## Instalasi Lokal Menggunakan Laragon

### 1. Clone Repository

Buka Laragon, kemudian jalankan Apache dan MySQL melalui menu Start All.

Buka terminal dan masuk ke direktori Laragon.

```bash
cd C:\laragon\www
```

Clone repository:

```bash
git clone https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11.git
```

Masuk ke folder projek:

```bash
cd PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11
```

Buka projek menggunakan Visual Studio Code:

```bash
code .
```

Alternatifnya, ekstrak file ZIP projek ke folder `C:\laragon\www`, kemudian buka folder yang memiliki file `artisan`.

### 2. Instalasi Dependency Backend

```bash
composer install
```

File `composer.lock` telah tersedia sehingga dependency PHP dapat diinstal berdasarkan versi yang telah ditentukan.

### 3. Instalasi Dependency Frontend

```bash
npm ci
```

Apabila menggunakan Windows PowerShell dan mengalami kendala execution policy, gunakan:

```powershell
npm.cmd ci
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Command Prompt:

```cmd
copy .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate application key untuk instalasi baru:

```bash
php artisan key:generate
```

Jangan menjalankan ulang key:generate apabila projek sudah memiliki APP_KEY yang digunakan.

### 5. Konfigurasi Database

Buka phpMyAdmin melalui Laragon dan buat database baru dengan nama:

```text
servicehub
```

Sesuaikan konfigurasi file `.env`:

```dotenv
APP_NAME=ServiceHub
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=servicehub
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=false
```

Sesuaikan username dan password database dengan konfigurasi masing-masing perangkat.

### 6. Migration dan Seeder

Bersihkan konfigurasi cache:

```bash
php artisan config:clear
```

Jalankan migration untuk membuat tabel database:

```bash
php artisan migrate
```

Jalankan seeder untuk menambahkan role, permission, akun demo, dan data awal:

```bash
php artisan db:seed
```

Seeder akun demo dan data contoh hanya dijalankan pada environment local atau testing.

### 7. Menjalankan Aplikasi

Buka dua terminal pada Visual Studio Code.

Terminal pertama:

```bash
php artisan serve
```

Terminal kedua:

```bash
npm run dev
```

Jika menggunakan PowerShell dan mengalami kendala execution policy:

```powershell
npm.cmd run dev
```

Akses website melalui browser:

http://127.0.0.1:8000

### 8. Build Frontend

Untuk menghasilkan aset frontend yang siap digunakan tanpa Vite development server:

```bash
npm run build
```

Periksa hasil build:

```bash
node scripts/check-vite.mjs
```

Kemudian jalankan:

```bash
php artisan serve
```

## Akun Demo Lokal

Akun berikut tersedia setelah menjalankan database seeder pada environment local atau testing.

| Role | Email |
|---|---|
| Admin | admin@servicehub.test |
| Staff | staff@servicehub.test |
| Technician | technician@servicehub.test |
| Customer | customer@servicehub.test |

Password demo dapat dilihat pada:

`database/seeders/UserSeeder.php`

Akun demo merupakan akun fiktif yang digunakan untuk pengembangan dan pengujian lokal, bukan untuk production.

## Alur Aplikasi

1. Customer melakukan pengajuan servis atau staff mencatat pelanggan walk-in.
2. Staff menerima barang elektronik.
3. Admin atau staff menugaskan teknisi.
4. Teknisi melakukan diagnosis kerusakan.
5. Teknisi membuat estimasi biaya.
6. Customer memberikan persetujuan terhadap estimasi.
7. Teknisi melakukan pengerjaan dan mencatat penggunaan spare part.
8. Teknisi menyelesaikan pekerjaan servis.
9. Sistem menghasilkan tagihan.
10. Customer melakukan pembayaran.
11. Staff melakukan verifikasi pembayaran.
12. Invoice dapat dilihat atau dicetak.
13. Barang diserahkan kepada customer setelah pembayaran lunas.

### Diagram Alur Servis

```mermaid
flowchart TD
    A[Pengajuan Servis] --> B[Penerimaan Barang]
    B --> C[Penugasan Teknisi]
    C --> D[Diagnosis Kerusakan]
    D --> E[Estimasi Biaya]
    E --> F{Estimasi Disetujui?}
    F -->|Tidak| D
    F -->|Ya| G[Proses Perbaikan]
    G --> H[Penggunaan Spare Part]
    H --> I[Servis Selesai]
    I --> J[Pembuatan Tagihan]
    J --> K[Pembayaran]
    K --> L{Pembayaran Lunas?}
    L -->|Belum| K
    L -->|Ya| M[Invoice]
    M --> N[Penyerahan Barang]
```

Revisi estimasi memerlukan persetujuan ulang sebelum pengerjaan dapat dilanjutkan. Pembatalan dan perubahan status mengikuti ketentuan sistem serta hak akses pengguna.

## Status Servis

| Status | Keterangan |
|---|---|
| pending | Pengajuan baru |
| received | Barang diterima |
| diagnosing | Proses diagnosis |
| awaiting_approval | Menunggu persetujuan |
| approved | Estimasi disetujui |
| in_progress | Sedang diperbaiki |
| completed | Pengerjaan selesai |
| delivered | Barang diserahkan |
| cancelled | Servis dibatalkan |

Aturan perpindahan status servis terdapat pada `app/Enums/ServiceStatus.php`.

## Entity Relationship Diagram (ERD)

Database ServiceHub menggunakan relasi antartabel untuk mengintegrasikan seluruh proses bisnis.

Relasi utama meliputi:

- User – Customer – Electronic Device – Service Order.
- Service Order – Service Diagnostic.
- Service Order – Service Estimate – Service Estimate Item.
- Service Order – Service Spare Part – Spare Part.
- Spare Part – Stock Movement.
- Service Order – Payment – Payment History.
- Payment – Payment Proof.
- User – Role – Permission.
- User – Personal Access Token.

Struktur database didefinisikan melalui 20 file migration Laravel sehingga tidak diperlukan impor database SQL lama untuk instalasi baru.

## Struktur Folder Projek

```text
servicehub/
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   ├── Policies/
│   ├── Providers/
│   ├── Services/
│   └── Support/
│
├── api/
├── bootstrap/
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── deploy/
├── docs/
├── postman/
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   │   ├── Components/
│   │   ├── Layouts/
│   │   ├── Pages/
│   │   └── spa/
│   └── views/
│
├── routes/
│   ├── api.php
│   ├── auth.php
│   ├── console.php
│   └── web.php
│
├── scripts/
├── storage/
├── tests/
│   ├── Feature/
│   ├── Unit/
│   └── static/
│
├── .github/
│   └── workflows/
│       └── ci.yml
│
├── .env.example
├── .env.production.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
├── tailwind.config.js
├── vite.config.js
├── vercel.json
└── README.md
```

### Fungsi Folder Utama

| Folder | Fungsi |
|---|---|
| 1 Laravel MVC/Blade | routes, controller, Blade components, Vite |
| 2 Database/Eloquent | migrations, models, factories, seeders, scope, relasi |
| 3 CRUD/validasi | Resource Controller, Form Request, filter/sorting/pagination |
| 4 REST API | Api/V1, Sanctum, Postman, Fetch |
| 5 Auth/RBAC | Breeze-style auth, role/permission Spatie, middleware |
| 6 Keamanan | Gate/Policy, CSRF, escaping, binding, authorization, hardening |
| 7 SPA/CI/CD/deploy | Vue/Inertia, GitHub Actions, Vercel, Supabase |


```powershell
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
php artisan test
php vendor/bin/phpunit --configuration=phpunit.mysql.xml
php vendor/bin/phpunit --configuration=phpunit.pgsql.xml
```

Default SQLite `:memory:`; MySQL/PG harus lokal `servicehub_test` dengan akun `servicehub_test` dan password testing sesuai panduan. Tidak boleh menjalankan PHPUnit atau migrate:fresh terhadap Supabase/DB kerja. Unit/Feature aktual masih NOT RUN; hasil mandiri dan blocker tercatat pada laporan final.

## GitHub dan deployment
Gunakan kembali [repository Kelompok 11](https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11) yang diberikan pengguna. Clone ke folder terpisah, salin source final yang bersih, commit lockfile asli, push branch kerja dan PR ke main setelah review. Jangan force push atau membuat repo baru tanpa izin. Periksa `.gitignore`, staged files dan riwayat kredensial. GitHub Actions menguji tiga database, audit dependency, build; staged production hanya setelah seluruh CI PASS. Vercel auto-deploy Git dimatikan; promote manual setelah acceptance.

Supabase: schema privat `servicehub`, maintenance Session pooler 5432 dan runtime Transaction pooler 6543 dengan SSL, role runtime terbatas; migration `--force` saja, seeder permission/role, `php artisan servicehub:admin-create` (production PostgreSQL). APP_KEY production unik, APP_DEBUG=false, session/cache/proof database. Vercel community PHP runtime, static CDN `/build/assets`, scratch `/tmp` untuk sementara, tidak untuk bukti pembayaran. Detail langkah: [DEPLOYMENT-GUIDE.md](docs/DEPLOYMENT-GUIDE.md) dan [PRODUCTION-VERIFICATION.md](docs/PRODUCTION-VERIFICATION.md).

**Link hosting aktual:** belum tersedia. Isi hanya setelah deploy dan smoke test berhasil. Jangan submit sebagai rilis terverifikasi sebelum CI, acceptance, dan hosting tersedia.

## Dokumen pendukung
- [ERD](docs/ERD.md) · [Business flow](docs/BUSINESS-FLOW.md) · [Module coverage](docs/MODULE-COVERAGE.md)
- [API](docs/API-DOCUMENTATION.md) · [Testing](docs/TESTING-REPORT.md) · [Deployment](docs/DEPLOYMENT-GUIDE.md)
- [Final audit dan checklist](docs/FINAL-AUDIT.md) · [Manifest file](docs/FILES.md)
- Dokumen Tahap 01–11 dipertahankan sebagai catatan historis; log mentah diagnostik `.txt` dikeluarkan sesuai aturan ZIP final. Rujukan historis ke log lama tidak berarti file tersebut ada di ZIP final.
