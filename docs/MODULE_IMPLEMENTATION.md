# Module implementation — Stage 1
| Modul | Submateri | Implementasi | File | Cara pengujian | Status |
|---|---|---|---|---|---|
| 1 | MVC, Blade, named route, Vite | Halaman foundation | routes/web.php, resources/views/foundation.blade.php | php artisan serve; npm run build | File tersedia; runtime belum diuji |
| 2 | Migration, relasi, factory, seeder, scope | 15 tabel bisnis | database/, app/Models/ | migrate, db:seed, FoundationTest | File tersedia; runtime belum diuji |
| 3 | Fillable | Model | app/Models/ | review, test | Parsial; CRUD tahap 3 |
| 4 | Sanctum | User HasApiTokens | app/Models/User.php | composer require, publish | Menunggu instalasi |
| 5 | Spatie | User HasRoles | app/Models/User.php | composer require, publish | Menunggu instalasi; RBAC tahap 2 |
| 6 | FK, unique, check, hashing | Migration/model/factory | database/, app/Models/ | database tests | Parsial; Policy belum |
| 7 | Vercel, Vite | Konfigurasi awal | vercel.json, api/index.php | build, deploy smoke | Belum diuji |
