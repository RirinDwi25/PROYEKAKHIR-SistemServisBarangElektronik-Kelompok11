<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class UserSeeder extends Seeder {
 public function run(): void {
  if (!app()->environment(['local','testing'])) throw new \RuntimeException('Akun demo hanya untuk local/testing.');
  DB::transaction(function () {
   foreach(['admin'=>'Admin Demo','staff'=>'Rina Staff','technician'=>'Dimas Teknisi','customer'=>'Nadia Pelanggan'] as $role=>$name) {
    $user=User::firstOrCreate(['email'=>$role.'@servicehub.test'],['name'=>$name,'password'=>'ServiceHubDemo!2026','is_active'=>true]);
    // Upgrade role-less Stage 01 demo accounts only; preserve subsequent admin changes.
    if (!$user->roles()->exists()) {
     if (!$user->wasRecentlyCreated && !\Illuminate\Support\Facades\Hash::check('ServiceHubDemo!2026',$user->password)) continue;
     $user->assignRole($role);
    }
    if ($role==='customer' && $user->hasRole('customer')) $user->customer()->firstOrCreate([],['name'=>$user->name,'phone'=>'081200000001','address'=>'Surabaya']);
   }
  });
 }
}
