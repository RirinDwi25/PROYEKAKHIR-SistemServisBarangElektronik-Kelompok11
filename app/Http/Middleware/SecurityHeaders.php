<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class SecurityHeaders {
 public function handle(Request $request, Closure $next): Response { return self::apply($next($request),$request); }
 public static function apply(Response $response, Request $request): Response {
  $response->headers->set('X-Content-Type-Options','nosniff');
  $response->headers->set('X-Frame-Options','DENY');
  $response->headers->set('Permissions-Policy','camera=(), microphone=(), geolocation=()');
  if (!$response->headers->has('Referrer-Policy')) $response->headers->set('Referrer-Policy','no-referrer');
  // All Laravel-generated pages and API responses can contain user or session data.
  $response->headers->set('Cache-Control','private, no-store');
  if (!in_array(config('app.env'),['local','testing'],true)) {
   $response->headers->set('Content-Security-Policy',"default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
   if ($request->isSecure()) $response->headers->set('Strict-Transport-Security','max-age=31536000');
  }
  return $response;
 }
}
