# Tahap 04 — Transaksi dan Workflow Servis

Basis: ZIP ServiceHub-Tahap-03.zip. Semua migration lama tetap identik; tidak ada dependency atau tabel baru. UI mengikuti palet dan layout Tahap 02–03; gambar referensi asli tidak tersedia sebagai lampiran terpisah. Data demo yang sudah ada dipertahankan.

## Implementasi dan keputusan
- `ServiceOrderService`: transaksi DB, row locking pada order dan actor, authorisasi ulang, penerimaan, assignment, diagnosis, estimasi, keputusan, progres, penyelesaian, pembatalan, rotasi tracking. Nomor tiket ULID dengan constraint unique. Lock perangkat saat pembuatan mencegah pengajuan aktif ganda melalui aplikasi; constraint FK komposit menjaga pemilik perangkat. DB lintas engine belum diuji.
- `ServiceStatus` adalah graph transisi; tidak tersedia update status bebas dan tidak ada endpoint delivered. `ServiceOrderPolicy` adalah aturan akses objek dan aksi; scope `visibleTo` membatasi daftar. Route middleware menggabungkan auth/session/permission/can. Global middleware akun aktif tetap digunakan.
- Staff memilih perangkat dari master data yang sudah ada; tidak membuat master duplikat. Penerimaan walk-in langsung membuat histori pending dan received pada transaksi yang sama. Customer hanya mengajukan perangkat miliknya. Histori menyimpan actor dan created_at, termasuk catatan penugasan/diagnosis/progres (status tetap). Reassignment hanya setelah received sebelum completed; teknisi sebelumnya kehilangan akses. Admin mengawasi dan menugaskan, bukan melakukan diagnosis atau persetujuan pelanggan.
- Harga jasa dan spare part berasal dari master aktif, bukan input nominal klien; snapshot per item. Perhitungan integer cents untuk decimal(14,2), jumlah 1–100, maksimal 20 item berbeda. Tidak ada pemesanan/pengurangan stok; ketersediaan stok aktual bukan syarat quote pada tahap ini. Seluruh revisi dianggap material untuk keamanan. `expected_version` dan `estimate_id` mencegah pengajuan/approval versi basi. Estimasi pending yang digantikan ditandai `superseded`; versi approved lama tetap histori, tidak lagi menjadi dasar kerja. Penolakan kembali diagnosing untuk revisi; waktu keputusan ditelusuri melalui histori (approved_at hanya approval), actor dan catatan pada estimate. Staff hanya dapat mencatat keputusan walk-in tanpa akun, catatan wajib; registered customer harus menyetujui sendiri.
- Pembatalan: customer pending; admin/staff sebelum kerja dimulai. Bila pernah in_progress, ada pemakaian, atau pembayaran sudah diproses, tindakan ditolak walaupun status sekarang diagnosing/awaiting_approval. Tidak ada refund atau pengembalian barang otomatis. Cancellation pasca kerja ditunda sampai prosedur inventory/payment tersedia. Servis yang ditolak dapat direvisi atau dibatalkan jika memenuhi batasan itu.
- Tracking: POST dengan tiket dan secret acak 256-bit (64 hex), hash SHA-256 disimpan di order; kode plaintext hanya dikirim melalui flash session sementara dan ditarik saat halaman detail pertama dibuka. Regenerasi menginvalidasi kode sebelumnya; publik dapat melihat status dan timestamp saja, bukan detail/notes. Rate limiter 10/menit, respons error generik, cache no-store, tidak memuat kode pada URL atau old input. Pengguna internal harus memverifikasi identitas sebelum memberikan kode; jangan mencatat request body pada production. Tidak ada integrasi SMS/OTP. Demo lama perlu regenerasi kode.
- Penyerahan tetap tidak tersedia walau status completed dan data pembayaran demo ada. Inventory dan payment module belum dibangun. Semua dashboard, CRUD, akun, migration, dan seeder lama dipertahankan.

## Transisi
| Awal | Tujuan | Actor |
|---|---|---|
| pending | received | staff |
| received | diagnosing | teknisi ditugaskan |
| diagnosing | awaiting_approval | teknisi ditugaskan, sudah ada diagnosis |
| awaiting_approval | approved / diagnosing | customer pemilik / staff walk-in, keputusan versi terbaru |
| approved | in_progress | teknisi, versi terbaru disetujui |
| approved / in_progress | awaiting_approval | teknisi, revisi estimasi |
| in_progress | completed | teknisi, hasil pengecekan wajib, versi terbaru disetujui |
| pending / received / diagnosing / awaiting_approval / approved | cancelled | admin/staff; customer hanya pending; tidak pernah memulai perbaikan dan tidak ada pembayaran diproses |
| completed / delivered / cancelled | tidak ada | terminal Tahap 04 |

## Permission
| Permission | Admin | Staff | Technician | Customer |
|---|---|---|---|---|
| orders.view | ✓ | ✓ | tugas sendiri | milik sendiri |
| orders.create | — | ✓ | — | milik sendiri |
| orders.receive | — | ✓ | — | — |
| orders.assign | ✓ | ✓ | — | — |
| orders.work | — | — | tugas sendiri | — |
| orders.decide | — | walk-in | — | milik sendiri |
| orders.cancel | sebelum kerja | sebelum kerja | — | pending sendiri |
| orders.tracking | ✓ | ✓ | — | milik sendiri |

## Rute
GET `/servis`, `/servis/create`, `/servis/{order}`, `/servis/{order}/estimate` (orders.index/create/show/estimate.form). POST `/servis` (orders.store). POST `/servis/{order}/{action}` dengan action: receive, assign, begin-diagnosis, diagnose, estimate, decide, start, progress, complete, cancel, tracking. GET/POST `/tracking` (tracking.index/lookup). Tidak ada route DELETE transaksi atau delivered.

## Pemetaan materi PBWL
| Modul | Materi | Source |
|---|---|---|
| 1 | MVC, named route, controller, middleware, Blade, reusable component | routes/web.php, ServiceOrderController, TrackingController, views/service-orders, service-status |
| 2 | Eloquent, relasi, eager loading, query scope, transaksi, FK, agregasi | ServiceOrder, ServiceOrderService, migration lama |
| 3 | Form Request, validated input, validasi controller, custom messages, model binding, search/filter/sort/pagination | ServiceOrderRequest, ServiceEstimateRequest, controller, route |
| 5 | RBAC, role/permission, menu @can | config/servicehub.php, seeder sebelumnya, sidebar/portal, ServiceOrderPolicy |
| 6 | ownership, anti-IDOR, CSRF, XSS escaping, rate limit, no unrestricted status mutation | Policy, service, route, TrackingController, Blade |
| 4 dan 7 | Belum dimulai | API/Sanctum dan SPA/deployment pada tahap berikut |

## Pengujian
`tests/Feature/ServiceWorkflowTest.php` berisi pengujian request end-to-end yang belum dapat dijalankan di lingkungan pembuat ZIP. `tests/static/service-status.php` dapat dijalankan dengan PHP CLI tanpa Laravel. Detail aktual lihat TESTING.md. Tidak ada klaim runtime telah lulus.
