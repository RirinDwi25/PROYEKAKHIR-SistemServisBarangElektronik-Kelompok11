# Tahap 07 — RESTful API dan Konsumsi API

Basis: ZIP Tahap 06, bukan proyek baru. Semua migration lama dipertahankan. Tambahan migration personal_access_tokens dan konfigurasi Sanctum ^4.5, metadata Packagist v4.5.0 mendukung illuminate ^12|^13 (https://packagist.org/packages/laravel/sanctum). Rujukan: https://laravel.com/docs/13.x/sanctum. Pemasangan generator install:api tidak dijalankan karena dependency belum tersedia; file disiapkan manual. Tidak ada dependency npm tambahan. Halaman Blade sebelumnya dipertahankan; `/klien` tambahan, bukan Vue/SPA Tahap 08.

## Pemetaan Modul 4 (PDF Modul IV, bagian 1–4)

| Materi | Bukti source |
|---|---|
| Client/server, REST, URI versioning | routes/api.php, docs/API-V1.md |
| HTTP GET POST PUT PATCH DELETE, JSON, status | DeviceController, OrderController, AuthController, ForceJsonResponse |
| API Resource Controller dan API Resource | Route::apiResource, DeviceResource, OrderResource, ProfileResource |
| Route Model Binding dan Form Request | DeviceRequest (API mewarisi master), TokenLoginRequest, OrderStatusRequest, ServiceOrderRequest |
| Pagination, relasi, filter | DeviceController, CatalogController, OrderController |
| Middleware dan autentikasi | bootstrap/app.php, EnsureApiAccountIsActive, config/sanctum.php, User HasApiTokens, migration token |
| Token issuance, Bearer, logout dan revocation | AuthController, UserAccessService, ProfileController |
| Fetch API, Promise, async/await | resources/js/device-api.js, api-client/devices.blade.php |
| Loading, empty, error | Halaman /klien dan errorMessage |
| Postman | Collection dan environment template |
| Uji API | RestApiTest, tests/static/api-client.mjs |

Keputusan: semua data transaksi/perangkat terlindungi, bukan GET publik seperti contoh praktikum mata kuliah; kategori read-only bagi customer sebagai lookup perangkat. Token 24 jam dan ability diperiksa. Web session Sanctum menggunakan CSRF dan tidak menyimpan token browser. API workflow memanggil service class lama dan tidak membuka endpoint serah terima bebas. ProfileService dipakai oleh controller web dan API, agar aturan sinkron. Pengujian JS mandiri memakai mock HTTP; bukan bukti backend berjalan. Perintah install:api tidak perlu diulang. Gambar asli belum tersedia, layout mengikuti desain sebelumnya.
