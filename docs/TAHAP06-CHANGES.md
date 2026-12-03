# Tahap 06 — Pembayaran, Dashboard dan Laporan

Basis: ZIP Tahap 05. Tidak ada migration lama diubah; migration baru menambah payments.revision, index status/paid_at, payment_histories.before_data/after_data, dan tabel payment_proofs (UUID PK, payment FK, uploader FK, mime, size, SHA256, content base64, timestamps). Down membalikkan struktur; backup dahulu karena rollback menghapus bukti dan metadata audit Tahap 06. Jangan downgrade database yang sudah memiliki bukti atau data penting. Model Payment/PaymentHistory diperluas, PaymentProof baru. `proof_path` adalah UUID internal; demo tunai tidak punya bukti. Bila ada data proof_path buatan sendiri dari luar tahap sebelumnya, perlu migrasi manual; tidak dilayani sebagai path file.

## Pembayaran

- `BillMath.php`: aritmetika harga persis dalam satuan 1/100 rupiah, batas DECIMAL(14,2), validasi jumlah, tanpa float dalam perhitungan tagihan.
- `ServiceOrderService::complete` memanggil `PaymentService::createBillLocked` dalam transaction penyelesaian; approved latest estimate service lines + netUsages price snapshot (tidak menghitung komponen estimasi belum terpakai atau yang dikembalikan); total tidak boleh melampaui estimasi. Fallback bill untuk order completed lama tanpa payment. Tagihan satu per order, invoice ULID unik. Tidak ada perubahan harga setelah complete. Data seed demo dipertahankan.
- `PaymentService` mengunci order dan payment, actor aktif dan policy diperiksa lagi, revision wajib pada perubahan; duplikat/stale ditolak. Tunai unpaid -> paid oleh staff; transfer/QRIS unpaid -> pending_verification -> paid atau unpaid jika ditolak. Customer/walk-in via staff memilih metode dan unggah. Staff tidak mencatat bukti atas nama customer terdaftar. Admin koreksi ke unpaid dengan alasan dan audit hanya sebelum delivered, tanpa refund/pencairan otomatis. Cash flow eksternal harus ditangani sebelum koreksi. Satu pembayaran penuh, tidak ada cicilan.
- `PaymentController` validasi MIME, extension, ukuran, required proof, larangan field nominal/status/verifikator. `PaymentService` memeriksa ulang ukuran dan MIME fileinfo dari isi. Tidak menjamin bukti dana autentik; staff wajib memeriksa dana yang masuk. Bukti sebagai attachment application/octet-stream (no-store, nosniff), tidak ada public URL. Unduh bukti aktif: admin/staff/customer pemilik; arsip hanya admin dengan izin koreksi. UUID scope melalui order/payment. `PaymentProof` menyembunyikan content_base64 dan hash dari serialisasi. Audit snapshot history disembunyikan dari serialisasi; referensi proof hanya dipakai dalam view admin.
- Strategi persistent: database storage private (MySQL lokal, PostgreSQL Supabase production), maksimum 2 MiB raw, base64 overhead ~33%, transaksi DB atomik. Tidak mengandalkan Vercel filesystem atau Storage URL publik. Periksa batas upload PHP/hosting, backup, retensi, kapasitas DB. Supabase Data API harus off atau tabel privat tidak diberi grant/policy anon/authenticated; DB role server yang terotorisasi saja. Untuk deployment besar pertimbangkan private Supabase Storage. Tidak ada deployment atau test cloud aktual. Tidak ada rekening/QRIS hardcode; pembayaran dilakukan melalui petugas.
- `payments.deliver` hanya staff + order completed + payment paid + paid_at/verifier valid + revision valid + catatan. Histori completed->delivered tersimpan; repeated delivery ditolak. Enum ServiceStatus mengizinkan completed->delivered secara struktur, tetapi hanya PaymentService melaksanakan dengan syarat. Tes Tahap 04 diperbarui untuk perilaku baru. Cancel setelah mulai, setelah tagihan/pelunasan, atau delivered tetap dibatasi aturan Tahap 04–05. Tidak ada endpoint pengubahan status bebas.
- Invoice menunjukkan tiket, pelanggan, barang, breakdown biaya, status pelunasan, verifikator, rincian snapshot jasa dan pemakaian bersih; print via browser. Nomor invoice disimpan, bukan dokumen PDF immutable. Data nama master/pelanggan yang ditampilkan dapat berubah; harga snapshot tidak berubah. Riwayat pembayaran dikoreksi dengan catatan, bukan hapus.

