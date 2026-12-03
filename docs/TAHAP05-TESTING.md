# Hasil pengujian aktual — Tahap 05

Lingkungan pembuat ZIP: PHP 8.4.24, Node 22.16.0; Composer tidak tersedia, PDO drivers kosong, vendor dan node_modules tidak tersedia. Dependency tidak berubah dari Tahap 04. Tidak ada composer.lock/package-lock.json atau Vite build baru. Breeze masih scaffolding manual dari tahap sebelumnya. Gambar UI asli tidak tersedia; desain mengikuti source dan Master Prompt.

| Pemeriksaan | Hasil aktual |
|---|---|
| PHP lint non-Blade | 110/110 lulus (`php-lint.txt`) |
| Node --check | 4/4 lulus |
| JSON composer/package | parsing berhasil |
| StockMath tanpa Laravel | 140/140 kombinasi aritmetika dan batas kuantitas lulus |
| ServiceStatus tanpa Laravel | 81/81 transisi, 9/9 label lulus |
| Migration sebelumnya | 17/17 identik |
| Artisan route list | exit 255, vendor/autoload.php tidak ada |
| Artisan test --filter=InventoryTest | exit 255, vendor/autoload.php tidak ada |
| npm run build | exit 127, vite not found |
| Feature Test | 70 skenario tertulis, 13 baru; 0 dieksekusi |

Log aktual: `runtime-attempt.txt`. PHP lint tidak mencakup kompilasi Blade. Tes StockMath bukan bukti row locking, transaksi, idempotensi, otorisasi, HTTP, DB constraint atau kompatibilitas runtime engine. Uji seluruh fungsi ini pada Laragon. Tidak ada deployment.

## Skenario baru (ditulis, belum dijalankan)
1. Admin CRUD; stok langsung via payload ditolak.
2. Unik kode (termasuk normalisasi), validasi harga dan minimum.
3. Stok masuk/keluar, referensi replay, audit sebelum/sesudah, konflik payload.
4. Stok kurang tidak meninggalkan mutasi; histori mencegah penghapusan.
5. Staff read-only dan harga beli privat; customer/technician tidak bisa buka master.
6. Pencarian, filter stok minimum, sorting, pagination.
7. Pemakaian snapshot approved, replay hanya mengurangi sekali.
8. Batas estimasi dan stok tersedia.
9. Injeksi harga dan akses teknisi lain/staff/customer ditolak.
10. Revisi mengunci pekerjaan, menjaga pemakaian lama, tolak estimate lama, persetujuan ulang.
11. Return penuh satu kali, histori tetap, kuota pemakaian bersih kembali tersedia.
12. Return/pemakaian setelah completed ditolak; return lintas order ditolak.
13. Pengajuan sebelum persetujuan tidak mengurangi atau mereservasi stok.

## Jalankan di Laragon (database testing terpisah)
Setelah upgrade sesuai README:
```powershell
php artisan config:clear
php artisan route:list --path=inventory
php artisan migrate:status
php tests/static/stock-math.php
php tests/static/service-status.php
php artisan test --filter=InventoryTest
php artisan test
```
Default suite SQLite in-memory; aktifkan pdo_sqlite dan sqlite3. Gunakan database `servicehub_test` untuk uji MySQL dan PostgreSQL, jangan gunakan database kerja atau Supabase production. Pada database test kosong, uji migration baru dan rollback sebelum memasukkan data inventory; jalankan `php artisan migrate:rollback --step=1` lalu `php artisan migrate` hanya bila migration inventory adalah migration terakhir. Rollback setelah pemakaian nyata dapat menghilangkan audit return.

Uji manual: admin buat part, stok awal nol, masukkan stok 10, keluarkan 2, cek saldo 8 dan histori. Coba keluar 9 (ditolak). Staff cek stok tanpa edit; teknisi pada order sendiri ajukan estimasi komponen qty 3, cek stok tetap, minta persetujuan, mulai servis, catat penggunaan 2 dan cek saldo 6. Replay payload yang sama, pastikan tidak turun lagi. Ajukan revisi qty 4; pemakaian harus ditolak sebelum approval ulang. Admin return seluruh usage qty 2 dengan alasan; saldo naik sekali menjadi 8, histori tetap. Uji penolakan return/pemakaian setelah completed. Pada MySQL/PostgreSQL test, kirim dua request paralel dengan reference identik lalu reference berbeda ketika stok hanya cukup untuk satu; verifikasi tidak ada negatif, duplikat atau histori parsial. Pengujian paralel ini belum dijalankan di lingkungan pembuat ZIP.
