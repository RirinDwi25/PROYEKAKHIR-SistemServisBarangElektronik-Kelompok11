# Pemeriksaan kompatibilitas MySQL dan PostgreSQL

Status runtime: **NOT RUN** untuk kedua DB. Tidak ada koneksi ke server eksternal/Supabase dan tidak ada migration terhadap database kerja. PDO::getAvailableDrivers() mengembalikan `[]`. Pemeriksaan berikut adalah hasil review source, bukan uji query engine.

| Area | Pemeriksaan source | Risiko/verifikasi lanjutan |
|---|---|---|
| Connection | config/database.php menyediakan mysql, pgsql, sqlite; url/host/port/user/password melalui env; PostgreSQL search_path dan sslmode | Uji koneksi lokal dengan pdo_mysql/pdo_pgsql; cek timezone, TLS dan credential terpisah |
| Migration | 20 migration memakai Schema Builder; FK, unique, index, JSON, uuid, timestamps, decimal, text/longText | Jalankan migrate dan rollback di database disposable; periksa tipe aktual dan panjang index pada versi DB masing-masing |
| Ownership | FK komposit (device_id, customer_id) mereferensikan unique (id, customer_id) | Uji insert pasangan salah dan delete data berhistori pada kedua engine |
| RBAC | Pivot polymorphic dan FK role/permission, cache di-reset | Uji migration, seeding dan semua permission |
| Nominal | decimal(14,2), BillMath integer hundredths; kolom uang cast decimal:2 | Uji data pecahan, batas nominal, subtotal, rounding invoice dan agregasi SQL |
| Stok | StockMath membatasi 0..2147483647 karena PostgreSQL signed integer; unsigned pada MySQL berbeda | Uji batas, FK, replay UUID, dan transaction rollback. PostgreSQL tidak otomatis menegakkan unsigned; aplikasi harus menjaga validasi. DB CHECK constraint tambahan belum diperkenalkan |
| Row locking | DB::transaction / lockForUpdate pada order, actor, spare part, payment; unique constraint idempotensi | Uji concurrent request nyata di MySQL InnoDB dan PostgreSQL. SQLite tidak mendemonstrasikan row locking |
| Filter dan query | Eloquent whereLike, bound parameter, orderBy allowlist, agregasi COUNT/SUM/CASE/COALESCE dan groupBy | Uji case sensitivity, Unicode, collation dan date filter; nama kategori/layanan mungkin berbeda sensitivitas huruf. Tidak ada SQL proprietary baru |
| Report | Kolom GROUP BY memuat id/name yang dipilih; date range memakai batas akhir eksklusif | Uji laporan 5 jenis, data kosong, periode, status, CSV dan performa index |
| Bukti privat | uuid, longText base64, SHA-256, ukuran maksimum 2 MB | Uji upload/download, ukuran request/DB packet dan memory limit. PostgreSQL TEXT dan MySQL LONGTEXT perlu verifikasi aktual |
| Session/cache/token | Tabel framework, personal_access_tokens; cache/session DB pada runtime normal | Uji session, CSRF, Sanctum token, revoke dan multi-request |
| Rollback | Migration inventory audit melepaskan FK return_movement_id sebelum tabel awal dibatalkan | Uji urutan rollback hanya di test DB; jangan jalankan migrate:fresh pada database kerja/production |

Perintah test terpisah: `php vendor/bin/phpunit --configuration=phpunit.mysql.xml` dan `php vendor/bin/phpunit --configuration=phpunit.pgsql.xml`. Guard menolak host selain 127.0.0.1, DB selain servicehub_test, user selain servicehub_test, socket, DB_URL, cache dan schema PG selain public. Gunakan server DB lokal sungguhan, bukan tunnel/proxy ke production. Akun DB hanya boleh diberi hak terhadap database test. Panduan lengkap di LARAGON-TESTING.md.
