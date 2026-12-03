# Pemetaan materi Modul 1–2

Acuan: Modul 1 Pengenalan Laravel, MVC, dan Blade Templating; Modul 2 Database dan Eloquent ORM yang dilampirkan. Pemetaan menunjukkan source yang disediakan, bukan hasil runtime terverifikasi.

| Materi | Implementasi / file | Verifikasi lokal |
|---|---|---|
| M1: Laravel, Composer, Artisan | composer.json, artisan, bootstrap/app.php | composer install, php artisan --version |
| M1: MVC | app/Models/ElectronicCategory.php, app/Http/Controllers/HomeController.php, resources/views/public/home.blade.php | Beranda menampilkan kategori hasil query |
| M1: Routing, named routes, route group | routes/web.php | php artisan route:list; FoundationTest |
| M1: Controller dan passing data | HomeController@index, view('public.home', ...) | FoundationTest |
| M1: Middleware | SecurityHeaders.php, bootstrap/app.php | assertHeader di FoundationTest |
| M1: Blade templating | layouts/public.blade.php, public/home.blade.php, public/about.blade.php | @extends, @section, @yield |
| M1: Include | partials/public-nav.blade.php | @include |
| M1: Component dan slot | components/card.blade.php | x-card, title prop, $slot |
| M1: CSS/JS via Vite | vite.config.js, package.json, resources/css/app.css, resources/js/app.js | npm.cmd run build |
| M2: Konfigurasi database | .env.example, config/database.php | php artisan migrate:status |
| M2: Migration dan rollback | database/migrations/ (16 file) | MigrationTest |
| M2: PK, FK, unique, index | migrations | FoundationTest; MigrationTest |
| M2: Model, fillable, casts | 15 model di app/Models/ | FoundationTest |
| M2: Factory | 7 factory di database/factories/ | test_factory_keeps_device_owner_consistent |
| M2: Seeder | DatabaseSeeder.php, DemoSeeder.php | test_demo_relations_and_scopes |
| M2: Local query scope | ServiceOrder::active/withDetails/forTechnician; SparePart::lowStock; User/ServiceType::active; Payment::paid | FoundationTest, Tinker |
| M2: One-to-one | User/customer dan ServiceOrder/payment | FoundationTest |
| M2: One-to-many | Customer/devices, order/diagnostics, order/estimates | FoundationTest |
| M2: Many-to-many | ServiceOrder/spareParts, service_spare_parts | FoundationTest |
| M2: Eager loading | ServiceOrder::withDetails() | FoundationTest relationLoaded, Tinker |

Modul 3–7 dipertahankan dalam rancangan master, belum diimplementasikan pada tahap 01.
