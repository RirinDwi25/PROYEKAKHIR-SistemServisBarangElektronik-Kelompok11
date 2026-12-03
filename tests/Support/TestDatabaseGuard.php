<?php
namespace Tests\Support;
final class TestDatabaseGuard {
 public static function assertSafe(string $environment, string $driver, array $connection, bool $cached=false): void {
  if ($cached || $environment !== 'testing' || !empty($connection['url'])) throw new \RuntimeException('Test diblokir: environment testing tanpa config cache/DB_URL diperlukan.');
  if (($connection['driver']??null)!==$driver) throw new \RuntimeException('Driver testing tidak cocok.');
  if ($driver==='sqlite' && ($connection['database']??null)===':memory:' && ($connection['foreign_key_constraints']??false)===true) return;
  if (in_array($driver,['mysql','pgsql'],true) && ($connection['host']??null)==='127.0.0.1' && ($connection['database']??null)==='servicehub_test' && ($connection['username']??null)==='servicehub_test' && empty($connection['unix_socket']) && ($driver!=='pgsql' || ($connection['search_path']??null)==='public')) return;
  throw new \RuntimeException('Test diblokir: gunakan SQLite :memory: atau database lokal khusus servicehub_test dengan user khusus servicehub_test.');
 }
}
