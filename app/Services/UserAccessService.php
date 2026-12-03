<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
class UserAccessService {
 public function create(User $actor,array $data): User {
  return DB::transaction(function() use($actor,$data) {
   $this->lockAdminRole(); Gate::forUser($actor->fresh())->authorize('create',User::class);
   if (!in_array($data['role'],['admin','staff','technician'],true)) throw ValidationException::withMessages(['role'=>'Role internal tidak valid.']);
   $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>$data['password'],'is_active'=>true]);
   $user->assignRole($data['role']); return $user;
  });
 }
 public function update(User $actor,User $target,array $data): void {
  DB::transaction(function() use($actor,$target,$data) {
   // Serialize all access changes, including promotion/demotion, on a stable role row.
   $this->lockAdminRole();
   $target=User::query()->lockForUpdate()->findOrFail($target->id);
   Gate::forUser($actor->fresh())->authorize('update',$target);
   $role=$data['role']??null; $active=(bool)$data['is_active'];
   if ($role && !in_array($role,['admin','staff','technician'],true)) throw ValidationException::withMessages(['role'=>'Role internal tidak valid.']);
   if ($role && ($target->hasRole('customer') || $target->customer()->exists())) throw ValidationException::withMessages(['role'=>'Role pelanggan tidak dapat diubah menjadi role internal.']);
   if ($target->is_active && $target->hasRole('admin') && (!$active || ($role && $role!=='admin')) && !User::role('admin')->active()->has('roles','=',1)->where('id','!=',$target->id)->when(!in_array(config('app.env'),['local','testing'],true),fn($q)=>$q->whereNotIn('email',User::DEMO_EMAILS))->exists()) throw ValidationException::withMessages(['is_active'=>'Administrator aktif terakhir tidak boleh dinonaktifkan atau diturunkan rolenya.']);
   $changed=$role && !$target->hasExactRoles([$role]);
   if ($role) { $target->syncRoles([$role]); $target->syncPermissions([]); }
   $target->is_active=$active;
   if (!$active || $changed) $target->remember_token=Str::random(60);
   $target->save();
   if (!$active || $changed) $target->tokens()->delete();
   if ((!$active || $changed) && config('session.driver')==='database') DB::connection(config('session.connection'))->table(config('session.table','sessions'))->where('user_id',$target->id)->delete();
  });
 }
 private function lockAdminRole(): void { Role::query()->where('name','admin')->where('guard_name','web')->lockForUpdate()->firstOrFail(); }
}
