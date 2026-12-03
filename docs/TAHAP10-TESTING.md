# Laporan pengujian aktual — Tahap 10

Basis ServiceHub-Tahap-09.zip; pengujian dilakukan pada salinan bersih tanpa .env, vendor, node_modules atau database production. Tidak ada request terhadap aplikasi eksternal. Tes statis/mandiri berhasil; Laravel belum bisa boot.

**PASS**: pemeriksaan tersebut benar-benar dijalankan dan lulus. **FAIL**: command/pemeriksaan dijalankan tetapi gagal. **NOT RUN**: pengujian tidak dapat dimulai, belum dilakukan, atau di luar cakupan tahap. Status command yang gagal dibedakan dari test case yang belum sempat dieksekusi.

## Hasil yang benar-benar diperoleh

| Pemeriksaan | Hasil | Status |
|---|---|---|
| PHP syntax non-Blade termasuk artisan | 153/153 | PASS |
| JS/MJS syntax | 11/11 | PASS |
| Vue script extraction + node --check | 9/9 (bukan kompilasi SFC) | PASS |
| Workflow ServiceStatus | 81/81 pasangan; 9 label tersedia | PASS |
| StockMath | 140/140 | PASS |
| BillMath | 43/43 | PASS |
| CSV guard | 15/15 | PASS |
| SecurityConfiguration | 25/25 | PASS |
| TestDatabaseGuard | 15/15 | PASS |
| API transport mock + target URL validation | 16/16 | PASS |
| SPA pure logic/mock API | 42/42 | PASS |
| Jumlah kasus logika mandiri | 377/377, tidak termasuk 9 label | PASS |
| Source audit (literal refs, components, PSR-4, JSON/XML, packaging, pola XSS) | 645/645 (bukan bukti keamanan runtime) | PASS |
| Migration lama | 20/20 identik byte demi byte | PASS |
| Baseline PHP Modul 6 | PHP 8.4.24 < 8.4.27 | FAIL |
| Ketersediaan PDO driver | `[]`; pdo_mysql, pdo_pgsql, pdo_sqlite tidak tersedia | FAIL |
| Extension framework | mbstring/dom/xml/xmlwriter/curl tidak tersedia | FAIL |
| Composer validate / install / audit | executable tidak ditemukan | NOT RUN |
| `php artisan route:list` | exit 255, vendor/autoload.php missing | FAIL |
| `php artisan test` | exit 255 sebelum framework boot | FAIL |
| `php vendor/bin/phpunit --testsuite=Unit` | exit 1, file vendor/bin/phpunit missing | FAIL |
| PHPUnit MySQL / PostgreSQL commands | exit 1, file vendor/bin/phpunit missing | FAIL |
| `npm ci --offline --no-audit --no-fund` | exit 1 EUSAGE, lockfile tidak ada | FAIL |
| `npm install --offline --ignore-scripts --no-audit --no-fund` | ENOTCACHED @inertiajs/vue3 | FAIL |
| `npm run build` | exit 127, vite not found | FAIL |
| `npm audit --offline` | ENOLOCK | FAIL |
| Packagist connectivity / npm ping | DNS gagal | FAIL |
| PHPUnit Feature (126 metode, 7 baru) | 0/126 dieksekusi | NOT RUN |
| PHPUnit Unit (10 metode baru) | 0/10 dieksekusi | NOT RUN |
| Koneksi DB / migration / rollback / seed / DB locking | Tidak ada driver/dependency | NOT RUN |
| HTTP, Blade/Vue compilation, browser CSS/JS, navigation/responsiveness | Tidak ada runtime/build | NOT RUN |
| Postman aktual / dependency advisory / production deployment | Belum dapat diuji | NOT RUN |

Tidak ada hasil PHPUnit yang dikarang. Pure PHP/Node tests menguji aturan fungsi independen; mock Fetch menguji transport, bukan endpoint nyata. Audit pola source tidak membuktikan bebas vulnerability. Jumlah 136 metode PHPUnit = 126 Feature + 10 Unit, bukan jumlah test yang lulus. Lihat matriks Modul 1–7 (`AUDIT-MODUL-1-7.md`) untuk pemetaan seluruh materi dan skenario.

## Log aktual
- `TAHAP10-runtime-attempt.txt`: output dan exit code command percobaan.
- `TAHAP10-php-lint.txt`, `TAHAP10-js-lint.txt`, `TAHAP10-vue-script-lint.txt`.
- `TAHAP10-static-tests.txt`: output delapan skrip pure PHP/Node + scanner Python.
- `TAHAP10-source-diff.txt`: daftar file berubah/baru dan migration unchanged.

Kendala: Composer tidak tersedia, registry DNS gagal, package-lock/composer.lock tidak tersedia, PHP extension/PDO kurang. Tidak membuat lockfile palsu atau mengabaikan platform requirements. Pengujian aktual berikutnya dilakukan di Laragon sesuai `LARAGON-TESTING.md` dan hanya pada database test.
