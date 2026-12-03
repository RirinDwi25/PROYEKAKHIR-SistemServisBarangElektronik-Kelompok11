<?php
namespace App\Http\Controllers;
use App\Enums\ServiceStatus;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
class SpaController extends Controller {
 private function landing(Request $request): string {
  return match($request->user()->getRoleNames()->first()) {
   'admin','staff'=>route('spa.monitor',[],false), 'technician'=>route('spa.kanban',[],false), 'customer'=>route('spa.tracking',[],false), default=>abort(403),
  };
 }
 private function listing(Request $request,string $component) {
  Gate::authorize('viewAny',ServiceOrder::class);
  // Query parameters are normalized, not interpreted as database expressions.
  $q=$request->query('q',''); $status=$request->query('status',''); $page=$request->query('page',1);
  $filters=['q'=>is_string($q)?mb_substr(trim($q),0,100):'', 'status'=>is_string($status)&&array_key_exists($status,ServiceStatus::labels())?$status:'', 'page'=>is_scalar($page)&&filter_var($page,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100000]])!==false?(int)$page:1];
  return Inertia::render($component,['filters'=>$filters,'labels'=>ServiceStatus::labels(),'landing'=>$this->landing($request)]);
 }
 public function monitor(Request $request) { return $this->listing($request,'Monitoring'); }
 public function kanban(Request $request) { return $this->listing($request,'Kanban'); }
 public function tracking(Request $request) { return $this->listing($request,'Tracking'); }
 public function detail(Request $request, ServiceOrder $order) {
  Gate::authorize('view',$order);
  return Inertia::render('OrderDetail',['orderId'=>$order->id,'labels'=>ServiceStatus::labels(),'landing'=>$this->landing($request),'webDetail'=>route('orders.show',$order,false)]);
 }
}
