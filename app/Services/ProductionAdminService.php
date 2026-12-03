<?php
namespace App\Services;
use App\Models\User;
use App\Rules\BcryptPasswordLength;
use Illuminate\Support\Facades\{DB,Validator};
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
final class ProductionAdminService {
 public function create(string $name,string $email,string $password,string $confirmation): User {
  $email=strtolower(trim($email));
  $data=Validator::make(['name'=>trim($name),'email'=>$email,'password'=>$password,'password_confirmation'=>$confirmation],[
   'name'=>'required|string|max:255','email'=>'required|email|max:255','password'=>['required','string','min:16','confirmed',new BcryptPasswordLength],
  ])->validate();
  if(in_array($email,User::DEMO_EMAILS,true)||$password==='ServiceHubDemo!2026') throw ValidationException::withMessages(['email'=>'Kredensial demo dilarang.']);
  return DB::transaction(function() use($data,$email) {
   $role=Role::query()->where('name','admin')->where('guard_name','web')->lockForUpdate()->firstOrFail();
   if(User::query()->whereRaw('LOWER(email) = ?',[$email])->exists()) throw ValidationException::withMessages(['email'=>'Email sudah dipakai; akun lama tidak akan dipromosikan.']);
   $user=User::create(['name'=>$data['name'],'email'=>$email,'password'=>$data['password'],'is_active'=>true]);
   $user->assignRole($role);
   return $user;
  });
 }
}
