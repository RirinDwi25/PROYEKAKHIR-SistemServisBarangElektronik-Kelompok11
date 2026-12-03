# Tahap 11 — Perubahan dan pemetaan Modul 7

Baseline: ZIP Tahap 10 diekstrak langsung. Tidak ada fitur bisnis, migration, permission atau versi dependency baru. Composer manifest hanya ditambah hook `vercel`; dependency npm identik. Empat Feature Test baru untuk bootstrap admin production. Tidak ada deploy, push, migration atau seeder production yang dijalankan.

| Materi / kebutuhan | Lokasi | Implementasi | Hasil |
|---|---|---|---|
| Git/GitHub | `.gitignore`, `docs/DEPLOYMENT.md` | Nama repo wajib, template dan lockfile boleh ditrack, secrets/logs/build diabaikan | PASS ignore rules 26/26 (Git lokal); remote NOT RUN |
| Composer/npm | `composer.json`, `package.json`, workflow | Lockfile wajib, instalasi locked, audit dependency, Vite | FAIL lockfile generation/build; Composer unavailable |
| Continuous Integration | `.github/workflows/ci.yml` | Checkout, PHP/Node, matrix SQLite/MySQL/PG, PHPUnit, audit, production build | PASS struktur; remote NOT RUN |
| Continuous Delivery | `.github/workflows/ci.yml`, `vercel.json` | Manual main dispatch, all test jobs success, --skip-domain, no Git auto deployment | PASS struktur; remote NOT RUN |
| Runtime Laravel | `api/index.php`, `api/php.ini`, `public/index.php` | Komunitas vercel-php 0.8.0, fail-closed, scratch /tmp | PASS guard 503 lokal; remote NOT RUN |
| HTTPS | `AppServiceProvider.php`, entry point | force HTTPS production, cookie Secure; trust platform env | PASS source/lint; remote NOT RUN |
| Supabase | `config/database.php`, `deploy/*.sql`, env template | Schema private, Session/Transaction pooler, TLS, dedicated runtime login, parameter binding emulated | PASS config helper; real connection NOT RUN |
| Migration | `routes/console.php`, docs | migrate --force from isolated maintenance checkout; no fresh | NOT RUN production |
| Production admin | `ProductionAdminService.php`, `routes/console.php`, `ProductionAdminTest.php` | CLI hidden password, unique non-demo, transaction+admin role lock, no overwrite | PASS lint; PHPUnit NOT RUN |
| Persistence | `config/session.php`, cache/session env, prior `PaymentProof` | DB sessions/cache, database proof base64; no local persistent file | PASS config helper; remote NOT RUN |
| Assets | `vercel.json`, `composer.json`, `scripts/check-vite.mjs` | CDN path build/assets, manifest and chunks validation, dual build hooks | PASS synthetic 6/6; actual build FAIL |
| Sanctum SPA | `config/sanctum.php` | Exact prod + platform deployment hostname, CSRF and token old rules remain | PASS config synthetic; browser NOT RUN |
| Verification | `docs/PRODUCTION-VERIFICATION.md` | 30 verification scenarios | NOT RUN all remote |

Modul 7 reference sections 1.7, 1.8.2–1.8.4. Perbedaan dari contoh modul: session/cache database, bukan cookie/array; schema privat servicehub; CI matrix dan manual promotion untuk mencegah deploy gagal. Runtime target mengikuti 0.8.0 Modul 7; upstream contoh PHP 8.4.27 sesuai baseline Modul 6. Community runtime bukan runtime resmi Vercel dan perlu verifikasi build nyata. Tidak ada URL ServiceHub yang direka.

### Keputusan dan batasan

- `DB_SCHEMA=servicehub`, dedicated runtime PostgreSQL role `servicehub_app.<ref>`. Maintenance memakai owner melalui 5432, Vercel melalui 6543 dengan emulated prepares dan SSL. Role default search_path untuk pooler; runtime tidak memiliki DDL. Tidak ada transfer otomatis MySQL lama ke Supabase.
- Production proof tetap di database seperti Tahap 06; base64 bukan enkripsi khusus. Tidak menambah supplier/storage gateway, API atau fitur bisnis. Batas 2 MiB.
- Vercel entry menolak configuration unsafe; jika 503 baca Runtime Logs dan perbaiki, jangan melemahkan guard. Session/cache wajib database, stderr log, HTTPS. PHP 8.4.24 lingkungan penyusun tidak sesuai baseline dan tidak memiliki PDO driver. Build hook dan actual remote runtime belum diuji.
- Git auto deploy disabled; Actions staging only setelah semua CI PASS. Approval dan promosi manual. GitHub branch protection/approval tergantung plan dan harus disetel pemilik akun. Tidak ada real Vercel token/secret.
- Lockfile belum ada, karena Composer/registry tidak tersedia. CI sengaja gagal jika lockfile tidak ter-commit. Buat genuine lockfiles di Laragon. Tidak ada lockfile buatan, vendor/node_modules/build palsu, atau .env production dalam ZIP.
- `.gitignore` mengabaikan log audit text (tetap ada dalam ZIP sebagai bukti) dan rahasia, tapi file yang sebelumnya tracked harus dilepas dari index, kredensial yang bocor harus dirotasi.
- `ProductionAdminTest` menambah empat metode; suite lama tetap ada. Semua PHPUnit masih NOT RUN. Penerapan grant, SSL, Vercel routing, build asset, browser, dan workflow remote masih NOT RUN. Lihat `TESTING.md`.

### Integritas ZIP

Baseline 327 file. 313 file identik, 14 file lama diperbarui, 28 file baru, tidak ada file lama dihapus. Total 355 file. Seluruh 20 migration, package.json dan konfigurasi permission identik. Composer require/require-dev identik.