## Dashboard

`DashboardController`: admin total pelanggan/transaksi, aktif, in_progress, completed/delivered, total pembayaran paid, stok minimum, transaksi terbaru; 6 bulan trend transaksi dan pendapatan, distribusi status dengan groupBy. Chart.js ^4.5.0 melalui npm/dynamic import di resources/js/app.js. Grafik punya data alternatif teks; tidak ada statistik hardcode. Staff: pending, aktif, menunggu approval, completed belum lunas, completed paid. Technician: assigned scope, count status, board Blade per status (maks 5 item per kolom dengan link ke daftar). Customer: ownership, timeline recent, tagihan dan invoice. Tidak mengklaim SPA (tahap selanjutnya).

## Laporan

`ReportController`: admin + reports.view, query builder aggregate, date range setengah terbuka (from start, to+1 day), status allowlist, paginate 20, CSV seluruh hasil filter dan print maksimal 1000 baris. Periode default bulan berjalan, maksimal 367 hari kalender. CSV UTF-8 BOM, neutralisasi formula. Data query saat dibaca, tidak menyediakan snapshot audit laporan immutable. Report types:
- transactions: created_at dan status order, count dan sum tagihan;
- revenue: paid_at dan status order; hanya paid saat ini, koreksi mengeluarkan tagihan dari revenue; bukan rekonsiliasi kas historis;
- inventory: master stok/status saat ini dan aggregate mutasi in/out/return pada periode; filter aktif/nonaktif/minimum/habis;
- usage: created_at pemakaian, used/returned saat ini, harga snapshot dan nilai net;
- technicians: order created_at, status, group by current assigned technician, count active/finished/cancelled. Bukan jam kerja, teknisi tanpa transaksi tidak muncul.

## Permission baru

| Role | Permission |
|---|---|
| admin | payments.view, payments.bill, payments.correct, reports.view |
| staff | payments.view, payments.bill, payments.submit (walk-in saja), payments.verify, orders.deliver |
| customer | payments.view, payments.submit (milik sendiri) |
| technician | tidak ada permission pembayaran/laporan; tagihan dibuat otomatis saat complete |

## Route (auth, permission, policy)

GET /pembayaran (list), GET /pembayaran/{order} (show), GET /pembayaran/{order}/invoice, GET /pembayaran/{order}/proof/{proof}; POST /pembayaran/{order}/bill, /submit, /verify, /correct, /deliver. GET /laporan?type=transactions|revenue|inventory|usage|technicians&from=YYYY-MM-DD&to=YYYY-MM-DD&status=...&format=csv|print. Route name payments.* atau reports.index. Role seeder harus diperbarui saat upgrade. Tidak ada API baru.

## Pemetaan PBWL

| Modul | Materi | File |
|---|---|---|
| 1 | MVC, named routes, Blade inheritance/components, Vite | routes/web.php, PaymentController, DashboardController, ReportController, views/payments, views/reports, resources/js/app.js |
| 2 | migration/rollback, Eloquent relations, scope, eager loading, DB transaction, unique/FK, row lock | migration audit, Payment/PaymentProof/PaymentHistory, ServiceOrder, PaymentService |
| 3 | validasi controller, validated input, custom messages, query builder, count/sum/groupBy, filter, pagination, binding | PaymentController, DashboardController, ReportController |
| 5 | role & permission, auth session, role middleware, policy, @can | config/servicehub.php, seeders, routes/web.php, ServiceOrderPolicy, views |
| 6 | CSRF, ownership/IDOR, validation, stale request, price protection, private download, formula injection guard | PaymentController/Service, ReportController, Blade |
| 4,7 | belum dikembangkan | API, SPA, CI/CD, hosting tahap berikutnya; Chart.js bukan SPA |

Referensi teknis: https://www.chartjs.org/docs/latest/getting-started/integration ; https://supabase.com/docs/guides/storage/buckets/fundamentals (alternatif object storage; implementasi saat ini DB privat). Breeze tetap scaffolding adaptasi manual Tahap 02. Desain memakai layout kumulatif dan spesifikasi Master Prompt; gambar asli tidak tersedia. Lihat TESTING.md untuk pengujian aktual.
