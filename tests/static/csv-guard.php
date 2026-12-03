<?php
require __DIR__.'/../../app/Http/Controllers/Controller.php';
require __DIR__.'/../../app/Http/Controllers/ReportController.php';
use App\Http\Controllers\ReportController as R;
$n=0;
foreach(['=1+1','+1','-1','@SUM(A1)','  =1',"\tword","\rword","\nword","\u{FEFF}=1"] as $s){if(R::safeCell($s)!=="'".$s)throw new RuntimeException('Unsafe formula');$n++;}
foreach(['ServiceHub','190000.00','Nama pelanggan','2026-11-30','INV-DEMO-001',''] as $s){if(R::safeCell($s)!==$s)throw new RuntimeException('Incorrect normal cell');$n++;}
echo "$n/$n CSV text/formula cases passed.\n";
