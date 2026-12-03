# ServiceHub
### Sistem Informasi Servis Barang Elektronik
**Proyek Akhir UAS Praktikum Pemrograman Berbasis Web Lanjut (PBWL) — Kelompok 11**

> **Status rilis Tahap 12:** paket source kumulatif final, belum siap dinyatakan sepenuhnya layak dikumpulkan. Lockfile asli, hasil PHPUnit, build aktual, CI, dan hosting terverifikasi masih belum tersedia. Lihat [laporan testing](docs/TESTING-REPORT.md) dan [checklist rilis](docs/FINAL-AUDIT.md).

## Identitas kelompok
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
| Admin | User, master, penugasan, inventory, koreksi pembayaran, laporan | Tidak memverifikasi pembayaran sebagai staff; tidak boleh menonaktifkan admin terakhir |
| Staff | Pelanggan, perangkat, penerimaan, penugasan, pembayaran dan penyerahan | Tidak mengelola role, harga master atau laporan global |
| Technician | Diagnosis, estimasi, progres, pemakaian, penyelesaian | Hanya transaksi ditugaskan; tanpa verifikasi pembayaran |
| Customer | Perangkat, pengajuan, persetujuan, tracking, tagihan dan invoice sendiri | Tidak mengubah harga, status lunas atau data pengguna lain |

Sumber permission tepat: `config/servicehub.php`; Policy di `app/Policies/`; Gate di `app/Providers/AppServiceProvider.php`. Staff mencatat persetujuan atau bukti atas nama walk-in tanpa akun, bukan menggantikan customer terdaftar. Semua role harus aktif dan tunggal.

## Technology stack dan persyaratan
| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.4, Laravel ^13.0, Eloquent, Composer 2 |
| Auth/RBAC | Breeze ^2.4.2 (adaptasi manual Blade, bukan hasil generator terverifikasi), Sanctum ^4.5, Spatie Permission ^8.0 |
| Frontend | Blade, Tailwind ^3.4, Vite ^7, JavaScript, Fetch, Chart.js ^4.5 |
| SPA | Vue ^3.5, Inertia Laravel ^3.0, Inertia Vue ^3.0, Vite Vue Plugin ^6.0 |
| UI | Plus Jakarta Sans, ikon SVG inline bergaya Lucide (paket Lucide belum diinstal), light dashboard |
| Database | MySQL lokal; PostgreSQL Supabase production; SQLite/MySQL/PG isolated testing |
| Testing/deploy | PHPUnit ^12.5.12, Postman, GitHub Actions, Vercel runtime komunitas vercel-php@0.8.0 |

Windows + Laragon + VS Code; PHP 8.4.27 atau patch seri 8.4 yang lebih baru (baseline modul), Composer 2, Node 22.12+ pada seri 22, npm, Git. Aktifkan PDO MySQL, SQLite, PostgreSQL (untuk pengujian), mbstring, dom, xml, xmlwriter, curl, fileinfo, openssl, sodium, intl, zip. Manifest tersedia; resolusi dependency aktual belum berhasil dilakukan di penyusun, sehingga lockfile harus dihasilkan asli di mesin lokal. Jangan menggunakan `--ignore-platform-reqs`.

## Instalasi lokal Laragon
### Instalasi baru
1. Ekstrak folder `servicehub` dari ZIP ke `C:\laragon\www\servicehub`. Buka Laragon, Start All, lalu buka folder itu di VS Code. Buka terminal PowerShell.
2. Buat database kosong `servicehub` di phpMyAdmin (MySQL lokal). Jangan gunakan database production.
3. Jalankan dari root proyek yang memiliki `artisan`:

```powershell
cd C:\laragon\www\servicehub
php -v
php -m
composer --version
node -v
Copy-Item .env.example .env
```

Edit `.env` lokal sesuai contoh berikut (password root kosong hanya jika konfigurasi Laragon memang demikian):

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

Jalankan satu per satu, hentikan pada perintah yang gagal:

```powershell
composer validate --no-check-lock
composer install
composer validate --strict
composer check-platform-reqs
composer audit --locked
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed
npm.cmd install
npm.cmd ci
npm.cmd audit --audit-level=high
npm.cmd run build
node scripts/check-vite.mjs
php artisan route:list
php artisan serve
```

Buka http://127.0.0.1:8000. `composer install` tanpa lock menyelesaikan dependency dan membuat `composer.lock`; `npm install` membuat `package-lock.json`. Setelah tersedia, commit keduanya dan gunakan instalasi locked. `npm ci` tidak dapat berjalan tanpa lock. Jangan mengulang `key:generate` jika APP_KEY sudah ada. Jangan menjalankan generator Breeze/install:api/Inertia lagi: konfigurasi manual sudah tersedia. Jika instalasi Composer timeout, periksa DNS/akses Packagist, extension PHP CLI Laragon (`php --ini`), lalu ulangi. Jangan memaksa instalasi dependency yang tidak kompatibel.

