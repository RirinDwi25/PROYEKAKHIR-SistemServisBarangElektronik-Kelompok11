# Panduan deployment final — GitHub, CI/CD, Supabase dan Vercel

**Status:** persiapan deployment, belum diterbitkan. Lockfile asli belum dapat dihasilkan pada lingkungan penyusun ZIP (lihat `TESTING.md`). Target repository yang diberikan sebelumnya: https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11 (akses dan push belum diverifikasi). Proyek Supabase dan domain ServiceHub belum diverifikasi. Semua placeholder kapital harus diganti dengan nilai milik Anda, bukan diketik apa adanya. Jangan kirim APP_KEY, password database, token Vercel atau token API melalui chat, screenshot, README, maupun Git.

## 1. Prasyarat dan gate sebelum upload

Gunakan PHP 8.4.27 atau patch terbaru yang kompatibel dengan seri 8.4 (baseline Modul 6), Composer 2, Node 22.12+ pada seri 22, Git, dan ekstensi PHP pdo_mysql, pdo_sqlite/sqlite3, pdo_pgsql, mbstring, dom, xml, xmlwriter, curl, fileinfo, openssl, sodium, intl, zip. Jalankan dari `C:\laragon\www\servicehub` (root berisi artisan).

1. Backup source dan database. Ekstrak ZIP baru. Pertahankan `.env` serta APP_KEY development lama; gunakan database MySQL lokal. Jangan copy vendor, node_modules atau public/build lama. Tidak ada migration bisnis baru. Jika belum pernah instal, ikuti README.
2. Pastikan `php -v`, `php --ini`, `php -m`, `composer --version`, `node -v`, `npm.cmd -v`, `git --version` berhasil. Jangan gunakan `--ignore-platform-reqs`.
3. Buat dua lockfile nyata:

```powershell
composer validate --no-check-lock
composer install --no-interaction
composer validate --strict
composer check-platform-reqs
composer audit --locked
npm.cmd install
npm.cmd ci
npm.cmd audit --audit-level=high
npm.cmd run build
node scripts/check-vite.mjs
```

Jika lockfile Tahap 09/10 sudah ada dan sinkron, salin lockfile tersebut sebelum install. Perubahan composer.json hanya menambahkan script Vercel, tidak mengubah versi dependency. Jika Composer mengeluh content hash, cek perbedaan manifest dan lock; `composer update --lock` hanya bila tepat untuk refresh metadata lock yang masih kompatibel. Jangan mengabaikan advisory atau mengarang lockfile. `npm ci` gagal bila lock hilang atau tidak cocok. Jangan force audit fix. Jalankan tiap perintah secara terpisah, hentikan bila gagal. Lockfile yang dihasilkan **wajib dikomit**.

4. Uji Laravel lokal: `php artisan config:clear`, `php artisan migrate`, `php artisan route:list`, `php artisan test`. Untuk database kosong baru, `php artisan db:seed` hanya pada local/testing. Jangan reseed data kerja tanpa alasan. Jalankan pengujian MySQL dan PostgreSQL lokal menurut `LARAGON-TESTING.md`. Gunakan database khusus servicehub_test, tidak boleh tunnel ke Supabase production. Uji browser Blade dan SPA. Perbaiki error sebelum deployment. Semua test PHPUnit masih NOT RUN pada lingkungan penyusun ZIP.

## 2. GitHub: nama repo wajib

`PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11`

Gunakan kembali repository yang telah diberikan: https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11. Periksa akses dan isi branch terlebih dahulu. Clone ke folder baru, salin source final ke clone tanpa menimpa `.git` atau kredensial, review diff dan push branch kerja; jangan membuat repository baru, menghapus commit atau force push. Jika remote kosong, prosedur inisialisasi di bawah dapat dipakai. Gunakan Git Credential Manager/browser login atau PAT yang sesuai, bukan password GitHub pada URL remote.

### Repository yang sudah memiliki riwayat (pilihan utama)

Setelah instalasi lokal menghasilkan lockfile asli dan semua pengujian wajib lulus, clone repository yang telah diberikan ke folder baru. Gunakan branch kerja supaya riwayat kelas tidak tertimpa.

```powershell
cd C:\laragon\www
git clone https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11.git servicehub-repo
cd servicehub-repo
git switch -c finalisasi-servicehub
```

