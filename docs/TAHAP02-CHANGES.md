# Tahap 02 — perubahan dan pemetaan PBWL

Basis: ZIP ServiceHub-Tahap-01.zip diekstrak langsung; 16 migration Tahap 01 tidak diubah. Seluruh model bisnis, factory, relasi, ERD, dan pengujian fondasi dipertahankan. DemoSeeder disesuaikan agar relasi customer tidak dibuat ganda ketika UserSeeder membuat customer terlebih dahulu. Tidak ada gambar referensi UI asli terpisah di unggahan saat ini; desain mengikuti Master Prompt: Light Mode, Plus Jakarta Sans, navy #1E293B, blue #2563EB, orange #F59E0B, canvas #F8FAFC. Ikon adalah SVG garis sederhana bergaya Lucide, bukan instalasi library Lucide yang telah diverifikasi.

## File penting

| Komponen | File |
|---|---|
| Dependency | composer.json, config/auth.php, config/servicehub.php |
| Session & middleware | bootstrap/app.php, app/Http/Middleware/EnsureAccountIsActive.php |
| Auth | routes/auth.php, app/Http/Requests/Auth/*, app/Http/Controllers/Auth/* |
| Profil | ProfileController.php, ProfileUpdateRequest.php, resources/views/profile/edit.blade.php |
| RBAC | app/Models/User.php, database/migrations/*create_permission_tables.php, PermissionSeeder, RoleSeeder, UserSeeder |
| Gate/policy | AppServiceProvider.php, UserPolicy.php, ServiceOrderPolicy.php |
| Admin | Admin/UserController.php, StoreInternalUserRequest, UpdateUserAccessRequest, UserAccessService |
| Dashboard | DashboardController.php, resources/views/dashboard/index.blade.php |
| UI | layouts/public.blade.php, internal.blade.php, customer.blade.php, partials, components, CSS, JS |
| Tests | AuthenticationTest.php, RbacTest.php, MigrationTest.php |

## Tambahan ERD RBAC

```mermaid
erDiagram
  USERS ||--o{ MODEL_HAS_ROLES : assigned
  ROLES ||--o{ MODEL_HAS_ROLES : role
  ROLES ||--o{ ROLE_HAS_PERMISSIONS : grants
  PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : permission
  USERS ||--o{ MODEL_HAS_PERMISSIONS : assigned
  PERMISSIONS ||--o{ MODEL_HAS_PERMISSIONS : permission
```
Pivot model_has_* adalah relasi polymorphic: `model_id`, `model_type` bukan FK langsung ke users. Konfigurasi default package non-teams. Migration rollback menjatuhkan pivot sebelum tabel induk. Tidak ada perubahan terhadap tabel transaksi.

## Matriks permission aktif pada tahap 02

| Permission | Admin | Staff | Technician | Customer |
|---|---|---|---|---|
| dashboard.admin | Ya | Tidak | Tidak | Tidak |
| dashboard.staff | Tidak | Ya | Tidak | Tidak |
| dashboard.technician | Tidak | Tidak | Ya | Tidak |
| dashboard.customer | Tidak | Tidak | Tidak | Ya |
| users.manage | Ya | Tidak | Tidak | Tidak |
| profile.manage | Ya | Ya | Ya | Ya |

Permission tetap dikelola melalui role, bukan checkbox permission arbitrer. Admin dapat membuat akun internal, mencari, memfilter, mengubah role internal dan mengaktifkan/menonaktifkan akun lain. Tidak boleh mengubah akses sendiri, tidak boleh mempromosikan customer menjadi internal, tidak boleh menghapus pengguna. Role admin tidak memiliki bypass global. Role dan permission baru untuk fitur operasional ditambah pada tahap berikutnya, tidak ada menu placeholder.

## Pemetaan materi

| Modul | Materi | Bukti source / skenario |
|---|---|---|
| 1 | Routing, route group, named routes, controller, MVC | routes/web.php, routes/auth.php, controllers |
| 1 | Blade inheritance, include, component, slot | layouts, partials, components |
| 1 | Vite, CSS, JavaScript | vite.config.js, tailwind.config.js, resources/css/app.css, resources/js/app.js |
| 2 | Migration, rollback, PK/FK/index, relasi, factory, seeder | Tahap 01 tetap; tambahan permission tables dan seeders |
| 2 | Eloquent scopes, eager loading, transaction | DashboardController, UserAccessService, RegisteredUserController |
| 3 (awal) | Validation, query filter, pagination | Form Requests, UserController; CRUD master belum |
| 5 | Session, guard/provider, auth/guest, hashing, remember | config/auth.php, LoginRequest, AuthenticatedSessionController, RegisteredUserController |
| 5 | Breeze Blade | composer.json dev dependency dan scaffolding adaptasi manual; generator belum dieksekusi |
| 5 | Spatie, role, permission, seeder, middleware | HasRoles, seeder, migration, bootstrap/app.php |
| 5 | Proteksi route/menu dan pengujian | routes/web.php, sidebar, AuthenticationTest, RbacTest |
| 6 (awal) | CSRF, XSS, binding, Gate, Policy, ownership, privilege escalation | x-form, Blade escaping, Policies, query scope, UserAccessService |

Modul 5 asli menetapkan Breeze stack Blade, guard web/provider Eloquent, middleware auth/guest, Spatie roles dan permissions, role/permission seeder dan akses berdasarkan role. Nama role disesuaikan dengan Master Prompt. Verifikasi email disebut sebagai materi middleware verified, tetapi tidak diwajibkan pada scope tahap ini dan belum diimplementasikan. Modul 4, 7 dan audit keamanan penuh tidak dimulai.

## Sumber kompatibilitas (metadata, bukan instalasi aktual)

- https://packagist.org/packages/laravel/breeze — v2.4.2 mendukung illuminate 13.
- https://spatie.be/docs/laravel-permission/v8/prerequisites — Laravel 12/13 dan PHP 8.3+.
- https://spatie.be/docs/laravel-permission/v8/installation-laravel — instalasi dan struktur migration.
