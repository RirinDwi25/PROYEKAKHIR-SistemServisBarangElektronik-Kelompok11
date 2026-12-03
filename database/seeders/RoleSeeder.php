<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
class RoleSeeder extends Seeder {
 public function run(): void {
  foreach(config('servicehub.roles') as $name=>$permissions) Role::findOrCreate($name,'web')->syncPermissions($permissions);
  app(PermissionRegistrar::class)->forgetCachedPermissions();
 }
}
