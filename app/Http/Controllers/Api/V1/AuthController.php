<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TokenLoginRequest;
use App\Http\Resources\ProfileResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,RateLimiter};
use Laravel\Sanctum\PersonalAccessToken;
class AuthController extends Controller {
 public function login(TokenLoginRequest $request) {
  $data=$request->validated(); $key='api-login:'.hash('sha256',$data['email'].'|'.$request->ip());
  if(RateLimiter::tooManyAttempts($key,5)) return response()->json(['message'=>'Terlalu banyak percobaan login.'],429,['Retry-After'=>RateLimiter::availableIn($key)]);
  $result=DB::transaction(function() use($data){
   $user=User::where('email',$data['email'])->lockForUpdate()->first();
   if(!$user || strlen($data['password'])>72 || str_contains($data['password'],"\0") || !Hash::check($data['password'],$user->password) || !$user->is_active) return null;
   if(!$user->mayUseServiceHub()) return null;
   $expires=now()->addDay();
   $token=$user->createToken($data['device_name']??'external-client',['servicehub:api'],$expires);
   return ['token'=>$token->plainTextToken,'token_type'=>'Bearer','expires_at'=>$expires->toIso8601String(),'user'=>new ProfileResource($user)];
  },3);
  if(!$result){ RateLimiter::hit($key,60); return response()->json(['message'=>'Email atau password tidak sesuai, atau akun tidak aktif.'],401); }
  RateLimiter::clear($key); return response()->json($result);
 }
 public function logout(Request $request) {
  $token=$request->user()->currentAccessToken();
  abort_unless($token instanceof PersonalAccessToken,422,'Gunakan logout website untuk sesi browser.');
  $token->delete(); return response()->json(['message'=>'Token aktif dicabut.']);
 }
 public function updateProfile(\App\Http\Requests\ProfileUpdateRequest $request) { $user=app(\App\Services\ProfileService::class)->update($request->user(),$request->validated()); return new ProfileResource($user); }
 public function me(Request $request) { return new ProfileResource($request->user()); }
}
