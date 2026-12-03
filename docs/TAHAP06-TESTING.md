# Hasil pengujian aktual — Tahap 06

Lingkungan: PHP 8.4.24, Node 22.16.0, PDO tersedia tetapi tidak ada driver. Composer tidak tersedia; vendor dan node_modules tidak ada. Registry npm gagal DNS (EAI_AGAIN). Dependency Chart.js ^4.5.0 dideklarasikan sesuai integrasi npm `chart.js/auto`, tetapi resolusi package aktual belum dapat dilakukan. Tidak ada composer.lock/package-lock.json baru dan build Vite belum berhasil. Breeze tetap adaptasi scaffolding manual dari tahap sebelumnya. Gambar referensi UI asli tidak tersedia, desain mempertahankan layout Master Prompt.

| Pengujian aktual | Hasil |
|---|---|
| PHP syntax lint non-Blade | 120/120 lulus |
| Node syntax check | 4/4 lulus |
| JSON composer/package | parsing lulus |
| BillMath (tanpa Laravel) | 43/43 lulus, aritmetika presisi dan input salah |
| CSV guard (tanpa Laravel) | 15/15 lulus |
| ServiceStatus (tanpa Laravel) | 81/81 transisi, 9/9 label |
| StockMath (tanpa Laravel) | 140/140 lulus |
| Migration lama | 18/18 identik |
| Artisan route:list | exit 255, vendor/autoload.php tidak ada |
| Artisan test --filter=PaymentTest | exit 255, vendor/autoload.php tidak ada |
| Artisan test --filter=DashboardReportTest | exit 255, vendor/autoload.php tidak ada |
| npm run build | exit 127, vite: not found |
| npm view chart.js@4.5.0 | exit 1, EAI_AGAIN DNS |
| Feature tests | 84 metode test tertulis, 14 baru; 0 dieksekusi |

Log aktual: `php-lint.txt`, `js-lint.txt`, `runtime-attempt.txt`. Pemeriksaan PHP tidak mengompilasi Blade; tes mandiri tidak membuktikan HTTP, database migration/rollback, transaksi, row locking, idempotensi, otorisasi, SQL laporan, private proof, invoice browser atau Chart.js sudah berjalan. Tidak ada klaim kompatibilitas runtime MySQL/PostgreSQL, upload cloud, atau deployment berhasil. Uji keduanya di database testing terpisah.

## Feature Test baru (ditulis, belum dijalankan)

`PaymentTest` (8 metode):
1. Tagihan dari harga snapshot jasa dan pemakaian bersih (pengembalian dikecualikan, harga master diubah), satu invoice dan satu audit saat generate ulang.
2. Tunai hanya staff; penyerahan sebelum lunas ditolak; pembayaran dan penyerahan ulang ditolak; status history.
3. Transfer/QRIS bukti privat, rejection dan resubmission, akses staff/customer/technician, konfirmasi lunas.
4. File tidak valid/terlalu besar/absen, nominal dan status injection.
5. Koreksi admin, audit before/after, stale revision setelah unggah ulang.
6. Walk-in melalui staff, customer lain dilarang, koreksi setelah delivered ditolak.
7. Invoice lunas/belum lunas, akses pemilik dan petugas.
8. Tagihan sebelum completed ditolak, akun nonaktif ditolak.

`DashboardReportTest` (6 metode): admin count/sum/Chart data, scope dashboard setiap role, lima laporan dan print, filter periode/status dan revenue, CSV dan formula guard, role restriction termasuk export.

Tes Tahap 04 diperbarui: completed kini membuat unpaid bill dan unpaid delivery ditolak, menggantikan asumsi bahwa route penyerahan tidak ada. Semua tes lain dipertahankan.

## Perintah lokal

```powershell
php tests/static/bill-math.php
php tests/static/csv-guard.php
php tests/static/service-status.php
php tests/static/stock-math.php
php artisan config:clear
php artisan test --filter=PaymentTest
php artisan test --filter=DashboardReportTest
php artisan test
```

Default SQLite in-memory; gunakan test database MySQL/PostgreSQL dengan `_test` suffix dan DB_URL kosong untuk uji FK/locking engine. Test tidak memodifikasi database utama. Untuk uji browser, jalankan workflow dari perangkat baru -> received -> assign -> diagnose -> estimate -> approve -> start -> consume parts -> complete. Periksa total, pilih tunai atau unggah file transfer/QRIS, lihat bukti dari staff, tolak dan unggah ulang, konfirmasi hanya setelah dana diterima, cetak invoice, serahkan barang. Uji admin koreksi sebelum delivered, user lain mencoba akses invoice/bukti, request revision lama, dan role report. Bandingkan angka grafik/laporan terhadap database; coba filter tanggal, print dan CSV. Untuk concurrency nyata, kirim dua request verifikasi dengan revision sama secara serentak ke DB test MySQL/PostgreSQL; satu saja boleh sukses. Uji backup/rollback pada database kosong terpisah; jangan rollback migration bukti pada database kerja. Uji file asli dan upload limit PHP/hosting. Belum ada hasil browser atau cloud aktual.
