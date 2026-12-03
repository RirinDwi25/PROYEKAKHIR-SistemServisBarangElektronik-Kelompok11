# Checklist verifikasi deployment — Tahap 11

Belum ada akses akun/repository/domain/project Supabase. Semua pengujian remote di bawah **NOT RUN**. Isi PASS hanya bila benar-benar berhasil diuji, FAIL bila pengujian dilakukan dan gagal. Cantumkan bukti nonrahasia (screenshot teredaksi, run ID, SHA, tanggal, HTTP status). Uji full workflow dengan database acceptance terpisah. Production smoke non-destruktif; jangan menjalankan fresh, PHPUnit atau seed demo pada production.

Target repository yang diberikan: https://github.com/RirinDwi25/PROYEKAKHIR-SistemServisBarangElektronik-Kelompok11 (akses/push belum diverifikasi)
Commit SHA: belum tersedia
GitHub Actions run: belum tersedia
Supabase project: belum diverifikasi (jangan menulis kredensial)
Staged deployment URL: belum tersedia
Production URL: belum tersedia
Waktu verifikasi: belum dilakukan

| ID | Pemeriksaan | Kriteria | Hasil |
|---|---|---|---|
| 01 | Repo | Nama repo wajib, lockfile ter-track, rahasia/log tidak ter-track | NOT RUN |
| 02 | CI SQLite | Feature/Unit, audit dan build lulus | NOT RUN |
| 03 | CI MySQL | Database khusus test, test lulus | NOT RUN |
| 04 | CI PostgreSQL | Database khusus test, test lulus | NOT RUN |
| 05 | CI gate negatif | Failed CI tidak menjalankan stage/promote; uji konfigurasi pada branch test, tanpa deploy production | NOT RUN |
| 06 | Supabase migration | migrate status lengkap pada schema servicehub; tanpa fresh | NOT RUN |
| 07 | Supabase TLS/grants | Owner migration terpisah, runtime role terbatas, Data API non-exposed | NOT RUN |
| 08 | Production admin | Admin unik, password hashed, demo tidak aktif/tidak dapat login | NOT RUN |
| 09 | Build Vercel | Composer/custom runtime dan Vite CDN berhasil; actual PHP dan pdo_pgsql kompatibel | NOT RUN |
| 10 | Entry | /up 200, landing query kategori berhasil, HTTPS | NOT RUN |
| 11 | Assets | CSS/JS, chunk Vue dan grafik tanpa 404/mixed content/CSP error | NOT RUN |
| 12 | Auth | Login/logout dan registrasi, session database persisten lintas request | NOT RUN |
| 13 | Admin | CRUD pelanggan/kategori/perangkat/layanan/akun, permission admin | NOT RUN |
| 14 | Staff | Penerimaan, walk-in, penugasan, akses master terbatas | NOT RUN |
| 15 | Technician | Hanya tugas sendiri, diagnosis/estimasi/progres, penggunaan stok | NOT RUN |
| 16 | Customer | Hanya servis/perangkat sendiri, approval/reject, tracking | NOT RUN |
| 17 | Workflow | Pending hingga completed/delivered dengan histori; invalid transition ditolak | NOT RUN |
| 18 | Inventory | Mutasi, stok negatif/ganda ditolak, snapshot dan pengembalian | NOT RUN |
| 19 | Payment | Tagihan backend, tunai/transfer/QRIS manual, verifikasi/koreksi | NOT RUN |
| 20 | Proof | Upload <=2 MiB, download privat, bukti bertahan setelah request/deployment baru | NOT RUN |
| 21 | Invoice | Cetak, lunas dan penyerahan hanya completed+paid | NOT RUN |
| 22 | Dashboard | Statistik empat role dan Chart.js berdasarkan DB | NOT RUN |
| 23 | Reports | Filter, CSV, cetak, izin admin | NOT RUN |
| 24 | REST API | Login token, bearer, me, CRUD, status, logout/revoke, 401/403/404/422/429 | NOT RUN |
| 25 | Browser Fetch | Session+CSRF, tanpa token di source, CRUD dan error state | NOT RUN |
| 26 | SPA | Monitoring, Kanban, tracking, Link/router tanpa full reload, state | NOT RUN |
| 27 | Security | IDOR/BOLA/BFLA, role escalation, invalid input, akun nonaktif, CSRF | NOT RUN |
| 28 | File dan error | /.env, /composer.json, /index.php, /storage/... tidak mengungkap source/data; debug false | NOT RUN |
| 29 | Browser UI | Desktop/mobile responsif, menu, console, history Back/Forward | NOT RUN |
| 30 | Promosi | SHA staging sesuai CI hijau, manual promote deployment yang diuji, domain production smoke ulang | NOT RUN |

Catatan: jangan gunakan password demo yang terdapat pada dokumen historis untuk production. Simpan bukti pengujian dan ID deployment privat; log dapat memuat informasi pelanggan, redaksi sebelum membagikan.
