<?php
// Pure PHP checks: no Laravel boot or database. Exercise policy helper and actual config/app.php.
require __DIR__.'/../../app/Support/SecurityConfiguration.php';
use App\Support\SecurityConfiguration as S;
$env=[];
function env($key,$default=null){return $GLOBALS['env'][$key]??$default;}
$base=['php'=>'8.4.27','env'=>'production','debug'=>false,'url'=>'https://example.test','key'=>true,'secure'=>true,'http_only'=>true,'encrypt'=>true,'session'=>'database','cache'=>'database','db'=>'pgsql','db_user'=>'app','db_password'=>true,'ssl'=>'require'];
$cases=[
 [[],0],[['php'=>'8.4.24'],1],[['php'=>'8.5.1'],1],[['php'=>'8.5.12'],0],
 [['debug'=>true],1],[['url'=>'http://example.test'],1],[['key'=>false],1],[['secure'=>false],1],
 [['http_only'=>false],1],[['encrypt'=>false],1],[['session'=>'file'],1],[['cache'=>'file'],1],
 [['db'=>'mysql','db_user'=>'root'],1],[['db'=>'mysql','db_password'=>false],1],[['db'=>'mysql'],0],
 [['ssl'=>'prefer'],1],[['ssl'=>'verify-full'],0],[['env'=>'local','debug'=>true,'url'=>'http://localhost'],0],
 [['debug'=>true,'secure'=>false,'ssl'=>'prefer'],3],[['env'=>'staging','debug'=>true,'url'=>'http://example.test'],2]
];$n=0;
foreach($cases as [$override,$expected]) {if(count(S::issues(array_replace($base,$override)))!==$expected)throw new RuntimeException('Configuration case '.($n+1).' failed.');$n++;}
foreach([['production',true,false],['staging',true,false],['local',true,true],['testing',false,false],['local',false,false]] as [$environment,$debug,$expected]) {
 $env=['APP_ENV'=>$environment,'APP_DEBUG'=>$debug];$config=require __DIR__.'/../../config/app.php';
 if($config['debug']!==$expected)throw new RuntimeException('Debug config failed.');$n++;
}
echo "$n/$n security configuration cases passed (pure PHP; not Laravel runtime).\n";
