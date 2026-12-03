# ServiceHub — Tahap 09: SPA Vue.js dan Inertia.js

Sistem Informasi Servis Barang Elektronik · Proyek Akhir UAS Praktikum PBWL · Kelompok 11.

Repository target: `PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11`  
Anggota: [isi nama anggota Kelompok 11]  
Repository URL: [belum tersedia]  
Hosting: [belum dideploy; isi URL aktual setelah deployment berhasil]

Tahap 09 kumulatif: fondasi, autentikasi/RBAC, master data, workflow servis, inventory, pembayaran, dashboard, laporan, REST API, audit keamanan, dan SPA Vue/Inertia. CI/CD serta deployment belum dikembangkan. Statistik dan data daftar berasal dari database. Seeder lokal menggunakan data fiktif. Source tersedia; lihat hasil pengujian aktual sebelum menyatakan siap produksi.

## Persyaratan

Windows, Laragon, PHP 8.4.27 atau patch lebih baru dalam seri 8.4 (baseline Modul 6), Composer 2, Node.js 22.12+ pada major 22, MySQL. Aktifkan PHP `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `dom`, `xml`, `ctype`, `tokenizer`, `zip` (disarankan). Untuk test default, aktifkan `pdo_sqlite` dan `sqlite3`; PostgreSQL lokal memerlukan `pdo_pgsql`.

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

## B. Upgrade dari Tahap 08 tanpa menghapus data

Ikuti bagian **Tahap 10 — testing dan audit keseluruhan** di akhir README dan `docs/LARAGON-TESTING.md`. Tidak ada migration atau permission baru, tetapi ada dependency Composer dan npm baru. Jangan menggunakan `migrate:fresh`, jangan menjalankan generator Breeze/`install:api`/`inertia:middleware` ulang, dan jangan mengulang seeder demo pada database kerja. Riwayat tahap lama tersedia di `docs/TAHAP08-README.md`.

## Master data dan alur penggunaan

| Halaman | Akses standar |
|---|---|
| `/master/customers` | Admin dan Staff: kelola pelanggan |
| `/master/categories` | Admin: CRUD; Staff: baca |
| `/master/devices` | Admin/Staff: semua; Customer: perangkat miliknya |
| `/master/service-types` | Admin: CRUD; Staff: baca |
| `/admin/users?role=technician` | Admin: kelola akun teknisi melalui manajemen pengguna |

Admin/Staff dapat membuat pelanggan walk-in tanpa akun. Pelanggan terdaftar dibuat lewat registrasi dan tidak dapat dihubungkan ke histori walk-in melalui master data. Tambahkan barang dengan pemilik dan kategori valid. Customer membuat barang melalui portal **Barang saya**; pemilik ditentukan server. Saat edit, kepemilikan tidak dapat dipindahkan. Staff tidak dapat menulis kategori/harga tanpa permission khusus (`categories.manage`/`services.manage`). Penghapusan dilakukan dari halaman Detail dengan konfirmasi; data terkait histori dan relasi dilindungi. Layanan berhistori dapat dinonaktifkan tanpa menghapus harga snapshot. Daftar mendukung pencarian, filter, sorting dan 10/25/50 data per halaman.

## Transaksi dan workflow servis (Tahap 04)

- `/servis`: daftar transaksi berdasarkan role dan kepemilikan. `/servis/create`: customer mengajukan perangkat miliknya; staff menerima perangkat langsung (walk-in atau pelanggan terdaftar) yang sudah ada di master data. Tambah pelanggan dan perangkat melalui master terlebih dahulu. Satu perangkat hanya boleh memiliki satu transaksi aktif.
- Staff menerima pengajuan pending. Admin/staff menugaskan teknisi aktif. Teknisi yang ditugaskan memulai diagnosis, mencatat diagnosis, mengajukan estimasi jasa/spare part dari master aktif, lalu menunggu keputusan pelanggan.
- Customer terdaftar hanya menyetujui/menolak miliknya; staff mencatat keputusan pelanggan walk-in dengan catatan wajib. Penolakan mengembalikan transaksi ke diagnosing. Estimasi baru selalu memerlukan persetujuan ulang, termasuk ketika pekerjaan sedang berlangsung. Harga dihitung server dalam satuan sen (decimal dua tempat), snapshot per versi; jumlah maksimal 100 per item, 20 item berbeda.
- Teknisi memulai pekerjaan setelah versi terbaru disetujui, mencatat progres dan hasil pengecekan akhir, lalu menandai completed. Tagihan dibuat otomatis dalam transaction yang sama dengan penyelesaian. Penyerahan dilakukan melalui modul pembayaran setelah lunas. Status delivered demo tetap dipertahankan sebagai histori.
- Customer boleh membatalkan pengajuan pending; admin/staff boleh membatalkan sebelum pekerjaan dimulai, selama belum ada pemakaian atau pembayaran yang diproses. Alasan wajib. Jika pekerjaan sudah dimulai, bahkan saat estimasi sedang direvisi, pembatalan ditolak hingga prosedur pembatalan dan pembayaran lanjutan tersedia. Tidak ada penghapusan order.
- `/tracking`: masukkan nomor tiket dan kode acak privat 64 karakter hex melalui POST. Kode ditampilkan sekali saat pembuatan/penerbitan ulang, disimpan sebagai hash SHA-256 pada order; flash session sementara membawa kode untuk satu tampilan. Staff menyerahkannya hanya kepada pemilik yang telah diverifikasi secara operasional. Admin, staff dan customer pemilik dapat menerbitkan ulang; kode lama langsung tidak berlaku. Demo lama belum punya kode, gunakan tombol penerbitan ulang. Publik hanya melihat tiket, status dan tanggal perubahan status; tidak melihat nama, diagnosis, keluhan, catatan atau biaya. Lookup dibatasi 10 percobaan per menit per IP untuk tamu (dan per akun untuk pengguna login, sesuai middleware Laravel). Jangan memasukkan kode pada URL atau log request.
- Detail, persetujuan, penerimaan, penugasan, diagnosis, dan progres menggunakan named routes dengan Policy dan izin per aksi. Tidak ada endpoint update status bebas; penyerahan hanya melalui tindakan pembayaran yang terotorisasi.

## Inventory spare part (Tahap 05)

- Admin: menu **Inventory spare part** (`/inventory/parts`), tambah master dengan stok awal nol, catat masuk/keluar dengan alasan, lihat histori, ubah harga dan minimum. Kode dinormalisasi huruf besar. Hapus hanya master tanpa stok dan tanpa histori/relasi; selain itu nonaktifkan. Mutasi administratif pada master nonaktif diizinkan untuk rekonsiliasi. Staff: hanya lihat daftar, harga jual dan ketersediaan, bukan harga beli atau histori mutasi.
- Teknisi: buka transaksi yang ditugaskan; ajukan kebutuhan dengan **Ajukan / revisi kebutuhan spare part** pada detail servis. Tambahkan spare part pada estimasi, tunggu persetujuan versi terbaru, lalu mulai/lanjutkan perbaikan. Pengajuan bukan reservasi stok. Catat pemakaian fisik per rincian estimasi di status `in_progress`; jumlah total bersih tidak boleh melebihi jumlah disetujui atau stok tersedia. Komponen nonaktif tidak bisa dipakai. Snapshot harga diambil dari rincian estimasi disetujui, bukan harga request atau harga master terkini.
- Jika kebutuhan meningkat atau berubah, gunakan revisi estimasi. Semua revisi memerlukan persetujuan ulang. Rincian spare part yang sudah dipakai dan belum dikembalikan tidak boleh dihilangkan/dikurangi di bawah jumlah pemakaian; harga satuan yang telah dipakai tetap dipertahankan untuk komponen tersebut pada revisi. Pemakaian baru ditolak sampai versi baru disetujui dan pengerjaan dimulai lagi.
- Admin dapat mengembalikan seluruh satu catatan pemakaian yang belum dikembalikan, apabila barang memang layak masuk stok, dengan alasan wajib. Hanya transaksi sebelum completed/delivered/cancelled dan belum memiliki tagihan; catatan lama tidak dihapus. Pengembalian parsial, refund, pengembalian barang rusak dan pembatalan setelah kerja dimulai tidak termasuk tahap ini.
- Mutasi memakai database transaction + row lock; UUID per operasi mencegah replay request yang sama, dan pengembalian penuh hanya sekali per catatan. Referensi berbeda dianggap operasi baru yang tetap dibatasi stok dan estimasi. Tidak ada supplier, procurement atau reservasi stok.
- Modul pembayaran menggunakan `ServiceOrder::netUsages()` (bukan seluruh `usages()` atau pivot mentah) supaya komponen yang sudah dikembalikan tidak masuk tagihan. Catatan demo lama tidak diubah.

## Pembayaran, dashboard dan laporan (Tahap 06)

- Teknisi menyelesaikan servis. Backend mengunci order, menghitung tagihan dari rincian jasa pada estimasi terakhir disetujui + pemakaian spare part bersih (`netUsages()`) memakai harga snapshot dan aritmetika integer; menyimpan satu tagihan `unpaid` dengan nomor invoice unik. Total tidak boleh melebihi estimasi. Data completed lama tanpa tagihan dapat dibuatkan tagihan melalui detail servis oleh admin/staff. Jangan mengubah nominal secara manual.
- Customer membuka **Pembayaran** atau detail servis miliknya. Tunai: pilih metode (opsional bila langsung ke kasir), lalu staff mencatat dana diterima. Transfer/QRIS manual: hubungi petugas untuk rekening atau QRIS resmi, unggah bukti JPG/JPEG/PNG/PDF maksimal 2 MiB, tunggu verifikasi. Tidak ada rekening atau QRIS palsu; aplikasi tidak memindahkan dana. Untuk walk-in tanpa akun, staff dapat mencatat pilihan dan mengunggah bukti atas nama pelanggan. Staff memeriksa penerimaan dana nyata sebelum konfirmasi atau menolak bukti dengan catatan wajib. Customer tidak dapat menetapkan nominal atau status.
- Admin dapat mengoreksi pencatatan pembayaran menjadi `unpaid` dengan alasan dan snapshot sebelum/sesudah. Koreksi hanya sebelum penyerahan; tidak memproses refund, tidak mengubah harga, dan bukti terdahulu disimpan untuk audit. Tangani rekonsiliasi kas/refund eksternal sebelum koreksi. Pengembalian spare part tetap sebelum completed/tagihan. Tidak ada cicilan atau pembayaran sebagian.
- Invoice bisa dicetak melalui browser (termasuk simpan PDF). Invoice unpaid bukan bukti pelunasan. Staff hanya dapat menyerahkan barang saat completed dan paid, dengan catatan serah terima. Status delivered mengunci pembayaran dan transaksi. Semua tindakan pembayaran memakai transaction, row lock, pemeriksaan Policy dan nomor revisi (`revision`); submit lama/duplikat ditolak. Unique FK mencegah tagihan ganda.
- Bukti tidak memakai `public/storage`, URL langsung atau `storage:link`. Tabel `payment_proofs` menyimpan isi base64 maksimal 2 MiB per file dan SHA-256 untuk pemeriksaan integritas; database privat di lokal dan PostgreSQL Supabase persisten di production. `payments.proof_path` adalah UUID referensi, bukan path publik. Unduhan via controller terotorisasi dan attachment tanpa cache. Histori koreksi menyimpan referensi, bukan byte. Admin dapat mengunduh bukti arsip. Strategi ini dipilih untuk proyek UAS kecil agar penyimpanan atomik dengan DB dan tidak bergantung filesystem serverless. Base64 menambah ukuran sekitar sepertiga; monitor kapasitas, backup dan kebijakan retensi. Jika berkembang besar, migrasikan ke private object storage. Pastikan upload_max_filesize >= 2M dan post_max_size >= 4M serta batas request hosting. Jangan membuat bucket publik. Untuk Supabase, gunakan koneksi server-only; nonaktifkan Data API bila tidak diperlukan atau cabut akses anon/authenticated pada tabel privat, aktifkan RLS tanpa kebijakan publik, dan pastikan role DB server yang sah dapat membaca/menulis. Jangan expose database credentials atau service keys di frontend. Strategi ini belum diuji di Vercel/Supabase.
- Admin dashboard menampilkan count, sum, groupBy, grafik Chart.js dan daftar stok rendah. Staff memantau antrian, pembayaran, barang siap diambil. Teknisi mendapat board Blade (SPA tahap berikutnya) yang scoped pada penugasannya. Customer hanya melihat servis sendiri, timeline, tagihan dan invoice.
- Laporan `/laporan` hanya admin + `reports.view`: transaksi, pendapatan, persediaan/mutasi, pemakaian, dan performa teknisi. Periode default bulan berjalan, maksimal 367 hari kalender; status bergantung laporan. Pendapatan berdasarkan `paid_at` dan status paid saat laporan dibuat, bukan buku kas historis; inventory menunjukkan stok sekarang dan mutasi dalam periode. Performa berdasarkan penugasan terakhir dan tanggal pengajuan, bukan jam kerja. Ekspor CSV seluruh filter (formula injection guard) dan versi cetak maksimal 1.000 baris. Export berjalan dengan data saat dibaca, bukan snapshot database konsisten antarrequest. Lihat `docs/TAHAP06-CHANGES.md`.
- Jalankan `php tests/static/bill-math.php`, `php tests/static/csv-guard.php`, `php artisan test --filter=PaymentTest`, `php artisan test --filter=DashboardReportTest` setelah install. Uji tunai, transfer, QRIS, penolakan, pengunggahan ulang, koreksi, stale revision, invoice, akses bukti dan penyerahan. Uji dengan database test MySQL/PostgreSQL untuk concurrency dan upload nyata; jangan gunakan production.

## Akun demo lokal

| Role | Email | Password |
|---|---|---|
| Admin | admin@servicehub.test | ServiceHubDemo!2026 |
| Staff | staff@servicehub.test | ServiceHubDemo!2026 |
| Technician | technician@servicehub.test | ServiceHubDemo!2026 |
| Customer | customer@servicehub.test | ServiceHubDemo!2026 |

Login: `/login`. Daftar: `/register`. Dashboard umum: `/dashboard` mengarahkan ke dashboard role. Profil: `/profile`. Manajemen pengguna hanya admin: `/admin/users`. Password demo hanya untuk lokal; tidak digunakan pada production. Gunakan password sendiri untuk registrasi atau akun baru. Akun nonaktif tidak dapat login. Admin tidak dapat mengubah akses dirinya sendiri. Pelanggan tidak dapat dipromosikan menjadi akun internal; buat akun internal terpisah jika dibutuhkan.

## Dependency dan Breeze

`laravel/framework ^13.0`, `laravel/breeze ^2.4.2` (dev), `spatie/laravel-permission ^8.0`, PHP 8.4; Vite 7 dan Tailwind 3.4 dipertahankan; Chart.js ^4.5.0 ditambahkan pada npm. Metadata package menunjukkan dukungan Laravel 13. Resolusi dependency nyata, termasuk composer.lock, belum dapat diperiksa di lingkungan pembuat ZIP. Jangan menggunakan `--ignore-platform-reqs`.

Breeze adalah generator scaffolding; file autentikasi pada ZIP ini disusun mengikuti arsitektur Breeze Blade (AuthenticatedSessionController, LoginRequest, RegisteredUserController, routes/auth.php) dan disesuaikan dengan kebutuhan ServiceHub. Package dideklarasikan, tetapi perintah `breeze:install blade` belum bisa dieksekusi di lingkungan pembuat ZIP. **Jangan menjalankan `breeze:install` pada proyek kumulatif ini**, karena generator dapat menimpa file yang sudah disesuaikan. Untuk membuktikan proses instalasi scaffold sesuai modul, jalankan generator pada proyek Laravel 13 sementara yang terpisah, lalu bandingkan dengan file ServiceHub. Reset password melalui email, verifikasi email, dan penghapusan akun mandiri tidak termasuk target Tahap 02. Migration Spatie memakai schema default non-teams yang setara dengan kebutuhan package; jangan publish migration Spatie duplikat.

## Pengujian

```powershell
php artisan config:clear
php artisan test
```

Default memaksa SQLite memory, session/cache array. TestCase menolak konfigurasi tidak aman. Gunakan konfigurasi terpisah `phpunit.mysql.xml` atau `phpunit.pgsql.xml` dan user/database lokal khusus `servicehub_test` sebagaimana panduan Tahap 10 pada `docs/LARAGON-TESTING.md`. Jangan menjalankan test terhadap database kerja atau Supabase production. Pastikan `php artisan route:list` sukses dan `public/build/manifest.json` terbentuk.

Skenario manual: buka `/login`, login masing-masing role, cek dashboard dan menu; coba akses `/admin/users` sebagai staff (403); registrasi customer baru, cek hubungan `customers.user_id`; ubah profil dan password; admin buat akun staff baru, nonaktifkan dan coba login; admin tidak boleh menonaktifkan/mengubah role sendiri; customer tidak boleh melihat data pelanggan lain. Coba lima login salah lalu login benar (sementara ditolak); tunggu cooldown. Uji remember me menggunakan browser asli. Untuk CRUD: sebagai admin buat kategori dan jenis layanan; sebagai staff buat pelanggan walk-in dan perangkat; periksa filter dan pagination; sebagai customer buat perangkat sendiri dan coba akses perangkat customer lain (403); staff harus ditolak saat POST/PATCH/DELETE kategori dan layanan; data yang memiliki histori tidak dapat dihapus. Jalankan `php artisan test --filter=MasterDataTest` untuk fokus pengujian tahap ini. Hasil aktual dan keterbatasan lihat `docs/TESTING.md`.

Untuk Tahap 04, jalankan `php artisan test --filter=ServiceWorkflowTest` dan `php tests/static/service-status.php`. Skenario manual: customer mengajukan perangkat baru, staff menerima dan menugaskan teknisi, teknisi diagnosis/estimasi, customer menyetujui, teknisi mulai/catat progres/selesai. Coba penolakan, revisi, pembatalan sebelum mulai dan pelanggaran akses. Coba tracking tanpa kode, dengan kode yang salah, dan kode valid; rotasi lalu uji kode lama. Uji bahwa barang completed belum lunas tidak bisa diserahkan melalui aplikasi.

Untuk Tahap 05: `php tests/static/stock-math.php` dan `php artisan test --filter=InventoryTest`. Uji stok masuk/keluar, duplikat request, penggunaan pada estimasi disetujui, stok kurang, pengembalian dan revisi. Pengujian concurrency nyata wajib memakai database test MySQL/PostgreSQL, bukan SQLite. Lihat `docs/TAHAP05-CHANGES.md` dan `docs/TESTING.md`.

## Dokumentasi

- `docs/TAHAP06-CHANGES.md`: pembayaran, dashboard, laporan, keputusan, dan pemetaan modul.
- `docs/TAHAP05-README.md`, `docs/TAHAP05-TESTING.md`: arsip tahap sebelumnya.

- `docs/TAHAP05-CHANGES.md`: implementasi inventory dan pemetaan modul.
- `docs/TAHAP04-README.md`, `docs/TAHAP04-TESTING.md`: arsip tahap sebelumnya.

- `docs/TAHAP04-CHANGES.md`: workflow, keputusan, permission, route, dan pemetaan modul.
- `docs/TAHAP03-README.md`, `docs/TAHAP03-TESTING.md`: arsip tahap sebelumnya.

- `docs/TAHAP03-CHANGES.md`: fitur, keputusan, permission, daftar route dan pemetaan Modul 1–3, 5–6.
- `docs/TAHAP02-README.md` dan `docs/TAHAP02-TESTING.md`: arsip sebelumnya.

- `docs/TAHAP02-CHANGES.md`: arsitektur, scope, keputusan dan pemetaan materi.
- `docs/TESTING.md`: hasil aktual dan batasan runtime.
- `docs/FILES.md`: daftar file kumulatif.
- `docs/ERD.md`: ERD bisnis dari Tahap 01; tambahan RBAC di `docs/TAHAP02-CHANGES.md`.
- `docs/MODUL-1-2.md`: pemetaan fondasi.
- `docs/TAHAP01-*`: arsip catatan tahap sebelumnya.

## Catatan keamanan

Login dibatasi per email+IP dan rute, sesi diregenerasi, logout menginvalidasi sesi, password menggunakan cast hashed. Guard web dan permission web konsisten. Registrasi memakai transaksi dan tidak mengaitkan histori walk-in. Menu dibatasi `@role`, `@can` dan route dibatasi auth/role/permission/Gate/Policy. Pengubahan role dan status memakai transaksi dan lock pada role admin; admin terakhir tidak bisa diturunkan/nonaktif. Sesi database dicabut saat role berubah/nonaktif; remember token dirotasi. Tidak ada akses penghapusan user atau permission arbitrer. Policy kepemilikan servis sudah disiapkan; dashboard juga query-scoped. Proteksi API Tahap 07 dan audit keamanan Tahap 08 telah ditambahkan; deployment belum dimulai. Tahap 03 menambah Policy untuk setiap resource, validasi relasi, allowlist sorting, ownership scope dan FK sebagai perlindungan penghapusan.

Pada production nanti gunakan `APP_DEBUG=false`, HTTPS, `SESSION_SECURE_COOKIE=true`, session database dan kredensial lingkungan terpisah. Jangan gunakan seeder demo, jangan commit `.env`, vendor, node_modules, log atau kredensial. Setup admin production akan dilakukan secara terkontrol pada tahap deploy.

## Tahap 07 — REST API dan konsumsi API (arsip instruksi)

Setelah backup source dan database lokal, ekstrak ZIP Tahap 07. Salin `.env` beserta APP_KEY lama dan lockfile dari Tahap 06 apabila tersedia. Jangan menyalin vendor, node_modules atau public/build lama.

Jika composer.lock lama tersedia, jalankan `composer update laravel/sanctum --with-all-dependencies`; jika belum, `composer install`. Jalankan `composer check-platform-reqs`, `php artisan config:clear`, `php artisan migrate`, `php artisan db:seed --class=PermissionSeeder`, `php artisan db:seed --class=RoleSeeder`, `php artisan permission:cache-reset`. Pada instalasi database baru saja, gunakan `php artisan db:seed` untuk membuat data demo lokal. Jangan migrate:fresh pada database kerja. Lalu `npm.cmd install`, `npm.cmd run build`, `php artisan serve`.

Tambahkan `SANCTUM_STATEFUL_DOMAINS=localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,servicehub.test` ke .env lama, dan sesuaikan dengan host:port browser. APP_URL harus menunjuk origin yang sama. Untuk production gunakan HTTPS, secure cookie, APP_DEBUG=false, dan session persisten. Tidak perlu `php artisan install:api`: konfigurasi dan migration sudah disertakan secara manual. Jangan menjalankan ulang generator Breeze.

Login lewat website lalu buka `/klien` (menu Barang · API; admin/staff/customer). Data dikirim dan dibaca via Fetch API menggunakan session + CSRF. Postman menggunakan Bearer Token dari POST `/api/v1/login`. Import kedua JSON di folder `postman/`, isi email/password lokal sendiri (jangan ekspor kredensial). Dokumentasi endpoint dan matriks pengujian tersedia di `docs/API-V1.md` dan `docs/TAHAP07-CHANGES.md`.

Jalankan `php artisan route:list --path=api`, `php artisan test --filter=RestApiTest`, `node tests/static/api-client.mjs`, dan `php artisan test`. Pengujian mandiri memakai mock fetch, bukan server. Lockfile dan pengujian integrasi masih memerlukan environment dengan Composer, npm, dan PDO.


## Tahap 08 — arsip upgrade (audit keamanan)

1. Backup folder Tahap 07 dan database lokal. Ekstrak ZIP Tahap 08 ke C:\laragon\www\servicehub. Salin `.env`, APP_KEY dan lockfile lama yang sesuai (jangan salin `vendor`, `node_modules`, atau `public/build` lama).
2. Periksa `php -v`: sesuai baseline Modul 6, gunakan PHP 8.4.27 atau patch terbaru seri 8.4 (bila seri 8.5, minimal 8.5.12 dan periksa kompatibilitas paket). Jangan menurunkan Laravel. Aktifkan pdo_mysql, pdo_sqlite untuk test, mbstring, openssl, fileinfo, dom/xml dan ekstensi yang diminta Composer.
3. Jalankan `composer install` (jika lockfile lama belum memasukkan Sanctum, selesaikan upgrade Tahap 07 dulu), `composer check-platform-reqs`, `composer audit`. Jika dependency belum ada, Composer akan membuat lockfile. Jangan abaikan advisory keamanan atau platform requirements.
4. Pastikan `.env` lokal: APP_ENV=local, APP_DEBUG=false (opsional true untuk debugging lokal), SESSION_DRIVER=database, SESSION_ENCRYPT=true, SESSION_HTTP_ONLY=true, SESSION_SECURE_COOKIE=false untuk HTTP lokal, CACHE_STORE=database, APP_URL dan SANCTUM_STATEFUL_DOMAINS sesuai origin. `SESSION_ENCRYPT=true` dapat menyebabkan sesi lama tidak dapat dibaca; login ulang. Jangan mengganti APP_KEY lama hanya untuk upgrade.
5. Jalankan `php artisan config:clear`, `php artisan migrate`, `php artisan servicehub:security-check`. Tidak ada migration atau permission baru pada Tahap 08; untuk database kosong ikuti instalasi awal dan seeder lokal. Jangan migrate:fresh pada database kerja.
6. Jalankan `npm.cmd install`, `npm.cmd audit`, `npm.cmd run build`, `php artisan route:list`, `php artisan serve`. Jika ada advisory, selesaikan dengan update yang kompatibel dan uji ulang. Jangan pakai npm audit fix --force secara sembarangan.
7. Uji dengan `php tests/static/security-config.php`, `php artisan test --filter=SecurityAuditTest`, dan `php artisan test` (database test saja). Lihat `docs/SECURITY-AUDIT.md`, `docs/TESTING.md` dan `docs/TAHAP08-CHANGES.md`.

Tidak ada kredensial aktif production atau URL hosting di ZIP. Jangan mengaktifkan akun demo production; gunakan akun administrator yang diprovisi secara terkontrol pada deployment. Production harus HTTPS, APP_ENV=production, APP_DEBUG=false, private database, dan origin Sanctum yang tepat. Akun demo tetap tersedia di local/testing. API browser write membutuhkan X-CSRF-TOKEN dari sesi; external client menggunakan Bearer Token. Jangan menaruh token/credential pada URL.


## Tahap 09 — upgrade terbaru (SPA)

1. Hentikan server lama, backup source serta database. Ekstrak ZIP Tahap 09 ke `C:\laragon\www\servicehub`. Salin `.env` (termasuk APP_KEY dan DB lama) dan lockfile Tahap 08 jika tersedia. Jangan salin vendor, node_modules, atau public/build lama.
2. Gunakan PHP 8.4.27 atau patch lebih baru dalam seri 8.4 sesuai baseline Modul 6, Composer 2, Node.js 22.12+ pada major 22. Dengan composer.lock Tahap 08, jalankan `composer update inertiajs/inertia-laravel --with-all-dependencies`; tanpa lockfile jalankan `composer install`. Jangan memakai `--ignore-platform-reqs` atau menurunkan Laravel. Periksa `composer check-platform-reqs` dan `composer audit`.
3. Pastikan `APP_URL=http://127.0.0.1:8000`, `SANCTUM_STATEFUL_DOMAINS=localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,servicehub.test`, session database, dan konfigurasi keamanan Tahap 08. Sesuaikan host:port jika berbeda. Untuk history encryption gunakan loopback atau HTTPS (secure context). `http://servicehub.test` tanpa HTTPS tidak dijamin mendukung Web Crypto.
4. Jalankan `php artisan config:clear`, `php artisan migrate`, `php artisan servicehub:security-check`. Tidak ada migration/permission baru Tahap 09. Database kosong saja: jalankan `php artisan db:seed` sesuai instalasi awal. Tidak perlu `migrate:fresh` pada database lama.
5. Jalankan `npm.cmd install`, `npm.cmd audit`, `npm.cmd run build` dan pastikan `public/build/manifest.json` memiliki entri `resources/css/app.css`, `resources/js/app.js`, `resources/js/inertia.js`. Simpan lockfile yang dihasilkan. `npm.cmd run dev` hanya untuk HMR lokal; jika menggunakan hasil production build, hentikan dev server dan pastikan tidak ada file `public/hot` lama.
6. Jalankan `php artisan route:list --path=spa`, `php artisan serve`. Login melalui website Blade. Admin/staff: Monitoring SPA `/spa/monitoring`; technician: Kanban SPA `/spa/kanban`; customer: Tracking SPA `/spa/tracking`. Detail timeline `/spa/orders/{order}` hanya untuk pengguna yang memiliki izin. Link detail lengkap kembali ke Blade. Menu SPA menggunakan izin lama `orders.view` dan role yang relevan.
7. Jalankan `node tests/static/spa.mjs`, `php artisan test --filter=SpaTest` dan `php artisan test`. Uji browser memakai skenario di `docs/TAHAP09-CHANGES.md`. Tidak ada SSR, drag-and-drop, Pinia/Vuex, realtime polling, CI/CD atau deployment pada tahap ini.

