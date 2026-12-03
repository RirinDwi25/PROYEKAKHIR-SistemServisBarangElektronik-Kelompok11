<?php
$domains = explode(',',env('SANCTUM_STATEFUL_DOMAINS','localhost,localhost:8000,127.0.0.1,127.0.0.1:8000,servicehub.test'));
// Only platform-supplied hostnames, not the incoming Host header.
if ((string)env('VERCEL') === '1') {
 foreach (['VERCEL_URL','VERCEL_PROJECT_PRODUCTION_URL'] as $key) {
  $host=env($key); if (is_string($host) && preg_match('/^[a-z0-9.-]+$/iD',$host)) $domains[]=$host;
 }
}
return [
 'stateful'=>array_values(array_unique(array_filter(array_map('trim',$domains)))),
 'guard'=>['web'],
 'expiration'=>1440,
 'token_prefix'=>env('SANCTUM_TOKEN_PREFIX',''),
 'middleware'=>[
  'authenticate_session'=>Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
  'encrypt_cookies'=>Illuminate\Cookie\Middleware\EncryptCookies::class,
  'validate_csrf_token'=>Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
 ],
];