Salin source final dan kedua lockfile dari folder `servicehub` ke clone `servicehub-repo`, termasuk file konfigurasi tersembunyi yang aman seperti `.env.example`, `.gitignore`, `.github/`. Jangan menyalin `.env`, `.git`, `.vercel`, vendor, node_modules, public/build, data/log/cache atau backup database. Bandingkan file lama yang masih ada dan hapus hanya file proyek yang benar-benar usang setelah review bersama; jangan menghapus proyek lain atau riwayat.

```powershell
git add .
git status
git diff --cached --name-only
git diff --cached --stat
git commit -m "Finalisasi ServiceHub Kelompok 11"
git push -u origin finalisasi-servicehub
```

Buat Pull Request ke `main`, tunggu CI lulus, review lalu merge sesuai hak akses repository. Jika branch default bukan `main`, sesuaikan bersama pemilik repository/CI. Jika akses clone atau push gagal, periksa hak akses; jangan membuat repository baru atau force push.

### Alternatif hanya jika remote benar-benar kosong

Di terminal VS Code / Laragon:

```powershell
cd C:\laragon\www\servicehub
git status
# Jika belum repository, baru jalankan:
git init
git branch -M main
git remote -v
# Isi URL nyata hasil copy dari GitHub; contoh placeholder ini bukan URL:
$repo = Read-Host 'Paste URL HTTPS repository GitHub'
git remote add origin $repo
# Jika origin sudah ada, PERIKSA dulu; jika benar-benar ingin mengganti target:
# git remote set-url origin $repo

git check-ignore -v .env vendor/autoload.php node_modules public/build .vercel
# Output di bawah harus kosong. Lockfile dan template sebaliknya harus bisa di-track:
git ls-files .env '.env.production' vendor node_modules '.vercel' '*.log'
git add .
git diff --cached --name-only
git diff --cached --stat
git status
```

Jika file rahasia sudah pernah tracked, `.gitignore` tidak menghapusnya: gunakan `git rm --cached --ignore-unmatch .env .env.production` serta `git rm -r --cached --ignore-unmatch vendor node_modules .vercel` untuk melepas dari index tanpa menghapus lokal. Lepas log/dump yang tracked dengan pathspec tepat (misal `git rm --cached --ignore-unmatch 'docs/*.txt'` untuk log audit). Periksa juga file .env lain, .npmrc, auth.json, key/certificate pribadi, Postman environment hasil isi, dan dump SQL. **Rotasi semua rahasia yang pernah ter-push**, termasuk bila telah dihapus dari commit terbaru. Jangan force push atau hapus riwayat repo kelas tanpa koordinasi. Template `.env.example`, `.env.production.example`, SQL schema/grants yang tidak mengandung kredensial, dan Postman environment kosong memang boleh dikomit. Log mentah `.txt` dikeluarkan dari ZIP final; hasil dan exit code dirangkum dalam laporan Markdown. Kedua lockfile harus ada dan masuk staged files.

```powershell
git add .
git commit -m "Prepare ServiceHub stage 11 CI and deployment"
git push -u origin main
```

Jika repo remote sudah berisi commit, clone/merge dengan benar; jangan paksa push. Bila pernah menggunakan repo pribadi atau repo kelas, pastikan `git remote -v` mengarah ke repo bernama wajib sebelum push. Di GitHub buka tab Actions. Simpan URL repository aktual dan commit SHA (`git rev-parse HEAD`) untuk dokumentasi; jangan mengisi URL palsu.

## 3. CI/CD dan gate production

`.github/workflows/ci.yml` berjalan pada push main, PR ke main, atau manual dispatch. Tiga matrix job `Test (sqlite)`, `Test (mysql)`, `Test (pgsql)` menggunakan runner GitHub dan database CI terisolasi (MySQL 8.4 dan PostgreSQL 17 service container, kredensial dummy khusus test, loopback; tidak ada secret production pada job test). Job wajib memiliki kedua lockfile ter-commit, checkout, setup PHP/Node, Composer validate/install/audit, npm ci/audit/build, validasi aset, route list, PHPUnit, dan regression mandiri. Build dilakukan sebelum Feature Test agar view/Vite tersedia. Tidak ada `continue-on-error` untuk tahap wajib.

