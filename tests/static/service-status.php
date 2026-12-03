<?php
require __DIR__.'/../../app/Enums/ServiceStatus.php';
use App\Enums\ServiceStatus as S;
$expected=['pending'=>['received','cancelled'],'received'=>['diagnosing','cancelled'],'diagnosing'=>['awaiting_approval','cancelled'],'awaiting_approval'=>['approved','diagnosing','cancelled'],'approved'=>['in_progress','awaiting_approval','cancelled'],'in_progress'=>['awaiting_approval','completed'],'completed'=>['delivered'],'delivered'=>[],'cancelled'=>[]];
$n=0;
foreach(S::cases() as $from) foreach(S::cases() as $to){ if($from->allows($to)!==in_array($to->value,$expected[$from->value],true)) throw new RuntimeException('Unexpected transition '.$from->value.' -> '.$to->value); $n++; }
foreach(S::cases() as $status) if (!$status->label()) throw new RuntimeException('Missing label');
echo "$n/$n transition pairs matched; 9/9 labels available.\n";
