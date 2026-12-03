<?php
use Illuminate\Support\Str;
$production = !in_array(env('APP_ENV','production'), ['local','testing'], true);
return [
 'driver'=>env('SESSION_DRIVER','database'), 'lifetime'=>(int)env('SESSION_LIFETIME',120),
 'expire_on_close'=>false, 'encrypt'=>$production || (bool)env('SESSION_ENCRYPT',true),
 'files'=>storage_path('framework/sessions'), 'connection'=>env('SESSION_CONNECTION'),
 'table'=>env('SESSION_TABLE','sessions'), 'store'=>env('SESSION_STORE'), 'lottery'=>[2,100],
 'cookie'=>env('SESSION_COOKIE',Str::slug(env('APP_NAME','ServiceHub'),'_').'_session'),
 'path'=>'/', 'domain'=>null, 'secure'=>$production || (bool)env('SESSION_SECURE_COOKIE',false),
 'http_only'=>true, 'same_site'=>'lax', 'partitioned'=>false,
];
