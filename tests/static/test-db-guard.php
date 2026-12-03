<?php
require __DIR__.'/../Support/TestDatabaseGuard.php';
use Tests\Support\TestDatabaseGuard as G;
$sqlite=['driver'=>'sqlite','database'=>':memory:','foreign_key_constraints'=>true,'url'=>''];
$mysql=['driver'=>'mysql','database'=>'servicehub_test','host'=>'127.0.0.1','username'=>'servicehub_test','unix_socket'=>'','url'=>''];
$pg=array_replace($mysql,['driver'=>'pgsql','search_path'=>'public']);
$cases=[['testing','sqlite',$sqlite,false,true],['testing','mysql',$mysql,false,true],['testing','pgsql',$pg,false,true],['production','sqlite',$sqlite,false,false],['testing','sqlite',$sqlite,true,false],['testing','sqlite',array_replace($sqlite,['database'=>'servicehub.sqlite']),false,false],['testing','sqlite',array_replace($sqlite,['foreign_key_constraints'=>false]),false,false],['testing','mysql',array_replace($mysql,['database'=>'servicehub']),false,false],['testing','mysql',array_replace($mysql,['database'=>'other_test']),false,false],['testing','mysql',array_replace($mysql,['host'=>'db.example.test']),false,false],['testing','mysql',array_replace($mysql,['username'=>'root']),false,false],['testing','mysql',array_replace($mysql,['unix_socket'=>'/tmp/mysql.sock']),false,false],['testing','mysql',array_replace($mysql,['url'=>'mysql://example.test']),false,false],['testing','pgsql',array_replace($pg,['search_path'=>'production']),false,false],['testing','pgsql',array_replace($pg,['driver'=>'mysql']),false,false]];
foreach($cases as $i=>[$env,$driver,$config,$cache,$expected]) {
 try {G::assertSafe($env,$driver,$config,$cache);$actual=true;}catch(RuntimeException $e){$actual=false;}
 if($actual!==$expected) throw new RuntimeException('Guard case '.($i+1).' failed.');
}
echo count($cases).'/'.count($cases)." isolated test database guard cases passed (pure PHP).\n";
