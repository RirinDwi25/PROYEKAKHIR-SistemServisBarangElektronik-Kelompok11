<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\{ServiceOrder,Customer,Payment,SparePart};
use Illuminate\Http\Request;
class DashboardController extends Controller {
 public function __invoke(Request $r) {
  $u=$r->user(); $role=collect(['admin','staff','technician','customer'])->first(fn($role)=>$u->hasRole($role)&&$u->can('dashboard.'.$role)); abort_unless($role,403);
  $q=ServiceOrder::visibleTo($u); $stats=['total'=>(clone $q)->count(),'active'=>(clone $q)->active()->count(),'completed'=>(clone $q)->whereIn('status',['completed','delivered'])->count(),'by_status'=>(clone $q)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status')->map(fn($n)=>(int)$n)];
  if($role==='admin') $stats+=['customers'=>Customer::count(),'revenue'=>(string)Payment::paid()->whereHas('order',fn($q)=>$q->visibleTo($u))->sum('amount'),'low_stock'=>SparePart::where('is_active',true)->lowStock()->count()];
  if($role==='staff') $stats['unpaid']=(clone $q)->where('status','completed')->where(fn($q)=>$q->whereDoesntHave('payment')->orWhereHas('payment',fn($p)=>$p->where('status','!=','paid')))->count();
  if($role==='customer') $stats['unpaid']=(clone $q)->whereHas('payment',fn($p)=>$p->where('status','!=','paid'))->count();
  return response()->json(['data'=>['role'=>$role,'stats'=>$stats]]);
 }
}
