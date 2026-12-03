<?php
namespace App\Services;
use InvalidArgumentException;
use OverflowException;
final class BillMath {
 public const MAX=99999999999999; // DECIMAL(14,2), in hundredths
 public static function cents(string $price): int {
  if (!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/D',$price)) throw new InvalidArgumentException('Harga tidak valid.');
  [$whole,$fraction]=array_pad(explode('.',$price,2),2,'');
  return (int)$whole*100+(int)str_pad($fraction,2,'0');
 }
 public static function add(int $a,int $b): int {
  if ($a<0 || $b<0 || $a>self::MAX || $b>self::MAX-$a) throw new OverflowException('Total melampaui batas.');
  return $a+$b;
 }
 public static function line(string $price,int $quantity): int {
  $c=self::cents($price);
  if ($quantity<1 || ($c>0 && $quantity>intdiv(self::MAX,$c))) throw new InvalidArgumentException('Jumlah atau subtotal tidak valid.');
  return $c*$quantity;
 }
 public static function decimal(int $cents): string {
  self::add(0,$cents); return intdiv($cents,100).'.'.str_pad((string)($cents%100),2,'0',STR_PAD_LEFT);
 }
 public static function calculate(iterable $services,iterable $parts): array {
  $a=0; $b=0;
  foreach($services as $row) $a=self::add($a,self::line((string)$row['unit_price'],(int)$row['quantity']));
  foreach($parts as $row) $b=self::add($b,self::line((string)$row['unit_price'],(int)$row['quantity']));
  return ['service_fee'=>self::decimal($a),'spare_part_fee'=>self::decimal($b),'amount'=>self::decimal(self::add($a,$b))];
 }
}
