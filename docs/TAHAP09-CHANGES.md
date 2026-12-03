# Tahap 09 — SPA Vue.js dan Inertia.js

## Lingkup dan rancangan
Lanjutan langsung ZIP Tahap 08. Materi Modul VII (SPA, CI/CD, dan Deployment), bagian 1.1–1.5 dan halaman 3–7 tentang MPA, SPA, History API, Link, ref/reactive, Inertia, instalasi manual dan props. CI/CD, hosting, dan deployment tidak dikerjakan pada tahap ini. Master Prompt mempertahankan Blade dan SPA berdampingan; tidak ada penggantian starter kit, migration atau permission baru.

| Halaman | Route | Akses | Fungsi |
|---|---|---|---|
| Monitoring | /spa/monitoring | admin, staff dengan orders.view | daftar transaksi, pencarian tiket/merek/model, status, pagination, refresh |
| Kanban | /spa/kanban | technician dengan orders.view | pekerjaan sendiri, kelompok status, aksi workflow yang diizinkan |
| Tracking | /spa/tracking | customer dengan orders.view | daftar transaksi sendiri, status, filter, pagination |
| OrderDetail | /spa/orders/{order} | Policy view | detail dan timeline aktual, link kembali, detail lengkap Blade |

`SpaController` memakai Inertia::render, Gate, Route Model Binding dan filter yang dinormalisasi. `HandleInertiaRequests` dipasang khusus route /spa supaya route Blade tidak ikut berperilaku sebagai Inertia. `spa.blade.php` menggunakan @inertiaHead/@inertia (masih didukung Inertia 3, sesuai Modul 7) dan entry Vite yang terpisah. Semua halaman memakai `Workspace.vue` sebagai persistent layout; navigasi antara daftar dan detail menggunakan Inertia Link, pencarian menggunakan router.get dan URL query. Link menuju halaman MPA sengaja berupa anchor biasa. Vue state lokal berupa ref/reactive, computed, watch, props, emit. Tidak menggunakan Pinia/Vuex.

## Dependency dan kompatibilitas
- `inertiajs/inertia-laravel:^3.0` (require produksi). Manifest tag v3.0.0 mendukung Laravel ^11|^12|^13, PHP ^8.2, Symfony Console ^7|^8.
- `@inertiajs/vue3:^3.0.0` (major sama dengan adapter Laravel), peer Vue ^3.0.0.
- `vue:^3.5.0`, `@vitejs/plugin-vue:^6.0.0` (dev). Manifest plugin 6.0.0 mendukung Vite ^5|^6|^7, Vue ^3.2.25, Node ^20.19 atau >=22.12. Vite 7 dan laravel-vite-plugin 2 tetap.
- Referensi metadata: https://raw.githubusercontent.com/inertiajs/inertia-laravel/v3.0.0/composer.json ; https://raw.githubusercontent.com/inertiajs/inertia/v3.0.0/packages/vue3/package.json ; https://github.com/vitejs/vite-plugin-vue/blob/plugin-vue%406.0.0/packages/plugin-vue/package.json .
- Manual setup Inertia 3: https://inertiajs.com/docs/v3/installation/client-side-setup ; https://inertiajs.com/docs/v3/installation/server-side-setup . Progress dan error events: https://inertiajs.com/docs/v3/advanced/progress-indicators ; https://inertiajs.com/docs/v3/advanced/events .
- Verifikasi metadata bukan hasil resolusi Composer/npm. Tidak ada lockfile hasil karangan. PHP runtime lokal pembuat masih 8.4.24 di bawah baseline Modul 6. Setelah instalasi aktual, jalankan composer audit dan npm audit.

## Integrasi API dan keamanan
Ketiga daftar mengambil GET /api/v1/service-orders dengan query q/status/page/per_page. Detail GET /api/v1/service-orders/{order} memberikan timeline. `can_work` boolean baru di OrderResource berasal dari Policy `work` untuk menentukan affordance; tidak memberi izin tambahan. Kanban PATCH /api/v1/service-orders/{order}/status dengan action yang diizinkan (begin_diagnosis, start, progress, complete). Progres dan penyelesaian memerlukan catatan. Tidak mengirim status, harga, stok atau customer_id. ServiceOrderService lama memeriksa ulang role, assignment dan transisi dalam transaction. Jika request gagal, kartu tidak dipindah secara optimistis. Jika request berhasil, daftar dimuat ulang. Diagnosis, estimasi, persetujuan, inventory, pembayaran dan penyerahan tetap melalui Blade, tidak ada route mutasi baru.

