<?php
require __DIR__.'/../../app/Support/DeploymentConfiguration.php';
use App\Support\DeploymentConfiguration as D;
// Synthetic configuration only, never a real key or database credential.
$base=['APP_ENV'=>'production','APP_DEBUG'=>'false','APP_KEY'=>'base64:'.base64_encode(str_repeat('x',32)),'APP_URL'=>'https://servicehub.example.test','DB_CONNECTION'=>'pgsql','DB_HOST'=>'test.pooler.supabase.com','DB_PORT'=>'6543','DB_DATABASE'=>'postgres','DB_USERNAME'=>'servicehub_app.example','DB_PASSWORD'=>'synthetic-test-only','DB_SCHEMA'=>'servicehub','DB_SSLMODE'=>'require','DB_URL'=>'','DB_EMULATE_PREPARES'=>'true','SESSION_DRIVER'=>'database','SESSION_ENCRYPT'=>'true','SESSION_HTTP_ONLY'=>'true','SESSION_SECURE_COOKIE'=>'true','SESSION_SAME_SITE'=>'lax','CACHE_STORE'=>'database','QUEUE_CONNECTION'=>'sync','LOG_CHANNEL'=>'stderr','SANCTUM_STATEFUL_DOMAINS'=>'servicehub.example.test','VERCEL'=>'1'];
$cases=[[$base,[]]];
foreach(['APP_ENV'=>'local','APP_DEBUG'=>'true','APP_KEY'=>'','APP_URL'=>'http://servicehub.example.test','DB_CONNECTION'=>'mysql','DB_HOST'=>'localhost','DB_PORT'=>'5432','DB_DATABASE'=>'servicehub','DB_USERNAME'=>'postgres.example','DB_PASSWORD'=>'','DB_SCHEMA'=>'public','DB_SSLMODE'=>'prefer','DB_URL'=>'synthetic','DB_EMULATE_PREPARES'=>'false','SESSION_DRIVER'=>'file','SESSION_ENCRYPT'=>'false','SESSION_HTTP_ONLY'=>'false','SESSION_SECURE_COOKIE'=>'false','SESSION_SAME_SITE'=>'none','CACHE_STORE'=>'array','QUEUE_CONNECTION'=>'database','LOG_CHANNEL'=>'single','SANCTUM_STATEFUL_DOMAINS'=>'other.example.test','VERCEL'=>''] as $k=>$v) $cases[]=[array_replace($base,[$k=>$v]),[$k]];
$cases[]=[array_replace($base,['APP_KEY'=>'base64:'.base64_encode(str_repeat("\0",32))]),['APP_KEY']];
$cases[]=[array_replace($base,['DB_SSLMODE'=>'verify-full']),[]];
$cases[]=[array_replace($base,['APP_URL'=>'https://servicehub.example.test/login']),['APP_URL']];
foreach($cases as $i=>[$env,$expected]) {
 $actual=D::issues($env); sort($actual); sort($expected);
 if($actual!==$expected) throw new RuntimeException('Deployment configuration case '.($i+1).' failed: '.implode(',',$actual));
}
function env($key,$default=null){return $GLOBALS['fakeEnv'][$key]??$default;}
function database_path($name){return '/synthetic/'.$name;}
foreach([false,true] as $emulated) {
 $GLOBALS['fakeEnv']=['DB_EMULATE_PREPARES'=>$emulated,'DB_CONNECTION'=>'pgsql','APP_ENV'=>'production','DB_SCHEMA'=>'servicehub'];
 $cfg=require __DIR__.'/../../config/database.php';
 if($cfg['connections']['pgsql']['options'][PDO::ATTR_EMULATE_PREPARES]!==$emulated||$cfg['connections']['pgsql']['search_path']!=='servicehub'||$cfg['connections']['pgsql']['sslmode']!=='require') throw new RuntimeException('Database config failed.');
 $cases[]=[];
}
$GLOBALS['fakeEnv']=['VERCEL'=>'1','SANCTUM_STATEFUL_DOMAINS'=>'servicehub.example.test','VERCEL_URL'=>'deployment.example.test','VERCEL_PROJECT_PRODUCTION_URL'=>'prod.example.test'];
$cfg=require __DIR__.'/../../config/sanctum.php';
if($cfg['stateful']!==['servicehub.example.test','deployment.example.test','prod.example.test']) throw new RuntimeException('Sanctum deployment hosts failed.');
$cases[]=[];
$GLOBALS['fakeEnv']['VERCEL_URL']='https://malformed.example.test/path';
$cfg=require __DIR__.'/../../config/sanctum.php';
if(in_array($GLOBALS['fakeEnv']['VERCEL_URL'],$cfg['stateful'],true)) throw new RuntimeException('Invalid platform host accepted.');
$cases[]=[];
echo count($cases).'/'.count($cases)." deployment configuration cases passed (pure PHP, not network/database/runtime).\n";