`resources/js/app.js` masih menjadi entry MPA dan `resources/js/inertia.js` khusus SPA. CSS Tailwind dipakai bersama. SPA membaca data melalui API same-origin dan session + CSRF (bukan Bearer Token). Kanban memakai PATCH workflow dan memuat ulang data setelah sukses. Untuk diagnosis, estimasi, persetujuan, payment dan inventory gunakan halaman Blade yang sudah tersedia. Jumlah kartu Kanban hanya untuk halaman aktif (25 transaksi). Tidak ada data transaksi yang disimpan di Inertia props atau localStorage; prop berisi identitas tampilan dan filter, data transaksi diambil ulang melalui API. CSP production tetap dipertahankan; indikator loading Vue menggantikan progress bar default Inertia. Build aktual dan browser masih perlu diverifikasi. Dokumentasi: `docs/TAHAP09-CHANGES.md`, `docs/TESTING.md`.


## Tahap 10 — testing dan audit keseluruhan (terbaru)

Tidak ada fitur, dependency, permission atau migration baru. Lihat `docs/TAHAP10-CHANGES.md` untuk temuan dan perbaikan. Matriks audit seluruh Modul 1–7 tersedia di `docs/AUDIT-MODUL-1-7.md` dan `.csv`. Hasil aktual berada di `docs/TESTING.md`; panduan instalasi/test Laragon di `docs/LARAGON-TESTING.md`; review MySQL/PG di `docs/DB-COMPATIBILITY.md`.

**Status:** 153 PHP lint, 11 JS/MJS lint, 9 Vue script, 377 pure PHP/Node cases, 645 source checks lulus. 126 metode Feature + 10 metode Unit belum dieksekusi; Artisan/Composer/PDO/npm build terblokir. Jangan menyatakan stabil atau siap production sebelum tes utama berjalan.

Untuk upgrade dari Tahap 09, backup folder dan DB, salin .env dan lockfile yang sudah sinkron apabila tersedia, instal dependency (Composer install; npm install jika belum ada lockfile, lalu npm ci), `php artisan config:clear`, `php artisan migrate`, `php artisan route:list`, `npm.cmd run build`. Jangan reseed database kerja jika demo sudah ada. Uji default dengan `php artisan test --testsuite=Unit`, `php artisan test --testsuite=Feature`, dan `php artisan test`. Gunakan SQLite memory sebagai default. Untuk MySQL/PG gunakan konfigurasi test khusus dan user berhak terbatas hanya pada servicehub_test di localhost. Jangan menjalankan migrate:fresh pada DB kerja atau production. Seluruh petunjuk provisioning test ada pada panduan Laragon Tahap 10.

Tahap 11/12, CI/CD dan deployment belum dimulai.
