<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
class PermissionSeeder extends Seeder {
 public function run(): void {
  app(PermissionRegistrar::class)->forgetCachedPermissions();
  foreach(array_unique(array_merge(...array_values(config('servicehub.roles')))) as $name) Permission::findOrCreate($name,'web');
  app(PermissionRegistrar::class)->forgetCachedPermissions();
 }
}
