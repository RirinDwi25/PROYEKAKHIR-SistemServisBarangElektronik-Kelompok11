<?php
namespace App\Support;
final class SecurityConfiguration {
 public static function issues(array $c): array {
  $issues=[];
  if (version_compare($c['php'],'8.4.27','<') || (version_compare($c['php'],'8.5.0','>=') && version_compare($c['php'],'8.5.12','<'))) $issues[]='PHP lebih lama dari baseline 8.4.27 / 8.5.12 Modul 6.';
  if (!in_array($c['env'],['local','testing'],true)) {
   if ($c['debug']) $issues[]='Debug aktif.';
   if (!str_starts_with($c['url'],'https://')) $issues[]='APP_URL harus HTTPS.';
   if (!$c['key']) $issues[]='APP_KEY belum tersedia.';
   if (!$c['secure']||!$c['http_only']||!$c['encrypt']) $issues[]='Cookie/sesi belum aman.';
   if ($c['session']!=='database'||$c['cache']!=='database') $issues[]='Gunakan session/cache database persisten.';
   if ($c['db']==='mysql'&&($c['db_user']==='root'||!$c['db_password'])) $issues[]='MySQL production membutuhkan akun non-root dan password.';
   if ($c['db']==='pgsql'&&!in_array($c['ssl'],['require','verify-ca','verify-full'],true)) $issues[]='PostgreSQL production membutuhkan TLS.';
  }
  return $issues;
 }
}