- Pada GitHub Settings > Branches / Rulesets, lindungi `main`: require pull request, require tiga status check `Test (sqlite)`, `Test (mysql)`, `Test (pgsql)` setelah nama check benar-benar muncul, larang bypass/force push bila paket akun mendukung. Jika proteksi tidak tersedia, gunakan disiplin merge setelah CI hijau; stage tetap memeriksa hasil CI untuk commit yang sama.
- `vercel.json` menonaktifkan Git auto deployment (`git.deploymentEnabled=false`). Buat/link project Vercel **tanpa deployment awal otomatis** (lihat §5). Matikan Auto-assign Custom Production Domains pada Settings jika tersedia dan jangan membuat deploy hook yang mengabaikan CI. Jika integrasi Git project tidak menghormati konfigurasi ini, disconnect Git project; gunakan Actions/CLI saja. Jangan mengimpor repo yang belum lulus CI dan membiarkan production auto deploy.
- GitHub Settings > Environments > buat `production-staging`; batasi branch main, required reviewers bila tersedia. Tambahkan environment secrets `VERCEL_TOKEN`, `VERCEL_ORG_ID`, `VERCEL_PROJECT_ID`; token dari akun Vercel dengan scope akses minimum project/team, ID dari `.vercel/project.json` hasil link. Tambahkan environment variable `VERCEL_CLI_VERSION` dengan **versi CLI exact** yang telah Anda periksa (`npm view vercel version`; uji `npx vercel@VERSI --version`). Tidak ada secret DB pada workflow.
- Tab Actions > ServiceHub CI and staged deployment > Run workflow > branch main > centang `stage_production`. Matrix wajib lulus sebelum job stage berjalan. Stage menjalankan `vercel deploy --prod --skip-domain --yes`, bukan auto promote. Tidak menggunakan deploy hook atau `--prod` tanpa `--skip-domain`. Job stage hanya manual dispatch main, dan memiliki `needs: [test]` plus explicit success. CI gagal = job stage skipped. CLI versi dipilih eksplisit oleh pengguna, bukan `latest` mengambang; audit aksi pihak ketiga dan pin commit SHA bila kebijakan repo membutuhkan.
- Sesudah build Vercel berhasil, buka URL staging yang **benar-benar dikembalikan** Vercel. Uji sesuai §6. Jika satu saja gagal: jangan promote. Jika sukses, catat SHA yang sama dengan CI, buka Deployments > deployment staged tersebut > Promote to Production. Jangan promote deployment lain/commit yang gagal. Tahap ini tidak otomatis; operator pemilik akun harus memverifikasi. Konfirmasi domain production aktual setelah promosi. Jangan menempel kredensial di log. GitHub branch protection dan pengaturan dashboard belum dapat diterapkan dari ZIP; lakukan sendiri.

## 4. Supabase PostgreSQL (production)

### 4.1 Project dan schema privat

1. Buka https://supabase.com/dashboard, buat project **khusus ServiceHub production**. Simpan password database di password manager. Region Singapore sesuai modul dan `sin1` Vercel (sesuaikan kedekatan region apabila project Anda lain). Siapkan proyek Supabase terpisah untuk uji acceptance/staging; jangan menggunakan production sebagai test database.
2. Dashboard > Connect > Session pooler (port 5432) untuk maintenance/migration dari komputer lokal IPv4. Salin host, database (`postgres`), user (`postgres.<project-ref>`) dan password pemilik database. Jangan menggunakan API key `anon`/`service_role` sebagai password PostgreSQL. Database Laravel **schema `servicehub`**, bukan database bernama servicehub pada Supabase. Jalankan isi `deploy/supabase-schema.sql` melalui SQL Editor sebagai owner. Pastikan project dedicated dan schema benar. Jika sebelumnya sudah ada data di `public`, jangan membuat ulang atau memindahkan sembarangan; buat backup dan rencanakan migrasi data/schema terpisah. ZIP tidak melakukan transfer data MySQL otomatis.
3. Pada Settings > Data API, nonaktifkan Data API jika proyek hanya dipakai Laravel; bila tidak dapat, pastikan schema `servicehub` **tidak** masuk Exposed schemas. Verifikasi `anon`, `authenticated`, dan `service_role` tidak memiliki akses ke schema/tabel ini. SQL template mencabut grant dan default privilege. Jangan expose tabel users, sessions, personal_access_tokens atau payment_proofs ke browser. Jangan menambah schema `servicehub` ke exposed schemas. Laravel mengakses database melalui PDO server-side. Kebijakan RLS Data API bukan pengganti Policy Laravel; untuk schema non-exposed dengan runtime role langsung, isolasi melalui grant dan Laravel Policy. 
4. Pada PostgreSQL, buat role login khusus runtime, bukan owner atau superuser. Contoh psql melalui Session pooler sebagai owner (prompt password database; jangan tulis password dalam command atau riwayat SQL):

