<?php
namespace App\Support;
/** Fail-closed entry checks for the Vercel function; no secret values are returned. */
final class DeploymentConfiguration {
 public static function issues(array $env): array {
  $issues=[];
  $get=static fn(string $k): string => (string)($env[$k]??'');
  $eq=['APP_ENV'=>'production','APP_DEBUG'=>'false','DB_CONNECTION'=>'pgsql','DB_PORT'=>'6543','DB_SCHEMA'=>'servicehub','DB_EMULATE_PREPARES'=>'true','SESSION_DRIVER'=>'database','SESSION_ENCRYPT'=>'true','SESSION_HTTP_ONLY'=>'true','SESSION_SECURE_COOKIE'=>'true','SESSION_SAME_SITE'=>'lax','CACHE_STORE'=>'database','QUEUE_CONNECTION'=>'sync','LOG_CHANNEL'=>'stderr','VERCEL'=>'1'];
  foreach($eq as $k=>$v) if(strtolower($get($k))!==$v) $issues[]=$k;
  $key=$get('APP_KEY');
  $bytes=str_starts_with($key,'base64:')?base64_decode(substr($key,7),true):false;
  if(!is_string($bytes)||strlen($bytes)!==32||$bytes===str_repeat("\0",32)) $issues[]='APP_KEY';
  $url=parse_url($get('APP_URL'));
  $host=is_array($url)?($url['host']??''):'';
  if(!is_array($url)||($url['scheme']??'')!=='https'||!preg_match('/^[a-z0-9.-]+\.[a-z0-9-]+$/iD',$host)||isset($url['user'])||isset($url['pass'])||isset($url['query'])||isset($url['fragment'])||!in_array($url['path']??'',['','/'],true)) $issues[]='APP_URL';
  $originHost=$host.(isset($url['port'])?':'.$url['port']:'');
  if(!in_array($originHost,array_map('trim',explode(',',$get('SANCTUM_STATEFUL_DOMAINS'))),true)) $issues[]='SANCTUM_STATEFUL_DOMAINS';
  if(!preg_match('/^[a-z0-9.-]+\.pooler\.supabase\.com$/iD',$get('DB_HOST'))) $issues[]='DB_HOST';
  if($get('DB_DATABASE')!=='postgres') $issues[]='DB_DATABASE';
  if(!preg_match('/^servicehub_app\.[a-z0-9]+$/D',$get('DB_USERNAME'))) $issues[]='DB_USERNAME';
  if($get('DB_PASSWORD')===''||$get('DB_PASSWORD')==='ServiceHubDemo!2026') $issues[]='DB_PASSWORD';
  if($get('DB_URL')!=='') $issues[]='DB_URL';
  if(!in_array($get('DB_SSLMODE'),['require','verify-ca','verify-full'],true)) $issues[]='DB_SSLMODE';
  return array_values(array_unique($issues));
 }
 public static function variables(): array {return ['APP_ENV','APP_DEBUG','APP_KEY','APP_URL','DB_CONNECTION','DB_HOST','DB_PORT','DB_DATABASE','DB_USERNAME','DB_PASSWORD','DB_SCHEMA','DB_SSLMODE','DB_URL','DB_EMULATE_PREPARES','SESSION_DRIVER','SESSION_ENCRYPT','SESSION_HTTP_ONLY','SESSION_SECURE_COOKIE','SESSION_SAME_SITE','CACHE_STORE','QUEUE_CONNECTION','LOG_CHANNEL','SANCTUM_STATEFUL_DOMAINS','VERCEL'];}
}
