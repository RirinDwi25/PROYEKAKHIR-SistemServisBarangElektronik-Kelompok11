# Audit keamanan ServiceHub — Tahap 08

## Cakupan dan metode
Audit source ZIP Tahap 07 berdasarkan Modul VI PBWL, bagian 1–11: prinsip input tidak tepercaya, least privilege, defense in depth; pemilik resource; XSS; query binding; CSRF; IDOR/BOLA/BFLA; konfigurasi; Gate, Policy, middleware can dan role; pengujian serta troubleshooting. Adaptasi studi kasus Mata Kuliah ke Customer, Technician, Staff dan Admin. Tidak ada pengujian terhadap target eksternal dan tidak ada route sengaja rentan. Payload pengujian berada di tests/Feature saja. Pemeriksaan adalah review source, bukan penetration test runtime. Modul menyebut baseline PHP 8.4.27 atau 8.5.12 untuk seri terkait; PHP 8.4.24 di lingkungan pembuatan berada di bawahnya. Rujukan implementasi Laravel 13: https://laravel.com/docs/13.x/csrf ; https://laravel.com/docs/13.x/errors ; https://laravel.com/docs/13.x/database ; https://github.com/laravel/framework/blob/13.x/src/Illuminate/Database/Connectors/Connector.php .

## Temuan dan perbaikan
Prioritas berikut adalah penilaian risiko kode/konfigurasi, bukan skor CVSS atau bukti eksploitasi.

| ID | Prioritas | Temuan review Tahap 07 | Perbaikan Tahap 08 | Verifikasi |
|---|---|---|---|---|
| SH-01 | Tinggi | APP_DEBUG mengikuti env tanpa guard production | config/app.php hanya mengizinkan debug pada local/testing; default example false | Pure PHP lulus; runtime belum |
| SH-02 | Tinggi | Seeder production ditolak, tetapi akun demo yang sudah terimpor masih bisa login | User::isProductionDemo, web/API login & middleware/policy menolak email demo pada non-local/testing; email demo dicadangkan | Feature test ditulis; belum dijalankan |
| SH-03 | Sedang | Role tunggal diasumsikan; data role ganda dari perubahan luar aplikasi dapat mencampur hak | User::mayUseServiceHub, role allowlist tunggal, policy/scope dan workflow reassignment fail closed | Feature test ditulis |
| SH-04 | Sedang | Password lama divalidasi sebelum transaction tanpa cek ulang pada locked row | lockForUpdate, re-check password aktif, reset token/sesi, refresh auth guard | Feature lama dan review; runtime belum |
| SH-05 | Sedang | API stateful bergantung pada CSRF middleware Sanctum; kontrak session vs bearer tidak eksplisit | Session transient token untuk write wajib X-CSRF-TOKEN; Bearer token tidak perlu CSRF, ability tetap wajib; CORS same-origin | Feature test ditulis |
| SH-06 | Sedang | Header keamanan tidak merata termasuk error response; beberapa halaman privat mungkin di-cache | SecurityHeaders pada respons normal dan exception; private/no-store, nosniff, anti-framing, no-referrer, permissions policy; CSP dan HSTS HTTPS production | Feature test ditulis; CSP browser belum diuji |
| SH-07 | Sedang | Query exception dapat memuat binding, termasuk bukti privat; parameter query arbitrer ikut link pagination | report QueryException tanpa binding saat debug off; dontFlash daftar secret; RejectSensitiveQuery; pagination gunakan parameter tervalidasi untuk endpoint utama | Review + Feature test; log proxy belum diuji |
| SH-08 | Sedang | Pengaturan cookie tergantung env lama/default framework | config/session.php: HttpOnly, SameSite Lax, host-only, production Secure + encrypt; PostgreSQL default require di production | Review + pure config helper; browser belum diuji |
| SH-09 | Rendah | Sebagian API policy hanya di controller/form request; menu laporan hanya memeriksa permission | can middleware pada resource/detail API, role+permission inventory, Gate access-reports pada route/controller/Blade | Review + Feature test |
| SH-10 | Sedang | Workflow/inventory mutation belum memiliki throttle khusus pada web | throttle 60/min pada aksi servis/inventory, limit login/payment/tracking/API dipertahankan | Review; runtime belum |
| SH-11 | Tinggi (lingkungan) | PHP lebih lama dari baseline Modul 6, Composer tidak tersedia; dependency belum bisa diaudit | Perintah servicehub:security-check, instruksi patch PHP, composer audit/npm audit | Belum terselesaikan di runtime |
| SH-12 | Sedang (deployment) | Root web atau Supabase Data API salah konfigurasi dapat mengekspos file/data | .gitignore diperkuat, Apache public/.htaccess menolak dotfiles, checklist public root/private schema | Belum diverifikasi pada hosting |