```powershell
psql "host=HOST_POOLER_AKTUAL port=5432 dbname=postgres user=postgres.REF_AKTUAL sslmode=require" -W
```

Dalam psql (buat role sekali saja; bila sudah ada, periksa role yang benar):

```sql
CREATE ROLE servicehub_app LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;
\password servicehub_app
\q
```

`\password` meminta password baru dua kali secara tersembunyi. Jika psql belum tersedia, instal client PostgreSQL; jangan simpan password di SQL template atau editor online yang menyimpan history. Simpan password runtime unik secara privat. Pooler custom username: `servicehub_app.<project-ref>`. Grant dijalankan setelah migration (§4.3).

### 4.2 Checkout maintenance terpisah

Gunakan salinan proyek yang tidak sama dengan development/testing, misal `C:\laragon\www\servicehub-maintenance` di komputer pribadi. Ambil commit yang CI lulus. Jalankan Composer install dari lockfile. Pastikan tidak ada `bootstrap/cache/config.php` dari environment lama. Buat `.env` lokal khusus maintenance dari `.env.production.example` dan isi data nyata **di editor lokal**, bukan di Git atau di terminal yang direkam.

```powershell
Copy-Item .env.production.example .env
# Edit .env sesuai tabel. Hanya saat production baru dan APP_KEY masih kosong:
php artisan key:generate --force
php artisan config:clear
```

Untuk production lama gunakan APP_KEY yang sudah ada; jangan rotasi tanpa prosedur migrasi enkripsi/sesi. APP_KEY hasil baru disimpan privat dan dipakai sama oleh Vercel. Jangan copy .env development yang berisi default user root atau MySQL. Pastikan APP_ENV production dan APP_DEBUG false. Periksa kembali host, project ref, schema, akun dan tujuan database sebelum migration. Session pooler menggunakan `DB_EMULATE_PREPARES=false`; `DB_SSLMODE=require` memastikan koneksi TLS, tetapi tidak memverifikasi identitas host secara penuh. Jika CA tersedia dan dapat dipaketkan dengan aman, gunakan `verify-full` dengan `DB_SSLROOTCERT` menunjuk CA Supabase yang benar. Aktifkan SSL enforcement di Supabase bila tersedia. Jangan gunakan `prefer` atau `disable` pada production.

### 4.3 Migration dan admin production

Backup database terlebih dahulu (Supabase backup atau `pg_dump` schema servicehub menggunakan koneksi owner; simpan backup privat). Cek bahwa commit dan target benar. Pada maintenance checkout:

```powershell
php artisan migrate:status
# Database baru mungkin memberi pesan migration table not found, bukan alasan memakai fresh.
php artisan migrate --force
php artisan db:seed --class=PermissionSeeder --force
php artisan db:seed --class=RoleSeeder --force
php artisan permission:cache-reset
php artisan migrate:status
php artisan servicehub:security-check
php artisan servicehub:production-db-check
php artisan servicehub:admin-create
```

