<?php
namespace App\Enums;
final class StockMath {
 public const MAX=2147483647; // Portable signed integer limit, including PostgreSQL.
 public static function after(int $before,int $qty,string $type): int {
  if ($before<0 || $before>self::MAX || $qty<1 || $qty>self::MAX || !in_array($type,['in','out','return'],true)) throw new \DomainException('Jumlah atau jenis stok tidak valid.');
  $after=$before+($type==='out'?-$qty:$qty);
  if ($after<0) throw new \DomainException('Stok tidak mencukupi.');
  if ($after>self::MAX) throw new \DomainException('Stok melampaui batas penyimpanan.');
  return $after;
 }
 public static function remaining(int $approved,int $used): int { return max(0,$approved-$used); }
}