API session cookie same-origin dengan X-CSRF-TOKEN dari meta tag. `device-api.js` diperbaiki agar Fetch hanya mengirim referrer origin root (referrerPolicy same-origin) untuk deteksi stateful Sanctum, karena header no-referrer dari Tahap 08 berpotensi menghilangkan Referer GET. Header halaman no-referrer dan CSP tidak dilonggarkan. `SANCTUM_STATEFUL_DOMAINS` wajib sesuai origin. Tidak menyimpan token dalam source/frontend storage. Seluruh data dari API dirender dengan interpolasi Vue, tanpa v-html. Kesalahan 401/403/404/419/422/429/network ditampilkan sebagai teks. Loading dan empty state menggunakan reusable ApiState. Inertia navigation errors ditangani dengan event httpException/networkError; progress default dinonaktifkan karena injeksi inline CSS, pengganti indikator Vue. History encryption diaktifkan (secure context diperlukan; loopback atau HTTPS). Data transaksi tidak disimpan sebagai Inertia props; request lama diabaikan memakai sequence guard, BFCache pageshow memicu reload. Tidak mengklaim semua history/browser sudah teruji.

## Desain
Warna Navy #1E293B, Royal #2563EB, Industrial Orange #F59E0B, Canvas #F8FAFC, font Plus Jakarta Sans; menggunakan Tailwind config/CSS yang sama dengan Blade, SVG wrench, card putih, badge dan sidebar responsif. Monitor tabel scroll horizontal; Kanban grid 1/2/5 kolom, Customer card grid 1/2/3 kolom. Kanban 25 transaksi per halaman dan label jumlah per halaman, bukan statistik global. Tidak ada drag-and-drop atau realtime otomatis. Refresh manual. Desain referensi terpisah belum tersedia; mengikuti Master Prompt dan source Tahap 08.

## Pemetaan materi Modul 7 (bagian SPA)
| Materi | File |
|---|---|
| MPA dan SPA | Blade sebelumnya, spa.blade.php, inertia.js |
| Client-side routing | Link di Layouts/Workspace.vue, Pages/*.vue, OrderPagination.vue |
| Inertia router | OrderFilters.vue (router.get), Workspace.vue (events) |
| Instalasi manual | composer.json, package.json, HandleInertiaRequests.php, routes/web.php |
| Vite Vue plugin | vite.config.js |
| Root template + props | spa.blade.php, SpaController.php, defineProps |
| Vue components/layout | Layouts/Workspace.vue, Components/*.vue, Pages/*.vue |
| State sederhana | ref/reactive/watch di useOrders, OrderFilters, Kanban, OrderDetail |
| Computed | groupOrders di Kanban, role/layout, StatusBadge |
| Fetch/async-await | spa/api.js, device-api.js, useOrders.js, Kanban dan OrderDetail |
| Loading, empty, error | ApiState.vue, Workspace.vue, Kanban.vue |
| Production build | npm.cmd run build (percobaan terblokir; bukan klaim berhasil) |
| CI/CD, serverless, deployment | di luar scope Tahap 09 |

## Uji manual setelah instalasi (ekspektasi, bukan hasil aktual)
1. Jalankan server di http://127.0.0.1:8000, pastikan seluruh halaman Blade dan login lama tampil.
2. Login admin/staff; klik Monitoring SPA. Network panel menunjukkan GET /spa/monitoring dan GET /api/v1/service-orders; data sama dengan daftar Blade.
3. Cari tiket atau merek, filter status, klik pagination; URL berubah via Inertia tanpa request Document baru. Klik detail dan kembali; periksa X-Inertia request/response dan Back/Forward.
4. Login technician; hanya order dengan technician_id pengguna itu. Buat dan tugaskan order baru lewat flow staff, pilih Mulai diagnosis. Network menunjukkan PATCH action begin_diagnosis, server menyimpan histori, kartu muncul di Diagnosis setelah fetch ulang. Catat diagnosis/estimasi lewat Blade; setujui sebagai customer; mulai, catat progres dan selesaikan dari Kanban dengan catatan. Pastikan backend menolak complete dari diagnosing dan generate bill sesuai workflow lama.
5. Login customer; Tracking SPA hanya miliknya; coba order lain melalui /spa/orders/{id} dan GET API (403). Timeline sesuai histori database; Blade masih bisa dipakai untuk menyetujui estimasi dan pembayaran.
6. Uji loading dengan network throttling, filter tanpa hasil, offline, session expired, 403, 404, 422, 429, dan CSRF 419 pada app sendiri. Cek tidak ada token di localStorage dan request yang gagal tidak memindahkan kartu.
7. Uji browser desktop, tablet, lebar 375px: menu, tabel scroll, card, Kanban, input catatan, pagination; periksa Console tanpa error. Uji produksi lokal HTTPS dengan APP_DEBUG=false, CSP, session secure, akun non-demo; jangan membuka mode debug di production. Cek build manifest ketiga entry dan tidak ada public/hot setelah build. Test dan audit dependency di environment testing.

## Batasan
Source dibuat, bukan aplikasi yang terbukti runtime. Pengujian mandiri menguji logika grouping/action dan mock Fetch, bukan DOM Vue, client-side navigation, CSS, database, atau browser. Composer dan PDO driver tidak ada; npm registry gagal DNS dan cache Inertia kosong. Artisan dan Vite gagal dijalankan. Breeze masih adaptasi manual tahap sebelumnya. Lihat docs/TESTING.md. Tidak membuat URL hosting, CI/CD, atau fitur tahap berikutnya.