`RoleSeeder` menyelaraskan permission default role; backup/periksa custom permission sebelum upgrade. Jangan menjalankan `migrate:fresh`, `migrate:refresh`, rollback sembarangan, `db:wipe`, `php artisan test` di maintenance checkout, UserSeeder, atau DemoSeeder pada production. Production admin CLI meminta konfirmasi, nama, email unik non-demo dan password minimal 16 karakter secara tersembunyi (maksimal 72 byte bcrypt). Tidak menerima password lewat argumen, tidak mengubah akun yang sudah ada, tidak ada endpoint HTTP publik. Jika terminal tidak mendukung input tersembunyi, hentikan dan gunakan terminal interaktif lain. Admin pertama dibuat satu kali; staff/technician dibuat melalui manajemen akun admin, customer melalui registrasi. Jangan gunakan password default development. `servicehub:production-db-check` menjalankan query baca, memeriksa schema, TLS backend (`pg_stat_ssl`), tabel dan binding. Ini memeriksa koneksi checkout maintenance, bukan koneksi Vercel; koneksi client-to-pooler diwajibkan oleh sslmode. Jika pg_stat_ssl tidak menunjukkan TLS, investigasi jalur pooler dengan Supabase, jangan anggap lulus.

Setelah migration, jalankan `deploy/supabase-runtime-grants.sql` di SQL Editor sebagai owner. Role runtime hanya memiliki USAGE schema, SELECT/INSERT/UPDATE/DELETE tabel bisnis, USAGE/SELECT sequence; tidak punya CREATE schema atau hak ubah tabel migrations. Role default `search_path=servicehub,pg_catalog` untuk transaction pooler karena session state antar transaksi tidak dijamin. Jika migration berikutnya menambah tabel, default privileges untuk owner postgres dan grant script membantu; ulangi audit grant. Pastikan `servicehub_app.<ref>` dapat SELECT tabel aplikasi tetapi tidak CREATE/DROP schema, serta tidak ada grant anon/authenticated. Jangan menggunakan akun migration owner di Vercel. Putus koneksi maintenance, amankan `.env` dan backup.

### 4.4 Environment Vercel

Gunakan Environment Variables di dashboard project Vercel, target Production. **Isi dari konfigurasi nyata Anda**. Preview dengan database production tidak dianjurkan; gunakan project staging terpisah bila menguji data. Nilai berikut harus konsisten:

