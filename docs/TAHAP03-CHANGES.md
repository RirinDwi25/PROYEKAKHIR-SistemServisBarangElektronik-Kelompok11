# Tahap 03 — Master Data dan CRUD

## Cakupan
Melanjutkan ZIP Tahap 02, tanpa perubahan migration atau dependensi. Semua file lama dipertahankan; arsip dokumentasi tahap sebelumnya tersedia. Empat resource lengkap (index, create, store, show, edit, update, destroy), teknisi melalui UserController lama (filter role, sort, pagination dan shortcut), bukan tabel terpisah. Spare part, transaksi servis dan tahap berikutnya tidak diimplementasikan.

## Permission default (guard web)
| Permission | admin | staff | technician | customer |
|---|---|---|---|---|
| customers.manage | ya | ya | tidak | tidak |
| categories.view | ya | ya | tidak | tidak |
| categories.manage | ya | tidak | tidak | tidak |
| devices.view | ya | ya | tidak | ya (milik sendiri) |
| devices.manage | ya | ya | tidak | ya (milik sendiri) |
| services.view | ya | ya | tidak | tidak |
| services.manage | ya | tidak | tidak | tidak |
| users.manage (Tahap 02) | ya | tidak | tidak | tidak |

Policy memeriksa role, permission dan status aktif; perangkat customer juga diperiksa terhadap relasi customers.user_id. Scope visibleTo() membatasi query daftar, termasuk pencarian dan agregasi. Staff dapat diberi permission manage kategori/layanan secara eksplisit oleh pengelolaan konfigurasi terpercaya; UI manajemen akun tidak menyediakan pemberian permission arbitrer. Seed PermissionSeeder lalu RoleSeeder menyelaraskan konfigurasi. Menu dan action menggunakan @can, bukan satu-satunya lapisan proteksi.

## Route
Resource prefix `/master`, nama `master.{customers|categories|devices|service-types}.{action}`. Tiap resource:
| Method | Path relatif resource | Action |
|---|---|---|
| GET | / | index |
| GET | /create | create |
| POST | / | store |
| GET | /{model} | show |
| GET | /{model}/edit | edit |
| PUT/PATCH | /{model} | update |
| DELETE | /{model} | destroy |
Parameter: customer, category, device, service_type. Route Model Binding. Middleware auth, auth.session, role dan permission; controller dan FormRequest memakai Gate/Policy. Validasi query langsung di controller melalui MasterController; field mutasi melalui FormRequest dengan pesan Indonesia. HTML form memakai CSRF, method spoofing, old dan @error. Error validasi: redirect/session (web), 422 (JSON). Akses terlarang: 403; model tidak ditemukan: 404.

## Keputusan desain dan integritas
- Pelanggan walk-in dibuat tanpa user_id; request user_id ditolak. Pelanggan terdaftar tidak dihapus melalui master data meskipun belum punya transaksi. Edit nama pelanggan terdaftar menyelaraskan users.name dalam transaksi, bukan email/password/role/status.
- Pemilik perangkat ditetapkan server untuk customer dan dipilih valid untuk admin/staff saat create. Tidak ada pemindahan kepemilikan pada edit untuk semua role; field customer_id ditolak. Kategori wajib ada. Model/brand/seri dapat dikoreksi; histori mengacu data master terkini (tidak mengubah snapshot harga). Nomor seri tidak dipaksa unik karena skema tahap 01 mengizinkan kosong dan duplikat.
- Delete pelanggan jika tidak terdaftar dan tidak punya barang/transaksi; kategori jika tidak digunakan; perangkat jika tidak punya order; jenis layanan jika tidak punya estimate item. Pengecekan di transaksi dengan row lock; FK tetap menjadi perlindungan akhir, pelanggaran constraint referensial saat delete dikonversi menjadi error validasi. Tidak ada cascade untuk menghapus histori. Master tanpa dependensi dihapus permanen melalui konfirmasi; layanan berhistori dapat dinonaktifkan.
- Harga decimal(14,2), validasi 0 hingga 999999999999.99 dengan maksimal 2 desimal; snapshot unit_price/subtotal estimasi tidak diubah. Kategori dan nama layanan mengikuti unique constraint serta collation database yang sudah ada; sensitivitas huruf besar/kecil dapat berbeda antardatabase.
- Pencarian menggunakan whereLike dan binding, wildcard `%` dan `_` mengikuti semantik LIKE; sorting whitelist, arah asc/desc, limit halaman 10/25/50, tie breaker id, query filter dipertahankan pada pagination. Filter pelanggan terdaftar/walk-in, kategori digunakan/belum, perangkat kategori/pemilik (internal saja), layanan aktif/nonaktif.
- Pilihan pemilik/kategori pada form mengambil data master yang valid; dropdown sederhana sesuai skala tugas. Data besar kelak dapat memerlukan pencarian opsi di server.
- UI mempertahankan palet, layout internal dan portal customer, menambahkan komponen master-filters, master-actions, master-delete; form/tabel/button/card/badge/pagination/empty-state/modal lama digunakan ulang. Tambah icon device/layers, guard menu dan shortcut daftar teknisi. Gambar desain referensi asli tidak tersedia di lampiran; mengikuti spesifikasi Master Prompt dan layout Tahap 02. Belum diuji pada browser.

## Pemetaan materi PBWL
| Modul | Materi | Implementasi | Test target |
|---|---|---|---|
| 1 | MVC, named/group/resource routes, Blade, component | routes/web.php, app/Http/Controllers/MasterData, resources/views/master | render index/form/show dan rute |
| 2 | Migration, relasi, FK, fillable, casts | 17 migration lama, 4 model master, scopeSearch, scopeVisibleTo | relasi perangkat, FK delete/insert, snapshot harga |
| 2 | Eager loading, query scope | with(), withCount(), search(), visibleTo() | relasiLoaded, agregasi, data terisolasi |
| 3 | CRUD Resource Controller + Route Model Binding | 4 controller resource, 28 route method/action combinations (update PUT/PATCH) | CRUD lengkap, 404/403 |
| 3 | Validasi controller + Form Request | MasterController::filters, 4 request + MasterRequest | data kosong, invalid owner/category, unique, harga |
| 3 | Mass assignment dan validated data | validated(), safe()->only(), field owner missing, model fillable | user_id, role/status, owner manipulation |
| 3 | CSRF, method spoofing, old, @error | components/form, input, select, textarea | submit dan pesan validasi |
| 3 | Query Builder, search, filter, sorting, agregasi, pagination | MasterController::listing, model scopes, withCount, UserController | filter, sort allowlist, page 1/2 |
| 5 | Auth, role, permission, Blade | config/servicehub.php, seeder Tahap 02, middleware, @can | role, revoked permission, admin technician management |
| 6 | Policy, IDOR, XSS, SQL injection, privilege escalation | 4 policy, scopeVisibleTo, escaped Blade, bound queries, validation | akses lintas pemilik, injection sort, escape XSS |

Pemetaan berarti source code tersedia; tidak berarti lulus runtime. Lihat TESTING.md. Modul 4 dan 7 belum diimplementasikan pada tahap ini.
