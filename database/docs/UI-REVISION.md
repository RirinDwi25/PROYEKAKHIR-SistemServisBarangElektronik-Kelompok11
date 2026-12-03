# ServiceHub — Patch penyeragaman antarmuka

Patch ini berbasis ZIP final ServiceHub yang sudah memuat servicehub.sql. Bukan instalasi baru. Tidak mengubah database, nomor tiket/seri, akun, migration, seeder, route, dependency, atau file environment. Tidak menyertakan public.blade.php maupun public-nav.blade.php agar perubahan footer/menu Tentang milik pengguna tidak tertimpa.

## Instalasi pada proyek yang sudah berjalan
1. Hentikan php artisan serve (Ctrl+C). Backup file lokal yang akan ditimpa (daftar di bawah), terutama jika sudah diedit sendiri.
2. Ekstrak ZIP patch di folder sementara. Salin folder app, resources, tests ke root proyek C:\laragon\www\servicehub; izinkan merge dan replace file dengan nama sama. Jangan menghapus folder asal dan jangan menimpa seluruh proyek. File panduan ini opsional.
3. Jalankan di terminal root proyek: `php artisan view:clear`, `php artisan optimize:clear`, `npm.cmd run build`, `php artisan serve`. Jika build gagal, periksa error sebelum menjalankan server. Jika memakai npm run dev, hentikan dan mulai kembali, atau pakai build saja.
4. Refresh browser (Ctrl+F5). Coba Dashboard → Monitoring transaksi → Barang elektronik → Daftar lengkap → Profil → Keluar. Uji juga Staff, Technician, Customer. Menu customer tetap berupa navbar seperti sebelumnya, tetapi seragam di kedua jenis halaman.
5. Opsional: `php artisan test --filter=WorkspaceNavigationTest` memakai konfigurasi testing terisolasi bawaan. Jangan menggunakan database production untuk test.

## Perubahan
- WorkspaceNavigation menyatukan urutan, nama, link dan pemeriksaan hak akses menu Blade dan Vue. Middleware Inertia hanya membagikan data navigasi yang dibutuhkan. Otorisasi route/API tidak berubah.
- Vue memakai sidebar, ikon, posisi profil, topbar, menu aktif, dan pola mobile seperti Blade; link Inertia dipakai khusus halaman Inertia, anchor biasa untuk halaman lain.
- Satu menu Barang elektronik (Barang saya untuk customer) menuju /klien; tombol Daftar lengkap mengarah ke master perangkat yang lama. API CRUD dan route Blade tetap tersedia.
- Istilah API/SPA/Blade/Fetch/JSON pada label utama dihapus; deskripsi monitoring, papan pekerjaan, riwayat dan halaman publik diperbarui. Nama file internal dan istilah teknis di dokumentasi dipertahankan. Data demo tidak diubah.
- Halaman publik Tentang dan Beranda termasuk file yang direvisi; jika sudah menulis konten sendiri, gabungkan perubahan teks secara manual atau lewati dua file tersebut.

## Hasil pemeriksaan aktual
- PHP lint tiga file baru/diubah: PASS.
- Pemeriksaan struktur source: 639/639 PASS.
- Fetch API mock: 16/16 PASS; SPA logic/mock: 42/42 PASS.
- Sintaks script Vue: 10/10 PASS (bukan kompilasi template).
- Build Vite: FAIL (vite: not found). PHPUnit: NOT RUN (vendor/autoload.php tidak tersedia); 3 metode WorkspaceNavigationTest tersedia. Belum diuji pada browser atau database pengguna.

## File patch
- `app/Http/Middleware/HandleInertiaRequests.php`
- `app/Support/WorkspaceNavigation.php`
- `resources/js/Components/ApiState.vue`
- `resources/js/Components/WorkspaceIcon.vue`
- `resources/js/Layouts/Workspace.vue`
- `resources/js/Pages/Kanban.vue`
- `resources/js/Pages/Monitoring.vue`
- `resources/js/Pages/OrderDetail.vue`
- `resources/js/Pages/Tracking.vue`
- `resources/js/device-api.js`
- `resources/js/inertia.js`
- `resources/views/api-client/devices.blade.php`
- `resources/views/layouts/customer.blade.php`
- `resources/views/partials/sidebar.blade.php`
- `resources/views/partials/topbar.blade.php`
- `resources/views/public/about.blade.php`
- `resources/views/public/home.blade.php`
- `resources/views/spa.blade.php`
- `tests/Feature/WorkspaceNavigationTest.php`