## Pemetaan kontrol Modul 6
| Materi | Implementasi | Bukti/pengujian yang disiapkan |
|---|---|---|
| Pemilik resource §1.3–1.4 | customers.user_id, devices.customer_id, service_orders.customer_id/technician_id, scopeVisibleTo | SecurityAuditTest IDOR/BOLA, dua technician berbeda |
| XSS §2 | Blade escaped {{ }}, komponen, chart JSON di atribut escaped, device-api.js textContent | Stored XSS disimpan sebagai teks dan diperiksa HTML escaped (bukan browser JS execution test) |
| SQL Injection §3 | where/whereLike dengan binding; allowlist sort; raw SQL hanya ekspresi statis; Laravel PDO connector defaults ATTR_EMULATE_PREPARES=false pada koneksi biasa | SQL search payload, toSql/getBindings dan DB::select parameter binding; MySQL/Pg belum diuji |
| CSRF §4 | x-form @csrf, default PreventRequestForgery, Sanctum stateful + X-CSRF-TOKEN explicit, bearer stateless | Test override runningUnitTests hanya pada container test, 419 tanpa token, sukses token benar; session API 419; bearer write sah |
| IDOR/BOLA §5 | Policy, ownership scope, route model binding, nested relation check untuk usage/proof | Foreign customer GET/DELETE, foreign order/status/timeline, foreign technician diagnose/progress |
| BFLA §5 | role middleware, permission middleware, Gate, Policy, fungsi internal dipisah | Customer/staff direct admin request dan report CSV denied |
| Mass assignment | validated()/safe(), whitelist fields, model fillable, server-owned status/stock/price, RoleSeeder | profile role payload diabaikan, owner override/amount/stock/status ditolak |
| Privilege escalation | UserPolicy, UserAccessService lock admin role, satu role valid, last active admin protected, token/sesi revocation | Multi-role fail closed dan RbacTest kumulatif |
| Misconfiguration §6 | APP_DEBUG, cookie, no-store, CSP/HSTS, .gitignore, demo restrictions, command security-check | Pure PHP, test error generic, .env 404 test, production demo denied |
| Gate §7 | access-internal, access-portal, access-reports; Gate::authorize / @can | laporan route+controller+sidebar |
| Policy §8 | semua policy resource, web/API Gate, @can | akses objek dan fungsi |
| Middleware §9 | auth, auth.session, auth:sanctum, role, permission, can, active middleware, throttles | direct HTTP Feature Test |
| Pengujian §10 & troubleshooting §11 | SecurityAuditTest, tes lama, panduan safe local | belum runtime; tidak ada /demo/sqli atau /demo/error |

Laravel 13 PreventRequestForgery bisa menggunakan Sec-Fetch-Site same-origin dan fallback CSRF token. Karena PHPUnit melewati CSRF framework secara default, test web mengganti hanya runningUnitTests() pada instance middleware test dan tidak menggunakan header origin same-origin. Browser API memiliki pemeriksaan eksplisit sendiri. Jangan menonaktifkan CSRF untuk seluruh /api karena API juga melayani sesi first-party.

## Bukti pembayaran, token, dan rahasia
Bukti disimpan privat di payment_proofs (base64), bukan public/storage. PaymentController::proof mewajibkan viewPayment policy dan pencarian bukti dalam relasi payment, serta membatasi histori lama kepada admin. Unduh sebagai attachment/octet-stream dan no-store. Tidak ada antivirus/malware scanning pada tahap ini: staff tetap harus berhati-hati membuka file unduhan, dan verifikasi dana secara manual. Hash SHA-256 untuk integritas, bukan enkripsi. Database dan backup harus dilindungi. JSON profile tidak memuat hash password/remember token; token plaintext hanya dikembalikan pada login token; tracking code hanya saat diterbitkan. Jangan catat body login, header Authorization, cookie, proof atau URL berisi rahasia pada proxy/log/APM. RejectSensitiveQuery tidak bisa menghapus log upstream yang sudah terjadi. .env tidak ada dalam ZIP; apabila pernah ter-commit, .gitignore tidak menghapus histori, lakukan rotasi rahasia dan penghapusan histori yang sesuai.

## Checklist production (belum deployment)
- APP_ENV=production, APP_DEBUG=false; `php artisan config:clear` sebelum build konfigurasi; `php artisan servicehub:security-check`. Pastikan HTTPS dan session/cache database persisten. Uji cookie Secure/HttpOnly/SameSite, CSP dan HSTS melalui browser pada domain aktual. CSP membolehkan Google Fonts; Vite dev server tidak dipakai pada production.
- Document root hanya public; jangan menyalin `.env`, log, source, backup, file private ke public. Verifikasi GET /.env, /.git/config, /composer.json = 403/404 pada server aktual. Apache rules bukan konfigurasi Vercel. Routing Vercel akan disiapkan di tahap deployment.
- Gunakan database production terpisah, bukan salinan seeder demo. Jika mengimpor data, nonaktifkan/hapus akun demo dengan prosedur aman dan rotasi password/token, provision admin non-demo secara terkontrol (tahap deployment). Jangan mengubah APP_ENV menjadi local di server publik.
- Supabase: gunakan koneksi server-only, TLS, schema aplikasi yang tidak diekspos melalui Data API; jika Data API tidak diperlukan, nonaktifkan. Pastikan role anon/authenticated tidak memiliki SELECT/INSERT/UPDATE/DELETE tabel bisnis, terutama payment_proofs, personal_access_tokens, users dan sessions. Jika schema public sudah terlanjur terekspos, administrator DB perlu meninjau grants/RLS pada semua tabel sebelum deployment. Jangan publish service role key. Uji anon dan authenticated secara terpisah pada proyek test. Tidak ada perubahan Supabase aktual dalam tahap ini.
- PostgreSQL transaction pooler dapat membutuhkan pengaturan prepared statement berbeda; gunakan koneksi session/direct yang mendukung native prepares selama pengujian, jangan mematikan query binding. Tentukan konfigurasi pooler pada tahap deployment.
- Jalankan composer audit dan npm audit setelah lockfile aktual terbuat, update patch kompatibel, ulangi test. Gunakan PHP patch terbaru kompatibel. Jangan expose PHP lama ke internet.
- Jalankan Feature Test di database test khusus, bukan database kerja; uji race conditions (locking stok, pembayaran, role) pada MySQL/PostgreSQL test, bukan hanya SQLite. Uji session revocation, file upload, CORS, CSRF di browser, CSP Chart.js, dan verifikasi response tidak membocorkan secret. Audit ini bukan sertifikasi keamanan atau bukti semua kerentanan tertutup.