### Upgrade dari Tahap 01–11
Backup folder lama dan ekspor database. Ekstrak ZIP ke folder baru; salin `.env` lama yang sesuai dan APP_KEY; salin hanya lockfile lama yang benar-benar sinkron dengan manifest final. Jangan copy `vendor`, `node_modules`, atau build lama. Jalankan dependency install/build seperti di atas (tanpa key:generate). Jalankan:

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=RoleSeeder
php artisan permission:cache-reset
php artisan serve
```

RoleSeeder menyelaraskan permission default role; periksa custom permission sebelum menjalankannya. Jangan `migrate:fresh`, menghapus database, atau mengulang demo seeder pada data kerja. Jika sudah tahap 11, tidak ada migration baru.

## Akun demo lokal
| Role | Email |
|---|---|
| Admin | admin@servicehub.test |
| Staff | staff@servicehub.test |
| Technician | technician@servicehub.test |
| Customer | customer@servicehub.test |

Password demo bersama: `ServiceHubDemo!2026` (data fiktif khusus local/testing; tidak untuk production). Jika pernah diubah, gunakan password terakhir. Production menolak email demo dan memiliki CLI admin unik dengan input password tersembunyi.

## Alur aplikasi
Customer mengajukan atau staff membuat walk-in → diterima staff → penugasan → diagnosis → estimasi → approval/reject → pengerjaan dan pemakaian spare part → completed → tagihan → pembayaran manual → staff verifikasi → invoice → delivered. Revisi estimasi mengunci pengerjaan sampai approval ulang. Pembatalan sebelum pengerjaan sesuai Policy. Seluruh perubahan sensitif diperiksa backend dan disimpan histori. Lihat [Business flow](docs/BUSINESS-FLOW.md).

## ERD
Relasi inti: User–Customer–ElectronicDevice–ServiceOrder; Order–Diagnostic/Estimate–EstimateItem; Order–ServiceSparePart–SparePart–StockMovement; Order–Payment–PaymentHistory/PaymentProof; User–Role/Permission–PersonalAccessToken. Diagram field dan constraint lengkap di [ERD](docs/ERD.md); 20 migration merupakan definisi skema. Tidak diperlukan impor dump MySQL lama untuk instalasi baru.

## Struktur folder
```text
servicehub/
  app/                 Models, Controllers, Requests, Resources, Policies, Services
  bootstrap/           Bootstrap Laravel dan middleware
  config/              Database, auth, session, permission, Inertia, Sanctum
  database/            20 migration, factories dan seeders
  resources/views/     Blade, reusable components dan root SPA
  resources/js/        Fetch client, Vue Pages, Layouts, Components, SPA helpers
  resources/css/       Tailwind dan style bersama
  routes/              Web, API, Artisan
  tests/               Feature, Unit, isolated database guard, static tests
  api/                 Entry PHP serverless dan php.ini
  deploy/              SQL schema/grants privat Supabase
  .github/workflows/   CI/CD
  postman/             Collection dan environment template
  docs/                Dokumentasi dan laporan pengujian
  public/              Public entry/assets; build dihasilkan oleh Vite
```

## Dokumentasi API dan SPA
Base lokal `http://127.0.0.1:8000/api/v1`. Login POST `/login`, Bearer Token, GET/PATCH `/me`, logout POST `/logout`, GET kategori, CRUD devices, service-orders dan status/timeline, spare-parts, dashboard/stats. Semua resource dilindungi role/ownership. Gunakan Postman Collection dan template environment (password/token kosong) di folder `postman/`. Halaman Fetch: `/klien`; SPA: `/spa/monitoring`, `/spa/kanban`, `/spa/tracking`, `/spa/orders/{order}`. Rincian request/status: [API documentation](docs/API-DOCUMENTATION.md).

## Implementasi Modul 1–7
| Modul | Source implementasi |
|---|---|
| 1 Laravel MVC/Blade | routes, controller, Blade components, Vite |
| 2 Database/Eloquent | migrations, models, factories, seeders, scope, relasi |
| 3 CRUD/validasi | Resource Controller, Form Request, filter/sorting/pagination |
| 4 REST API | Api/V1, Sanctum, Postman, Fetch |
| 5 Auth/RBAC | Breeze-style auth, role/permission Spatie, middleware |
| 6 Keamanan | Gate/Policy, CSRF, escaping, binding, authorization, hardening |
| 7 SPA/CI/CD/deploy | Vue/Inertia, GitHub Actions, Vercel, Supabase |

Lihat [matriks coverage terperinci](docs/MODULE-COVERAGE.md). PASS hanya pada pengujian nyata, bukan sekadar source ada.

## Testing
Lihat [TESTING-REPORT.md](docs/TESTING-REPORT.md), [LARAGON-TESTING.md](docs/LARAGON-TESTING.md), [DB-COMPATIBILITY.md](docs/DB-COMPATIBILITY.md) dan [SECURITY-AUDIT.md](docs/SECURITY-AUDIT.md). Setelah install dan build:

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
