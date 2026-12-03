@props(['status'])
<x-badge :tone="match($status){'completed','delivered'=>'success','cancelled'=>'danger','awaiting_approval','diagnosing'=>'warning','pending'=>'neutral',default=>'info'}">{{ \App\Enums\ServiceStatus::labels()[$status]??$status }}</x-badge>
