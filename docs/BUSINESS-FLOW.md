# Alur bisnis ServiceHub

## Aktor dan tanggung jawab
Admin mengelola master, user, inventory, penugasan, koreksi pembayaran dan laporan. Staff menangani penerimaan, walk-in, penugasan, kasir, verifikasi dan penyerahan. Technician hanya menangani pekerjaan yang ditugaskan. Customer mengelola perangkat, pengajuan, estimasi, pembayaran dan invoice sendiri. Role tunggal; registrasi publik selalu customer. Permission aktual: `config/servicehub.php` dan `app/Policies/`.

## Workflow utama
```mermaid
flowchart TD
 A[Pengajuan customer atau staff] --> B[pending]
 B --> C[received]
 C --> D[diagnosing]
 D --> E[awaiting_approval]
 E -->|Ditolak| D
 E -->|Disetujui| F[approved]
 F --> G[in_progress]
 F -->|Revisi| E
 G -->|Revisi| E
 G --> H[completed]
 H --> I[Tagihan otomatis]
 I --> J{Metode}
 J -->|Tunai| K[Staff menerima dana]
 J -->|Transfer atau QRIS| L[pending_verification]
 L -->|Ditolak| I
 L -->|Diverifikasi| M[paid]
 K --> M
 M -->|Koreksi admin sebelum serah terima| I
 M --> N[Staff menyerahkan barang]
 N --> O[delivered]
 B --> P[cancelled]
 C --> P
 D --> P
 E --> P
 F --> P
```
Staff boleh mencatat persetujuan walk-in dengan alasan dan waktu; customer terdaftar menyetujui sendiri. Pembatalan tunduk Policy dan kondisi bisnis: customer hanya pending, tidak boleh setelah pengerjaan pernah dimulai, ada pemakaian atau pembayaran. Diagram transisi bukan izin universal. `ServiceOrderService`, `ServiceStatus` dan `ServiceOrderPolicy` adalah otoritas. Histori mencatat waktu dan aktor.

## Inventory
Admin membuat master; stok masuk/keluar manual melalui `InventoryService` (transaction, row lock, referensi operasi unik). Estimasi menyatakan kebutuhan, bukan reservasi; technician mencatat pemakaian hanya pada transaksi sendiri yang in_progress dan estimasi terbaru disetujui. Stok/kuota harus cukup. Penambahan kebutuhan memerlukan estimasi baru dan persetujuan ulang. Snapshot harga dipertahankan. Admin dapat mengembalikan satu catatan pemakaian penuh yang masih layak sebelum completed/tagihan; mutasi pengembalian tidak menghapus histori. Tidak ada supplier/procurement atau return parsial.

## Pembayaran
Tagihan satu per transaksi completed: jumlah jasa dari estimasi terakhir disetujui + jumlah pemakaian bersih spare part berdasarkan snapshot harga. Harga master yang berubah tidak mengubah histori. Tagihan backend tidak boleh melebihi estimasi disetujui. Customer memilih tunai/transfer/QRIS manual; tunai diterima staff, transfer/QRIS memerlukan JPG/PNG/PDF maksimal 2 MiB. Bukti database privat dan verifikasi manual penerimaan dana. Status unpaid, pending_verification, paid; revision mencegah pengiriman ulang stale, audit sebelum/sesudah. Koreksi admin sebelum penyerahan bukan refund otomatis. Invoice dapat dicetak dari browser, hanya paid merupakan pelunasan. Staff menyerahkan barang jika completed+paid, paid_at dan verifikator valid, catatan wajib. `PaymentService` mengunci order dan payment; `PaymentProof` tidak publik.

## Tracking dan pelaporan
Tracking publik memerlukan tiket dan kode privat acak; kode di-hash, hasil hanya status dan timeline terbatas. Portal customer/SPA memakai autentikasi dan ownership. Monitoring admin/staff, Kanban technician, tracking customer memakai REST API session+CSRF. API eksternal memakai Bearer Token Sanctum. Dashboard statistik DB dan Chart.js; laporan admin: transaksi, pendapatan paid, inventory, pemakaian, performa teknisi. CSV/cetak berdasarkan filter. Laporan inventory menampilkan stok saat ini dengan mutasi periode, bukan saldo historis.

## Skenario demonstrasi lokal (belum diuji end-to-end di penyusun)
1. Login admin, buat kategori/jenis jasa/spare part, catat stok masuk.
2. Login customer, tambah barang baru lalu pengajuan; simpan kode tracking sekali.
3. Staff menerima barang, tugaskan technician aktif.
4. Technician diagnosis, buat estimasi jasa dan spare part.
5. Customer setujui; technician mulai, gunakan spare part yang disetujui, catat progres. Coba revisi dan approval ulang pada transaksi uji lain.
6. Technician selesaikan; tagihan muncul. Customer pilih metode dan unggah bukti jika nontunai; staff verifikasi dana.
7. Cetak invoice; staff serahkan. Cek histori, dashboard, laporan dan tracking.
8. Uji role silang, invalid status, kuota stok, bukti privat, API dan SPA. Jangan menggunakan data pribadi nyata; lakukan acceptance pada database terpisah.
