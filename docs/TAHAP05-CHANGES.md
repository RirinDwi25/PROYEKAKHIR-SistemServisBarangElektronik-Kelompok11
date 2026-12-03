# Tahap 05 — Inventory Spare Part

Melanjutkan ZIP Tahap 04, tanpa mengganti framework, layout, dependency, atau migration sebelumnya. Inventory tidak mengimplementasikan supplier, procurement, pembayaran atau penyerahan. Desain memakai layout internal, palet navy/royal/orange, komponen Blade yang telah ada. Gambar referensi asli tidak tersedia; desain mengikuti Master Prompt dan source lama.

## Perubahan dan keputusan
- Resource master `SparePartController` dengan `SparePartRequest` dan `SparePartPolicy`. Kode unik dinormalisasi uppercase, harga decimal dua tempat, status, minimum, pencarian, filter, allowlist sorting, pagination. Stok awal nol; stock tidak boleh dikirim pada create/update. Hapus hanya tanpa stok/mutasi/pemakaian/estimasi; FK tetap menjadi pengaman.
- `InventoryService` mengunci row transaksi servis (untuk penggunaan/return), user dan spare part di dalam DB transaction. Mutasi master mengunci user dan spare part. Semua perubahan stok dan audit atomik, termasuk history order. `StockMath` membatasi saldo integer nonnegatif hingga 2^31-1 agar portabel. Tidak ada mutasi stok langsung lewat form master. Manual out hanya untuk non-servis; admin dapat merekonsiliasi master nonaktif. Staff tidak bisa mengubah harga/stock atau melihat harga beli dan histori mutasi.
- Permintaan kebutuhan menggunakan rincian estimasi existing, tanpa membuat tabel permintaan/reservasi tambahan. Teknisi hanya pada pekerjaan miliknya; estimasi baru menunggu persetujuan. Pemakaian hanya `in_progress` dan versi terbaru approved, tanpa tagihan, spare part aktif, jumlah kumulatif bersih dalam batas estimasi, stok cukup. Harga pemakaian dari estimate item approved. Estimasi baru tidak dapat membuang komponen yang sudah digunakan atau menurunkan qty di bawah pemakaian bersih. Harga snapshot lama dipertahankan untuk komponen yang masih memiliki pemakaian bersih (termasuk unit tambahan pada revisi). Jika semua sudah dikembalikan, harga master terbaru dapat digunakan pada versi baru. Semua revisi membutuhkan persetujuan ulang.
- Idempotensi: UUID request mutasi manual unik per part; penggunaan UUID unik per order melalui usage_reference. Request replay identik tidak mengurangi stok kembali. Konflik payload pada reference yang sama ditolak. Dua reference berbeda adalah operasi berbeda, tetap dibatasi qty/stok. Histori tidak dihapus.
- Return admin-only: pengembalian penuh satu usage row, alasan wajib dan hanya untuk komponen layak stok. Status aktif sebelum completed, delivered, cancelled; belum ada tagihan. Return menambah stok dan membuat movement `return`, mengisi returned_at/by dan FK return_movement_id; pengulangan tidak mengembalikan lagi. Stok keluar asli dan harga snapshot tetap. Tidak ada return parsial atau refund. Batas pembatalan Tahap 04 tetap, bahkan jika semua usage sudah dikembalikan. Tidak ada delivery route.
- `netUsages()` untuk konsumsi bersih tahap pembayaran berikutnya. `usages()` dan `spareParts()` tetap histori lengkap, jangan digunakan langsung untuk tagihan bersih. Demo delivered lama tetap ada dan tidak dapat di-return.

## Migration tambahan
`2026_01_01_000017_add_inventory_audit_fields.php` menambahkan `stock_movements.request_reference` (nullable; unique composite dengan spare_part_id) dan `service_spare_parts.estimate_item_id`, `returned_at`, `returned_by`, `return_movement_id` (unique nullable FK). Catatan historis lama boleh null. Rollback tersedia, tetapi rollback setelah pemakaian nyata dapat menghilangkan audit pengembalian; jangan lakukan pada database kerja. Migrasi diuji sintaks saja; runtime lintas engine belum diperiksa.

```mermaid
erDiagram
 SERVICE_ORDERS ||--o{ SERVICE_SPARE_PARTS : usage
 SPARE_PARTS ||--o{ SERVICE_SPARE_PARTS : part
 SERVICE_ESTIMATE_ITEMS o|--o{ SERVICE_SPARE_PARTS : approved_snapshot
 SPARE_PARTS ||--o{ STOCK_MOVEMENTS : stock_audit
 SERVICE_SPARE_PARTS o|--o| STOCK_MOVEMENTS : original_out
 STOCK_MOVEMENTS o|--o| SERVICE_SPARE_PARTS : return_movement
 USERS o|--o{ SERVICE_SPARE_PARTS : return_actor
```

## Permission dan rute
| Permission | Role |
|---|---|
| inventory.view | admin, staff |
| inventory.manage | admin |
| inventory.use | technician (assigned + orders.work) |

`inventory.parts.*`: tujuh resource routes `/inventory/parts`, plus POST `/inventory/parts/{spare_part}/adjust`. POST `/servis/{order}/parts/consume` (`orders.parts.consume`); POST `/servis/{order}/parts/{usage}/return` (`orders.parts.return`). Semua auth/session, izin role/Policy; backend cek ulang ownership dan status pada lock. Kebutuhan memakai `orders.estimate.form`/`orders.estimate`.

## Pemetaan materi PBWL
| Modul | Materi | File |
|---|---|---|
| 1 | MVC, named routes, Blade/komponen | routes/web.php, resources/views/inventory, service-orders/inventory.blade.php |
| 2 | Migration/rollback, FK, unique, Eloquent, relationships, scope, eager loading, transaction | migration 000017, SparePart, StockMovement, ServiceSparePart, ServiceOrder, InventoryService |
| 3 | CRUD, resource route/controller, Form Request, validasi controller, pencarian, filter, sorting, pagination | MasterData/SparePartController, MasterData/SparePartRequest, ServiceInventoryController |
| 5 | Role, permission, middleware, menu | config/servicehub.php, sidebar, RoleSeeder |
| 6 | Policy, CSRF, escaped Blade, ownership, idempotensi, snapshot, mass assignment | SparePartPolicy, ServiceOrderPolicy, InventoryService, ServiceOrderService, requests |

Modul 4 dan 7 masih di tahap selanjutnya. Lihat TESTING.md untuk pengujian aktual dan batasan.
