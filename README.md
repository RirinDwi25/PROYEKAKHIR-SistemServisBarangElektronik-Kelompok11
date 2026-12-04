# ServiceHub
### Sistem Informasi Servis Barang Elektronik

**Proyek Akhir UAS Praktikum Pemrograman Berbasis Web Lanjut (PBWL) — Kelompok 11**

## Identitas Kelompok

| Informasi | Isi |
|---|---|
| Aplikasi | ServiceHub |
| Kelompok | 11 |
| Mata Kuliah | Praktikum Pemrograman Berbasis Web Lanjut |
| Anggota 1 | Ririn Dwi Ariyanti (250441100111) |
| Anggota 2 | Zainul Akbar (250441100132) |
| Repository | [PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11](https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11.git) |
| Deployment | [ServiceHub](https://servicehub-kelompok11.vercel.app/) |

## Deskripsi Aplikasi

ServiceHub merupakan sistem informasi berbasis website yang dikembangkan untuk membantu pengelolaan jasa servis barang elektronik secara terintegrasi, mulai dari pengajuan servis, penerimaan barang, penugasan teknisi, diagnosis kerusakan, estimasi biaya, pengerjaan, pembayaran, hingga penyerahan barang kepada pelanggan.

Aplikasi ini bertujuan untuk mempermudah pencatatan barang masuk dan keluar, meningkatkan keteraturan administrasi servis, serta membantu pengelolaan transaksi dan pembayaran agar lebih transparan dan sistematis. Pelanggan juga dapat mengetahui perkembangan servis dan estimasi biaya perbaikan melalui sistem tracking yang tersedia.

ServiceHub menggunakan pendekatan hybrid dengan menggabungkan Multi Page Application (MPA) berbasis Laravel Blade dan Single Page Application (SPA) berbasis Vue.js dan Inertia.js.

## Fitur Utama

### Authentication dan Authorization

- Login dan logout.
- Registrasi akun customer.
- Pengelolaan profil dan password.
- Role-Based Access Control (RBAC).
- Pengelolaan akun aktif dan nonaktif.
- Pembatasan akses berdasarkan role dan permission.

### Master Data

- Pengelolaan data pelanggan.
- Pengelolaan kategori barang elektronik.
- Pengelolaan perangkat elektronik.
- Pengelolaan jenis layanan servis.
- Pengelolaan akun pengguna internal dan teknisi.
- Pengelolaan data spare part.

### Manajemen Servis

- Pengajuan servis oleh customer.
- Pencatatan servis pelanggan walk-in oleh staff.
- Penerimaan barang elektronik.
- Pembuatan nomor tiket servis.
- Penugasan teknisi.
- Diagnosis kerusakan.
- Pembuatan dan revisi estimasi biaya.
- Persetujuan atau penolakan estimasi.
- Pencatatan progres pengerjaan.
- Pembatalan dan penyelesaian servis.
- Tracking dan riwayat status servis.

### Manajemen Inventory

- Pengelolaan data spare part.
- Pencatatan stok masuk dan keluar.
- Pencatatan penggunaan spare part.
- Pengembalian spare part.
- Pencatatan harga komponen.
- Peringatan stok minimum.
- Riwayat mutasi persediaan.

### Pembayaran dan Invoice

- Pembuatan tagihan secara otomatis.
- Perhitungan biaya jasa dan spare part.
- Pembayaran tunai, transfer bank, dan QRIS manual.
- Unggah bukti pembayaran.
- Verifikasi pembayaran oleh staff.
- Koreksi pembayaran oleh admin.
- Riwayat pembayaran.
- Cetak invoice.
- Penyerahan barang setelah pembayaran lunas.

Pembayaran transfer bank dan QRIS menggunakan mekanisme verifikasi manual, bukan integrasi payment gateway otomatis.

### Dashboard dan Laporan

- Dashboard berdasarkan empat role pengguna.
- Visualisasi data menggunakan Chart.js.
- Laporan transaksi servis.
- Laporan pendapatan.
- Laporan persediaan.
- Laporan penggunaan spare part.
- Laporan performa teknisi.
- Filter laporan berdasarkan periode.
- Cetak dan ekspor laporan dalam format CSV.

### REST API dan SPA

- REST API versi 1 menggunakan Laravel Sanctum.
- Token-based authentication.
- CRUD perangkat elektronik melalui API.
- Pengujian API menggunakan Postman.
- Implementasi Fetch API.
- Monitoring transaksi berbasis SPA.
- Kanban Board teknisi.
- Tracking servis pelanggan.
- Detail transaksi servis.

## Role dan Hak Akses

ServiceHub memiliki empat role pengguna dengan hak akses sesuai tanggung jawab masing-masing.

| Role | Hak Akses Utama | Batasan |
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

Dokumentasi lengkap: [Business Flow](docs/BUSINESS-FLOW.md).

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

Dokumentasi lengkap: [ERD](docs/ERD.md).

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
| app/Models | Model dan relasi database |
| app/Http/Controllers | Pengelolaan request dan response |
| app/Http/Requests | Validasi data |
| app/Http/Middleware | Pemeriksaan authentication dan hak akses |
| app/Services | Logika bisnis aplikasi |
| app/Policies | Aturan otorisasi pengguna |
| app/Enums | Definisi status dan aturan transisi servis |
| resources/views | Tampilan Blade dan reusable components |
| resources/js | JavaScript, Vue.js, Inertia.js, dan Fetch API |
| resources/css | Styling aplikasi |
| database/migrations | Struktur tabel database |
| database/seeders | Data awal aplikasi |
| routes | Routing web dan API |
| postman | Collection dan environment pengujian API |
| tests | Unit Test, Feature Test, dan pengujian mandiri |
| deploy | Konfigurasi database production |
| docs | Dokumentasi teknis projek |

## Dokumentasi REST API

ServiceHub menyediakan REST API menggunakan Laravel Sanctum untuk autentikasi dan pertukaran data dalam format JSON.

Base URL:

```text
http://127.0.0.1:8000/api/v1
```

### Authentication

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | /login | Login dan mendapatkan token |
| POST | /logout | Logout |
| GET | /me | Mendapatkan profil pengguna |
| PATCH | /me | Memperbarui profil pengguna |

### Electronic Devices

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /devices | Menampilkan daftar perangkat |
| POST | /devices | Menambahkan perangkat |
| GET | /devices/{device} | Menampilkan detail perangkat |
| PUT/PATCH | /devices/{device} | Memperbarui perangkat |
| DELETE | /devices/{device} | Menghapus perangkat |

### Service Orders

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /service-orders | Menampilkan daftar transaksi |
| POST | /service-orders | Membuat pengajuan servis |
| GET | /service-orders/{order} | Menampilkan detail transaksi |
| GET | /service-orders/{order}/timeline | Menampilkan riwayat servis |
| GET | /service-orders/{order}/status | Menampilkan status dan timeline |
| PATCH | /service-orders/{order}/status | Memperbarui status servis |
| GET | /service-statuses | Menampilkan daftar status servis |

### Catalog dan Dashboard

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /categories | Menampilkan kategori elektronik |
| GET | /categories/{category} | Menampilkan detail kategori |
| GET | /spare-parts | Menampilkan spare part |
| GET | /spare-parts/{sparePart} | Menampilkan detail spare part |
| GET | /dashboard/stats | Menampilkan statistik dashboard |

Endpoint yang membutuhkan autentikasi menggunakan header:

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

Akses terhadap resource mengikuti role, permission, policy, dan kepemilikan data pengguna.

Postman Collection:

- [ServiceHub Collection](postman/ServiceHub.postman_collection.json)
- [ServiceHub Environment](postman/ServiceHub.postman_environment.json)

Dokumentasi lengkap: [API Documentation](docs/API-DOCUMENTATION.md).

## Implementasi Single Page Application (SPA)

ServiceHub mengimplementasikan SPA menggunakan Vue.js dan Inertia.js pada halaman yang membutuhkan interaksi dan pembaruan data secara dinamis.

| Route | Role | Fungsi |
|---|---|---|
| /spa/monitoring | Admin dan Staff | Monitoring transaksi servis |
| /spa/kanban | Technician | Pengelolaan pekerjaan melalui Kanban Board |
| /spa/tracking | Customer | Tracking perkembangan servis |
| /spa/orders/{order} | Pengguna berwenang | Detail transaksi servis |

Selain halaman SPA, terdapat halaman `/klien` yang menggunakan Fetch API untuk melakukan pengelolaan data perangkat elektronik.

Implementasi frontend menggunakan Blade untuk halaman konvensional dan Vue.js untuk halaman yang membutuhkan interaksi dinamis tanpa memuat ulang seluruh halaman.

## Implementasi Modul 1–7 PBWL

| Modul | Materi | Implementasi |
|---|---|---|
| Modul 1 | Laravel MVC dan Blade | Routing, controller, Blade Template, reusable components, layout, dan Vite |
| Modul 2 | Database dan Eloquent ORM | Migration, model, factory, seeder, scope, dan relasi database |
| Modul 3 | CRUD dan Validasi | Create, Read, Update, Delete, Form Request, filter, sorting, dan pagination |
| Modul 4 | REST API | API Controller V1, Laravel Sanctum, JSON Response, Postman, dan Fetch API |
| Modul 5 | Authentication dan RBAC | Authentication berbasis session, role, permission, dan middleware |
| Modul 6 | Keamanan Website | CSRF Protection, Gate, Policy, validasi, authorization, dan security hardening |
| Modul 7 | SPA, CI/CD, dan Deployment | Vue.js, Inertia.js, GitHub Actions, Vercel, dan Supabase |

Seluruh modul tersebut memiliki implementasi pada source code ServiceHub.

Dokumentasi lengkap: [Module Coverage](docs/MODULE-COVERAGE.md).

## Keamanan Sistem

ServiceHub menerapkan beberapa mekanisme keamanan dalam pengelolaan data dan hak akses pengguna, antara lain:

- Password hashing.
- Session-based authentication.
- Token-based authentication menggunakan Laravel Sanctum.
- Role-Based Access Control.
- Middleware authentication dan authorization.
- CSRF Protection.
- Validasi data melalui Form Request.
- Gate dan Policy.
- Pembatasan akses berdasarkan kepemilikan data.
- Rate limiting.
- Validasi file unggahan.
- Penyimpanan bukti pembayaran secara privat.
- Penyimpanan kode tracking dalam bentuk hash.
- Database transaction.
- Pencatatan riwayat perubahan status dan pembayaran.
- Perlindungan formula injection pada ekspor CSV.

File environment, application key, token, password database, dan informasi sensitif lainnya tidak boleh disertakan dalam repository publik.

## Testing

ServiceHub menyediakan Unit Test, Feature Test, serta pengujian
