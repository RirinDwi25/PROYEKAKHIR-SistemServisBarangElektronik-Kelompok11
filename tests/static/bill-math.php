<?php
require __DIR__.'/../../app/Services/BillMath.php';
use App\Services\BillMath as B;
$n=0;
foreach(['0.00'=>0,'0.01'=>1,'1.02'=>102,'40000.25'=>4000025,'999999999999.99'=>99999999999999] as $text=>$cents){
 if(B::cents($text)!==$cents||B::decimal($cents)!==$text) throw new RuntimeException('Decimal mismatch');$n++;
}
foreach([0,1,2,4,7,15] as $s)foreach([0,1,2,5,9] as $p){
 $actual=B::calculate($s?[['unit_price'=>'150000.15','quantity'=>$s]]:[],$p?[['unit_price'=>'40000.25','quantity'=>$p]]:[]);
 if(B::cents($actual['service_fee'])!==15000015*$s||B::cents($actual['spare_part_fee'])!==4000025*$p||B::cents($actual['amount'])!==15000015*$s+4000025*$p) throw new RuntimeException('Bill mismatch');$n++;
}
foreach([fn()=>B::cents('-1'),fn()=>B::cents('1.001'),fn()=>B::cents('1e2'),fn()=>B::line('1',0),fn()=>B::line('999999999999.99',2),fn()=>B::add(B::MAX,1),fn()=>B::decimal(-1),fn()=>B::cents('1000000000000.00')] as $bad){
 try{$bad();throw new RuntimeException('Invalid value accepted');}catch(InvalidArgumentException|OverflowException $e){$n++;}
}
echo "$n/$n exact-money and invalid-value cases passed.\n";
