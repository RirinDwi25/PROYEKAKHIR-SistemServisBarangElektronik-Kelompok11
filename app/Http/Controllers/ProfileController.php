<?php
namespace App\Http\Controllers;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
class ProfileController extends Controller {
 public function edit(Request $request) { return view('profile.edit',['account'=>$request->user()->load('customer')]); }
 public function update(ProfileUpdateRequest $request) {
  app(\App\Services\ProfileService::class)->update($request->user(),$request->validated());
  return back()->with('status','Profil berhasil diperbarui.');
 }
 public function password(Request $request) {
  $data=$request->validate(['current_password'=>['bail','required','string','max:72',new \App\Rules\BcryptPasswordLength,'current_password'],'password'=>['required','confirmed','max:72',Password::min(8),new \App\Rules\BcryptPasswordLength]]);
  $user=$request->user();
  DB::transaction(function() use($user,$data,$request) {
   $user=\App\Models\User::query()->lockForUpdate()->findOrFail($user->id);
   abort_unless($user->mayUseServiceHub() && $user->can('profile.manage'),403);
   if (!\Illuminate\Support\Facades\Hash::check($data['current_password'],$user->password)) throw \Illuminate\Validation\ValidationException::withMessages(['current_password'=>'Password saat ini tidak sesuai.']);
   $user->forceFill(['password'=>$data['password'],'remember_token'=>Str::random(60)])->save();
   $user->tokens()->delete();
   if(config('session.driver')==='database') DB::connection(config('session.connection'))->table(config('session.table','sessions'))->where('user_id',$user->id)->where('id','!=',$request->session()->getId())->delete();
  });
  \Illuminate\Support\Facades\Auth::guard('web')->setUser($user->fresh());
  $request->session()->regenerate();
  return back()->with('status','Password berhasil diperbarui.');
 }
}
