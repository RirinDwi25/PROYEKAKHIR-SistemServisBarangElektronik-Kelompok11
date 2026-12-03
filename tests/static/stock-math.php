<?php
require __DIR__.'/../../app/Enums/StockMath.php';
use App\Enums\StockMath;
$cases=0;
foreach ([0,1,5,StockMath::MAX-1,StockMath::MAX] as $before) foreach ([0,1,2,5,StockMath::MAX,StockMath::MAX+1] as $qty) foreach (['in','out','return','invalid'] as $type) {
 $expected=$before+($type==='out'?-$qty:$qty);
 $valid=$qty>=1 && $qty<=StockMath::MAX && in_array($type,['in','out','return'],true) && $expected>=0 && $expected<=StockMath::MAX;
 try { $actual=StockMath::after($before,$qty,$type); if (!$valid||$actual!==$expected) throw new RuntimeException('Unexpected success or stock'); }
 catch (DomainException $e) { if ($valid) throw new RuntimeException('Unexpected rejection'); }
 $cases++;
}
foreach ([0,1,5,100] as $approved) foreach ([0,1,5,100,101] as $used) { if(StockMath::remaining($approved,$used)!==max(0,$approved-$used)) throw new RuntimeException('Remaining mismatch'); $cases++; }
echo "$cases/$cases stock arithmetic and quantity-limit cases passed.\n";
