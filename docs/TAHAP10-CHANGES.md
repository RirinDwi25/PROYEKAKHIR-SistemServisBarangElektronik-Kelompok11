# Tahap 10 — Testing dan audit keseluruhan

Basis: ZIP ServiceHub-Tahap-09.zip, diekstrak ke folder terpisah. Tidak ada fitur bisnis baru, dependency baru, route baru, atau migration baru. Seluruh 20 migration dan manifest dependency Tahap 09 identik. Tidak ada deployment atau CI/CD baru. Review mencakup struktur seluruh source melalui lint, pemeriksaan referensi statis, serta pembacaan jalur bisnis, auth, API, keamanan, frontend dan test. Pemeriksaan statis bukan eksekusi aplikasi.

## Temuan, perbaikan dan batas verifikasi

| ID | Temuan | Perbaikan | Verifikasi |
|---|---|---|---|
| QA-01 | Default phpunit sebelumnya mengizinkan override DB dan guard menerima sembarang nama berakhiran `_test` | `phpunit.xml` memaksa SQLite memory; konfigurasi MySQL/PG lokal opt-in; `tests/Support/TestDatabaseGuard.php` hanya mengizinkan driver, nama, user, host dan schema yang ditentukan; menolak config cache/DB_URL | PASS 15 kasus pure PHP; NOT RUN koneksi Laravel |
| QA-02 | Test berganti akun dapat membawa hash sesi pengguna sebelumnya, sehingga auth.session dapat menggagalkan assertion yang sebenarnya menguji role lain | `tests/TestCase.php` asAccount() mengisolasi sesi ketika aktor berubah; tidak menonaktifkan middleware aplikasi | NOT RUN RegressionAuditTest |
| QA-03 | Test rollback/fresh dapat mengganggu state statis RefreshDatabase suite | MigrationTest proses terpisah, tanpa preserve global state; pemeriksaan tabel kumulatif tambahan | NOT RUN migration/rollback semua driver |
| QA-04 | Aritmetika estimasi menduplikasi aturan perhitungan tagihan dan batas nominal | ServiceOrderService memakai BillMath::cents/line/add/decimal; kesalahan menjadi validation error | PASS 43 kasus BillMath; NOT RUN rollback overflow via HTTP |
| QA-05 | API statistik staff menghitung unpaid berbeda dengan Blade, terutama order completed lama tanpa payment | DashboardController API menyamakan scope staff | NOT RUN RegressionAuditTest |
| QA-06 | Validasi tanggal akhir laporan membandingkan field from yang mungkin tidak diberikan | ReportController membandingkan tanggal efektif setelah menerapkan default, tetap membatasi 367 hari | NOT RUN RegressionAuditTest |
| QA-07 | URL API Blade absolut dapat berbeda dari origin browser di belakang proxy; transport belum membatasi target sebelum mengirim CSRF | `device-api.js` dan `api-client/devices.blade.php` memakai relative `/api/v1`, menolak absolute URL, network path, traversal di luar prefix, fragment dan encoded path separator/dot; query tetap dapat dikirim | PASS 16 mock HTTP/transport; NOT RUN browser dan proxy |
| QA-08 | Security check hanya mengaudit environment bernama production, sedangkan config menganggap staging juga production-like | SecurityConfiguration dan console command memeriksa seluruh env selain local/testing | PASS 25 pure PHP; NOT RUN Artisan command |
| QA-09 | Seeder demo delivered memiliki waktu pengajuan/histori kurang konsisten dan usage belum mereferensikan estimate item | DemoSeeder memberi timeline kronologis dan menghubungkan usage ke snapshot estimasi | NOT RUN fresh demo seeding; tidak mengubah data lama |
| QA-10 | File cache dan dump DB lokal belum seluruhnya diabaikan; command identitas masih menyebut tahap 01 | .gitignore diperketat; servicehub:info menyebut tahap 10 | PASS pemeriksaan paket tidak berisi cache/.env; NOT RUN Artisan |
| QA-11 | PHP 8.4.24 di bawah baseline Modul 6, Composer/ekstensi framework dan PDO driver tidak tersedia | Dokumentasikan prasyarat dan prosedur Laragon; tidak menurunkan versi atau mengabaikan platform reqs | FAIL pemeriksaan kesiapan runtime; belum dapat diperbaiki di container |
| QA-12 | Tidak ada lockfile, registry tidak bisa di-resolve, npm offline tidak memiliki cache Inertia | Dokumentasikan bootstrap lockfile melalui install; jangan mengarang lockfile | FAIL npm ci/install/build; NOT RUN resolusi dependency dan audit advisory |

## Cakupan risiko sisa
- Semua controller, policy, model, migration, Form Request, service class, view, JS dan Vue tetap tersedia; lint dan scanner dijalankan terhadap source yang relevan. Review manual difokuskan pada jalur utama dan temuan di atas, bukan formal proof atau penetration test.
- Laravel Breeze masih scaffolding adaptasi manual. Composer package discovery, route binding, Sanctum, Inertia, Blade compilation, PHPUnit, migration, seed, upload, Chart.js, HMR, CSS, responsive dan browser tidak bisa diverifikasi di container.
- Uji MySQL/PostgreSQL termasuk isolasi/locking, race condition, collation dan referential constraints diperlukan. SQLite memory tidak menguji row locks nyata. Lihat `DB-COMPATIBILITY.md`.
- Bukti pembayaran masih disimpan base64 di database privat, bukan object storage/scan malware; pembatasan akses DB/Supabase dan backup belum diverifikasi. CSP/HTTPS/secure cookie harus diuji di host sebenarnya pada tahap yang berwenang.
- Jangan gunakan akun demo atau DB import demo sebagai production. Data demo lama tidak diubah oleh QA-09; perbaikan untuk fresh seeding pada database testing baru. Nama kategori/jasa dapat berbeda sensitivitas huruf menurut collation DB; belum disamakan secara case-insensitive lintas DB.
- Gambar referensi asli tidak tersedia terpisah; desain sebelumnya dipertahankan, tidak ada screenshot runtime. Tidak ada CI/CD, provisioning admin production, atau deployment pada tahap ini.

Laporan: `TESTING.md`, `AUDIT-MODUL-1-7.md`, `LARAGON-TESTING.md`, `DB-COMPATIBILITY.md`, log `TAHAP10-*.txt`. Status PASS hanya untuk tes yang benar-benar dijalankan; NOT RUN untuk fitur runtime yang tidak dapat mulai, FAIL untuk command yang dieksekusi dan gagal. Tidak ada klaim stabil sebelum semua pengujian utama lulus.