| Variable | Nilai Vercel Production |
|---|---|
| APP_NAME | ServiceHub |
| APP_ENV | production |
| APP_DEBUG | false |
| APP_KEY | APP_KEY production hasil key:generate, sama seperti maintenance |
| APP_URL | https://DOMAIN_PRODUCTION_AKTUAL (tanpa trailing path) |
| APP_LOCALE / APP_FALLBACK_LOCALE | id / en |
| LOG_CHANNEL / LOG_LEVEL | stderr / warning |
| DB_CONNECTION | pgsql |
| DB_HOST | host Transaction pooler dari tombol Connect |
| DB_PORT | 6543 |
| DB_DATABASE | postgres |
| DB_USERNAME | servicehub_app.PROJECT_REF_AKTUAL |
| DB_PASSWORD | password runtime role (bukan owner) |
| DB_SCHEMA | servicehub |
| DB_SSLMODE | require (atau verify-full dengan CA yang benar) |
| DB_EMULATE_PREPARES | true |
| DB_URL | jangan set; variabel ini akan ditolak pada entry Vercel |
| SESSION_DRIVER | database |
| SESSION_ENCRYPT | true |
| SESSION_SECURE_COOKIE | true |
| SESSION_HTTP_ONLY | true |
| SESSION_SAME_SITE | lax |
| CACHE_STORE | database |
| QUEUE_CONNECTION | sync |
| FILESYSTEM_DISK | local (hanya scratch; bukti disimpan DB) |
| MAIL_MAILER | log |
| SANCTUM_STATEFUL_DOMAINS | DOMAIN_PRODUCTION_AKTUAL (host tanpa https://) |
| VERCEL, VERCEL_URL, VERCEL_PROJECT_PRODUCTION_URL | system variables Vercel; aktifkan Automatically expose System Environment Variables |

Tidak mengatur APP_CONFIG_CACHE atau VIEW_COMPILED_PATH manual: entry point membuat folder `/tmp/servicehub-...` berdasarkan deployment. Jangan jalankan `config:cache` berisi rahasia production pada build. Jangan set `ASSET_URL` ke origin lain atau VITE_ secret. Role runtime tidak memiliki hak DDL. Data sensitif database tidak ikut build asset. `DB_EMULATE_PREPARES=true` menyesuaikan Transaction pooler yang tidak mendukung prepared statements server-side, tetap gunakan PDO parameter binding dan allowlist; bukan interpolasi SQL mentah. Jangan beralih port tanpa mengganti setting sesuai mode. SSL certificate verify-full memerlukan CA yang dapat dibaca oleh runtime; jangan klaim verify-full aktif tanpa menguji.

## 5. Vercel: project, asset, serverless

1. Login ke https://vercel.com/ menggunakan akun sendiri. Buat project kosong/link melalui CLI **setelah local/CI lulus**. Di root proyek yang benar (berisi artisan), install CLI exact versi yang sudah dipilih/diperiksa:

```powershell
$ver = Read-Host 'Versi Vercel CLI exact yang sudah diperiksa'
npm.cmd install -g "vercel@$ver"
vercel --version
vercel login
vercel link
```

Pilih scope/team yang benar, buat/link project ServiceHub. `vercel link` saja tidak melakukan deploy; jangan jalankan `vercel --prod` langsung. `.vercel/project.json` hanya lokal dan diabaikan Git. Salin orgId/projectId ke GitHub secrets sesuai §3. Di dashboard General pilih Node 22.x, root directory repository root, Framework Preset Other, Install Command `npm ci --include=dev`, Build Command `npm run build && node scripts/check-vite.mjs`, Output Directory `public`. Set region Singapore (`sin1`), set env sesuai §4.4. Hubungkan GitHub lewat Settings > Git jika auto deploy bisa benar-benar dimatikan. Bila UI import memicu deploy awal, gunakan link CLI saja, atau tunggu CI lulus, pastikan production domain tidak otomatis diassign. Workflow menggunakan CLI dan tidak perlu auto-deployment Git. Gunakan Deployment Protection untuk staged URL jika plan mendukung. Jangan mempublikasikan aplikasi sampai smoke test selesai.
2. Runtime `vercel-php@0.8.0` adalah runtime komunitas (bukan runtime PHP resmi Vercel); upstream README mendokumentasikan PHP 8.4 dan contoh upstream melaporkan 8.4.27. Laravel 13 dengan PHP 8.4 secara metadata sesuai; deployment ServiceHub sendiri belum diuji. `api/php.ini` menonaktifkan display_errors, mengatur upload 2 MiB dan POST 3 MiB. `api/index.php` menolak runtime di bawah baseline, pdo_pgsql hilang, APP_ENV/APP_DEBUG/APP_KEY/DB/SESSION/CACHE/LOG yang tidak aman, serta manifest/vendor hilang dengan 503 generik. `public/index.php` tetap front controller Laravel. Tidak ada phpinfo route. `/tmp` hanya untuk compiled views, package manifests dan scratch; tidak ada session/cache/proof permanen. Session, cache rate limiter, token dan bukti pembayaran menggunakan database. LOG_CHANNEL stderr ke Runtime Logs, bukan file lokal.
3. Vite build output `public/build/assets` dilayani CDN dengan cache immutable (hash filename), route lainnya ke Laravel. `composer.json` memiliki `vercel` hook agar custom runtime membangun manifest yang sama di bundle PHP; build CDN dan bundle harus memakai package-lock.json yang sama, Node sesuai dan tanpa VITE_ variabel berbeda. `scripts/check-vite.mjs` memeriksa tiga entry dan file chunk. Periksa dua build log: npm/Vite untuk CDN dan Composer/custom runtime untuk bundle. Jangan menyalin manifest palsu atau public/hot, jangan commit public/build. Jika build command/asset tidak diterima custom runtime, hentikan promosi, periksa log runtime, pastikan manifest bundle dan CDN berasal dari commit/lockfile identik. Periksa bahwa output Vercel tidak menyajikan source PHP, .env atau storage.
4. Jalankan workflow manual seperti §3. Workflow membuat **staged production** saja. Jika workflow secret tidak tersedia, alternatif manual setelah semua CI check pada SHA yang sama PASS: checkout commit tersebut, pastikan clean working tree dan lockfile, lalu `vercel deploy --prod --skip-domain`. Jangan gunakan ini untuk melewati failed CI. Simpan URL staging aktual yang diberikan CLI. Uji sebelum promote. Jangan mengubah project environment production agar hanya untuk test. Jika custom runtime tidak dapat build, catat FAIL; pilihan pindah runtime/container/host harus dibahas, bukan mengklaim sukses.

### 5.1 Akses bukti pembayaran persisten

Tabel `payment_proofs` menyimpan isi base64, MIME, ukuran, SHA-256, pengunggah dan relasi pembayaran dalam database. Backend membatasi 2 MiB dan mengizinkan JPG/PNG/PDF, controller melakukan download terotorisasi. Vercel function memiliki batas payload; 2 MiB lebih kecil dari batas umum 4.5 MB, tetapi periksa upload/download real pada runtime. File temporary upload hanya berada di /tmp sampai ditransaksikan ke database. Jangan jalankan `storage:link` untuk bukti, jangan membuat bucket publik, jangan upload base64 melalui Data API dari browser. Database/backup harus privat, karena base64 bukan enkripsi. Untuk skala besar, object storage privat bisa dipertimbangkan di masa depan (tidak diimplementasikan). Vercel local filesystem bukan penyimpanan persisten.

## 6. Verifikasi sebelum promosi dan setelah production

Gunakan `docs/PRODUCTION-VERIFICATION.md`. Jalankan acceptance lengkap pada project staging dan database terpisah yang memakai konfigurasi production-like, dengan akun unik non-demo dan data uji. Pada staged production yang memakai DB asli, lakukan smoke test non-destruktif atau transaksi canary yang memang disetujui; jangan fresh/seed demo, jangan jalankan PHPUnit ke production. Pastikan hostname staged ada di SANCTUM_STATEFUL_DOMAINS melalui platform system variables atau tambahkan host tepat jika perlu dan redeploy; jangan wildcard `*.vercel.app`. Asset JS/CSS harus 200 tanpa mixed content; cek CSP, console, Network dan cookie Secure/HttpOnly/SameSite. Cek `/up` (boot, bukan bukti koneksi DB), landing page kategori (query DB), login/logout, halaman semua role, API 401/403, CSRF, SPA. Periksa `/.env`, `/composer.json`, `/storage/...`, `/index.php` tidak membuka file. Bila login/403/500/503, lihat Runtime Logs (redaksi secret), APP_KEY, port/username/password, grant/schema, SSL, manifest, PHP/extension dan env guard. Jangan mengaktifkan APP_DEBUG production untuk troubleshooting.

Promote hanya commit yang CI PASS dan staged smoke PASS. Uji ulang domain production setelah promosi, catat waktu, SHA, URL nyata dan hasil. Rollback deployment melalui Vercel jika smoke gagal; rollback kode tidak otomatis rollback schema/data. Karena tidak ada migration baru Tahap 11, tidak perlu rollback skema lama. Jika ada perubahan di masa depan, rencanakan backup serta rollback kompatibel. Update README dengan link nyata setelah benar-benar terverifikasi. Tahap 12 telah mengemas source; verifikasi deployment masih wajib.

## 7. Pemetaan Modul VII dan referensi

Modul 7 §§1.7.1–1.7.2 membahas Git/Vercel, runtime komunitas, Supabase pooler dan pemisahan database. §1.8.2 memakai entry point api/index.php, force HTTPS dan vercel.json; §1.8.3 env Vercel, port 6543; §1.8.4 verifikasi landing, login dan CI/CD. ServiceHub memakai database session/cache (berbeda dari contoh modul cookie/array) agar rate limit, sesi dan data lintas instance persisten. CI gate dan promosi manual menggantikan auto-push deployment langsung. SPA tahap 09 dipertahankan. Hal yang baru berupa konfigurasi deployment, bukan fitur bisnis.

Dokumentasi eksternal diperiksa saat persiapan (bukan link proyek ServiceHub):
- https://github.com/vercel-community/php — runtime 0.8.0, Composer hook dan api/php.ini.
- https://example-php-8-4.vercel.app/ — contoh runtime upstream, PHP 8.4.27. BUKAN hosting ServiceHub.
- https://supabase.com/docs/guides/getting-started/quickstarts/laravel — pooler, TLS dan schema.
- https://supabase.com/docs/guides/database/connecting-to-postgres — format username custom role.
- https://vercel.com/docs/project-configuration/git-configuration — git.deploymentEnabled.
- https://vercel.com/docs/cli/deploy — --prod --skip-domain.
- https://vercel.com/docs/deployments/promoting-a-deployment — staged deployment/promote.
- https://vercel.com/docs/functions/limitations — batas payload.
