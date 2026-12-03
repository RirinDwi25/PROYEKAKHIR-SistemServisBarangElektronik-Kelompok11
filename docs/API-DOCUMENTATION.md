# Dokumentasi REST API ServiceHub v1 — final

Base URL development: `http://127.0.0.1:8000/api/v1`. HTTPS untuk production. Semua endpoint mengembalikan JSON kecuali DELETE 204. Header `Accept: application/json` (juga dipaksa oleh middleware); JSON body dengan Content-Type application/json. Resource perangkat dan servis menggunakan `data`, `links`, `meta` untuk koleksi paginated; kategori dan spare part memakai paginator native `data`, `current_page`, `last_page`, `total`. Detail dibungkus `data`.

## Endpoint dan hak akses

| Method | URI relatif | Hak akses / input | Sukses |
|---|---|---|---|
| POST | /login | Publik; email, password, device_name opsional | 200 token |
| POST | /logout | Bearer valid; cabut token saat ini | 200 |
| GET | /me | Semua akun aktif | 200 |
| PATCH | /me | profile.manage; name, email, phone wajib customer, address opsional | 200 |
| GET | /categories | Admin/staff, customer untuk pemilihan perangkat; q, per_page (1–100), page | 200 |
| GET | /categories/{category} | Sama | 200 |
| GET | /devices | Admin/staff/customer (milik sendiri); q, category_id, customer_id hanya internal, sort=brand/model/created_at, direction, per_page=10/25/50 | 200 |
| POST | /devices | devices.manage; brand, model, category_id, serial_number opsional; customer_id wajib internal, dilarang customer | 201 |
| GET | /devices/{device} | Policy view | 200 |
| PUT | /devices/{device} | Policy update; brand, model, category_id, serial_number opsional; pemilik tidak dapat diganti | 200 |
| PATCH | /devices/{device} | Policy update; field yang dikirim saja, pemilik tidak dapat diganti | 200 |
| DELETE | /devices/{device} | Policy delete dan belum memiliki histori | 204 |
| GET | /service-orders | Semua role, scope kepemilikan/penugasan; q, status, per_page=10/25/50 | 200 |
| POST | /service-orders | Staff/customer; device_id, complaint; identitas pemilik dan status oleh backend | 201 |
| GET | /service-orders/{order} | Policy view | 200 |
| GET | /service-orders/{order}/timeline | Policy view | 200 |
| GET | /service-orders/{order}/status | Policy view | 200 |
| PATCH | /service-orders/{order}/status | action + notes jika perlu; Policy dan service workflow | 200 |
| GET | /service-statuses | orders.view | 200 |
| GET | /spare-parts | Admin/staff; q, availability=low/available/out, per_page 1–50 | 200 |
| GET | /spare-parts/{sparePart} | Admin/staff; harga beli admin saja | 200 |
| GET | /dashboard/stats | Statistik role aktif, data terbatas scope | 200 |

Aksi status: `receive` staff; `begin_diagnosis`, `start`, `progress`, `complete` teknisi yang ditugaskan; `cancel` sesuai Policy. `progress`, `complete`, `cancel` membutuhkan `notes`. Penugasan, rincian diagnosis/estimasi dan persetujuan, pemakaian spare part, pembayaran serta penyerahan tetap melalui halaman web yang sudah diimplementasikan. API tidak menerima status bebas atau melewati pembayaran. Kode tracking baru dikembalikan sekali pada pengajuan sukses, tidak disimpan oleh frontend.

## Autentikasi

Token Sanctum memiliki ability `servicehub:api`, masa berlaku 24 jam, dan disimpan sebagai hash. Role/permission/ownership diperiksa server pada setiap request. Login gagal 5 kali dalam 60 detik memicu 429; limit tambahan IP login 20/menit dan endpoint terautentikasi 120/menit. Logout token tidak mengakhiri session web. Penonaktifan, perubahan role dan password melalui web mencabut token milik akun. Untuk browser internal, Sanctum stateful cookie + CSRF; login dan logout memakai web yang lama. Jangan menyimpan token di localStorage, source code, URL atau git. Hanya origin yang sesuai SANCTUM_STATEFUL_DOMAINS, APP_URL dan cookie config. Endpoint me GET dan PATCH tidak menerima role/password.

Contoh eksternal (PowerShell; jangan simpan token asli di repositori):

```powershell
$base = 'http://127.0.0.1:8000/api/v1'
# Gunakan Postman untuk memasukkan email/password demo lokal dan menyimpan token di environment privat.
curl.exe "$base/me" -H "Accept: application/json" -H "Authorization: Bearer TOKEN_ANDA"
```

## Respons kesalahan

| Kode | Arti | Tindakan klien |
|---|---|---|
| 401 | Token hilang/salah/kedaluwarsa atau login gagal | Login kembali; token lama tidak dipakai |
| 403 | Role/permission/ownership/akun nonaktif tidak sesuai | Tampilkan penolakan |
| 404 | Resource atau endpoint tidak ditemukan | Muat ulang daftar |
| 419 | Session CSRF tidak valid | Muat ulang / login kembali |
| 422 | Validasi atau workflow tidak valid | Tampilkan errors field |
| 429 | Rate limit | Hormati Retry-After; jangan retry otomatis |
| 500 | Kesalahan server | Pesan umum; APP_DEBUG=false production |

## Postman

Import collection dan environment template. Isi email/password demo sesuai role, login untuk mengisi token lokal, pilih folder sesuai role. CRUD demo dijalankan sebagai customer. Untuk servis pakai perangkat baru tanpa servis aktif, lalu ganti token staff untuk penerimaan. Isi foreign_device_id dengan ID milik walk-in untuk uji akses customer. Jangan jalankan seluruh collection sekaligus: role, state dan ID harus disesuaikan. Token logout sengaja dipertahankan sementara untuk pengujian 401 berikutnya lalu dihapus. Collection belum dieksekusi di Postman pada lingkungan ini. Modul 4 menggunakan contoh GET publik dan token localStorage; ServiceHub menjaga data perangkat privat sesuai Master Prompt dan memakai session CSRF untuk browser sebagai alternatif yang lebih aman.


## Tahap 08 — hardening
Untuk write request dengan session Sanctum first-party, kirim header X-CSRF-TOKEN (nilai token sesi dari halaman Blade) dan cookie same-origin. Tidak berlaku pada Bearer Token sah. Session tanpa token yang cocok menghasilkan 419, akun nonaktif/role tidak valid/token tanpa ability menghasilkan 403. Jangan kirim password, token atau kode tracking dalam query string; request tersebut menghasilkan 400. Browser cross-origin tidak didukung. Endpoint tetap sama.

## File Postman final

Import `postman/ServiceHub.postman_collection.json` dan `postman/ServiceHub.postman_environment.json`. Template tanpa token/password; simpan hasil pengisian sebagai environment pribadi (jangan menimpa template yang di-track). Seluruh contoh endpoint merupakan kontrak source, bukan hasil HTTP aktual.
