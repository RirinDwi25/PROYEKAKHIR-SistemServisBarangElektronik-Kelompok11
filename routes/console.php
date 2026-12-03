<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('servicehub:info', function () { $this->info('ServiceHub — PBWL Kelompok 11 / Tahap 12'); })->purpose('Menampilkan identitas proyek');

Artisan::command('servicehub:security-check', function () {
 $db=config('database.default'); $prefix='database.connections.'.$db.'.';
 $issues=\App\Support\SecurityConfiguration::issues([
  'php'=>PHP_VERSION,'env'=>config('app.env'),'debug'=>config('app.debug'),'url'=>config('app.url'),
  'key'=>filled(config('app.key')),'secure'=>config('session.secure'),'http_only'=>config('session.http_only'),'encrypt'=>config('session.encrypt'),
  'session'=>config('session.driver'),'cache'=>config('cache.default'),'db'=>$db,'db_user'=>config($prefix.'username'),
  'db_password'=>filled(config($prefix.'password')),'ssl'=>config($prefix.'sslmode'),
 ]);
 if (!in_array(config('app.env'),['local','testing'],true)) {
  try { if (\App\Models\User::whereIn('email',\App\Models\User::DEMO_EMAILS)->active()->exists()) $issues[]='Nonaktifkan akun demo pada database production.'; }
  catch (\Throwable $e) { $issues[]='Pemeriksaan akun demo gagal; periksa koneksi/migration.'; }
 }
 foreach($issues as $issue) $this->error($issue);
 if ($issues) return 1;
 $this->info('Pemeriksaan konfigurasi dasar lulus; bukan sertifikasi keamanan.'); return 0;
})->purpose('Audit konfigurasi tanpa menampilkan kredensial');

// CLI only, never a public HTTP endpoint. No passwords in args, env or logs.
Artisan::command('servicehub:admin-create', function () {
 if (!app()->environment('production') || config('app.env')!=='production' || config('database.default')!=='pgsql' || config('database.connections.pgsql.search_path')!=='servicehub') { $this->error('Gunakan checkout production terpisah, PostgreSQL schema servicehub.'); return 1; }
 if (!$this->input->isInteractive()) { $this->error('Terminal interaktif diperlukan.'); return 1; }
 if (!$this->confirm('Buat akun admin baru pada database production yang dikonfigurasi?')) return 1;
 try {
  $name=$this->ask('Nama admin'); $email=$this->ask('Email admin (bukan akun demo)');
  $password=$this->secret('Password unik minimal 16 karakter', false); $confirmation=$this->secret('Ulangi password', false);
  if(!is_string($password)||!is_string($confirmation)) { $this->error('Input password tersembunyi gagal.'); return 1; }
  app(\App\Services\ProductionAdminService::class)->create((string)$name,(string)$email,$password,$confirmation);
  $this->info('Admin baru dibuat. Tidak ada password yang dicetak.'); return 0;
 } catch (\Illuminate\Validation\ValidationException $e) { foreach($e->errors() as $messages) foreach($messages as $message) $this->error($message); return 1; }
 catch (\Throwable $e) { $this->error('Pembuatan admin gagal; periksa koneksi, migration dan role seeder.'); return 1; }
})->purpose('Membuat admin production dengan password tersembunyi dan tanpa menimpa akun lama');

Artisan::command('servicehub:production-db-check', function () {
 if (!app()->environment('production') || config('database.default')!=='pgsql') { $this->error('Perlu environment production PostgreSQL.'); return 1; }
 try {
  $db=\Illuminate\Support\Facades\DB::connection();
  $schema=$db->selectOne('select current_schema() as name')->name;
  $ssl=$db->selectOne('select case when ssl then 1 else 0 end as encrypted from pg_stat_ssl where pid=pg_backend_pid()');
  if($schema!=='servicehub'||(int)($ssl->encrypted??0)!==1) { $this->error('Schema atau TLS database tidak sesuai.'); return 1; }
  foreach(['migrations','users','roles','permissions','sessions','cache','cache_locks','payment_proofs','personal_access_tokens'] as $table) {
   if(!\Illuminate\Support\Facades\Schema::hasTable($table)) { $this->error('Tabel aplikasi belum lengkap.'); return 1; }
  }
  $db->selectOne('select cast(? as integer) as n',[1]);
  $this->info('Koneksi PostgreSQL, schema, TLS backend dan tabel dasar lulus. Tidak menguji request Vercel.'); return 0;
 } catch(\Throwable $e) { $this->error('Pemeriksaan database gagal; tidak mencetak detail rahasia.'); return 1; }
})->purpose('Pemeriksaan koneksi production tanpa mengubah data');
