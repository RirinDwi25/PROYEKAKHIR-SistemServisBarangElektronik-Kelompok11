<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RejectSensitiveQuery {
 public const FIELDS=['password','current_password','password_confirmation','token','access_token','tracking_code','_token','authorization','proof','content_base64'];
 public function handle(Request $request,Closure $next) {
  foreach(array_keys($request->query()) as $key) if(in_array(strtolower((string)$key),self::FIELDS,true)) {
   // Never echo the secret. Proxy access logs still need independent redaction.
   return $request->is('api/*')||$request->expectsJson()?response()->json(['message'=>'Data rahasia tidak boleh dikirim melalui URL.'],400):response('Data rahasia tidak boleh dikirim melalui URL.',400);
  }
  return $next($request);
 }
}
