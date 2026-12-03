<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class ProfileService {
 public function update(User $user,array $data): User {
  return DB::transaction(function() use($user,$data) {
   $locked=User::query()->lockForUpdate()->findOrFail($user->id);
   abort_unless($locked->mayUseServiceHub() && $locked->can('profile.manage'),403);
   $locked->fill(['name'=>$data['name'],'email'=>$data['email']]);
   if($locked->isDirty('email')) $locked->email_verified_at=null;
   $locked->save();
   if($locked->hasRole('customer')) $locked->customer()->updateOrCreate([],['name'=>$data['name'],'phone'=>$data['phone'],'address'=>$data['address']??null]);
   return $locked;
  });
 }
}
