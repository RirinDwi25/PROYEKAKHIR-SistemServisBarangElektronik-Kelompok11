<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\TransientToken;
class EnsureApiAccountIsActive {
 public function handle(Request $request,Closure $next) {
  $user=$request->user();
  abort_unless($user?->mayUseServiceHub(),403,'Akun atau role tidak diizinkan.');
  $token=$user->currentAccessToken();
  if ($token instanceof PersonalAccessToken) {
   abort_unless($user->tokenCan('servicehub:api'),403,'Token tidak memiliki izin API.');
  } elseif ($token instanceof TransientToken) {
   // First-party Fetch uses an explicit session token even if Laravel accepts same-origin metadata.
   // Bearer clients do not need CSRF. Never allow a session request to opt out by adding a bearer header.
   if (!in_array($request->method(),['GET','HEAD','OPTIONS'],true)) {
    $expected=$request->hasSession()?$request->session()->token():null;
    $provided=$request->header('X-CSRF-TOKEN');
    abort_unless(is_string($expected)&&$expected!==''&&is_string($provided)&&hash_equals($expected,$provided),419,'Sesi atau token CSRF tidak valid.');
   }
  } else { abort(401,'Autentikasi tidak valid.'); }
  return $next($request);
 }
}
