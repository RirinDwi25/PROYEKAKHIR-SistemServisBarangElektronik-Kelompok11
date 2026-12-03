# Tahap 08 — Keamanan Web dan Otorisasi

Basis: ServiceHub-Tahap-07.zip. Cakupan hanya audit dan hardening; tidak menambahkan SPA, hosting, deployment, tabel bisnis atau dependency baru. Semua migration Tahap 07 dipertahankan. Desain Simple Industrial Tech Dashboard dipertahankan.

## Perubahan utama
- `app/Models/User.php`, seluruh Policy resource dan scope visibility: akun aktif, role tunggal yang valid, demo production diblokir. UserAccessService memvalidasi role internal di service layer dan menghitung hanya admin dengan role tunggal yang aktif; token/sesi dicabut saat perubahan akses.
- `app/Http/Middleware/EnsureAccountIsActive.php`, `EnsureApiAccountIsActive.php`: kontrol akun/role; session API write perlu header X-CSRF-TOKEN; Bearer Token wajib ability. Login web/API menolak akun tidak layak. Batas bcrypt 72 byte. Perubahan password re-check di locked row.
- `config/app.php`, `config/session.php`, `config/cors.php`, `config/database.php`, `.env.example`: debug production dipaksa off, HTTPS cookie + sesi terenkripsi production, cookie host-only HttpOnly SameSite Lax, same-origin CORS, TLS default PostgreSQL production.
- `SecurityHeaders.php`, `RejectSensitiveQuery.php`, `bootstrap/app.php`: no-store, CSP production, HSTS jika HTTPS, anti-framing/nosniff, no-referrer, proteksi response exception, sanitasi log QueryException saat debug false, secret tidak di-flash, URL dengan key rahasia ditolak.
- `routes/api.php`, `routes/web.php`, `AppServiceProvider`, `ReportController`, sidebar: tambahan route can, role/permission, Gate access-reports, dan rate limit tindakan web. Filter/sort binding serta server-calculated stock/payment/status tetap dipertahankan.
- `public/.htaccess`, `.gitignore`: penolakan dotfiles di Apache public, abaikan .env dan file credential lokal; bukan pengganti konfigurasi document root. `servicehub:security-check` memeriksa konfigurasi dasar tanpa mencetak nilai secret.
- `tests/Feature/SecurityAuditTest.php`: 14 metode pengujian keamanan; `tests/static/security-config.php`: pemeriksaan helper dan config debug tanpa framework.

## Keputusan desain dan dampak
1. Akun demo dengan empat email `.test` ditolak di production (termasuk token lama); bukan hanya seeder. Provision admin nyata saat deployment. Akun lokal tetap berfungsi. Role kosong/ganda diblokir, admin berwenang harus memperbaiki data secara terkontrol. Tidak ada route reset akses publik.
2. Frontend first-party tetap same-origin. Session API write menggunakan X-CSRF-TOKEN; external Bearer tidak perlu token CSRF. Tidak ada SPA atau CORS lintas origin baru.
3. Default enkripsi sesi berubah; sesi lama mungkin tidak terbaca dan perlu login ulang. Pertahankan APP_KEY. Tidak ada perubahan database bisnis.
4. CSP diterapkan pada production saja agar Vite HMR lokal tetap bekerja; rendering produksi belum diuji.
5. Audit source bukan jaminan keamanan; dependency audit, runtime HTTP, browser, DB locking, deployment dan storage access masih harus diverifikasi.

Pemetaan lengkap Modul 6, tabel temuan, mitigasi dan checklist production: `SECURITY-AUDIT.md`. Hasil aktual dan log: `TESTING.md`, `TAHAP08-static-tests.txt`, `runtime-attempt.txt`. Tidak ada endpoint demonstrasi yang sengaja rentan.
