<?php
namespace App\Http\Controllers\Api\V1;
use App\Enums\ServiceStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceOrderRequest;
use App\Http\Requests\Api\OrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\ServiceOrder;
use App\Services\ServiceOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class OrderController extends Controller {
 public function __construct(private ServiceOrderService $workflow) {}
 public function index(Request $r) {
  Gate::authorize('viewAny',ServiceOrder::class); $d=$r->validate(['q'=>'nullable|string|max:100','status'=>['nullable',Rule::in(array_keys(ServiceStatus::labels()))],'per_page'=>'nullable|in:10,25,50','page'=>'nullable|integer|min:1']);
  $q=ServiceOrder::visibleTo($r->user())->with(['device','technician']); if(filled($d['q']??null)) $q->search($d['q']); if(filled($d['status']??null)) $q->where('status',$d['status']);
  return OrderResource::collection($q->latest('id')->paginate($d['per_page']??10)->appends(array_diff_key($d,['page'=>true])));
 }
 public function show(ServiceOrder $order) { Gate::authorize('view',$order); return new OrderResource($order->load(['device','technician','statusHistories'=>fn($q)=>$q->orderBy('id')])); }
 public function store(ServiceOrderRequest $r) { [$order,$secret]=$this->workflow->create($r->user(),$r->validated()); return (new OrderResource($order->load(['device','technician'])))->additional(['tracking_code'=>$secret])->response()->setStatusCode(201)->header('Location',route('api.v1.service-orders.show',$order)); }
 public function timeline(ServiceOrder $order) { Gate::authorize('view',$order); return response()->json(['data'=>['status'=>$order->status,'timeline'=>$order->statusHistories()->orderBy('id')->get()->map(fn($h)=>['status'=>$h->new_status,'previous_status'=>$h->old_status,'notes'=>$h->notes,'at'=>$h->created_at?->toIso8601String()])]]); }
 public function statuses(Request $r) { Gate::authorize('viewAny',ServiceOrder::class); return response()->json(['data'=>ServiceStatus::labels()]); }
 public function status(OrderStatusRequest $r,ServiceOrder $order) {
  $data=$r->validated(); $u=$r->user(); $notes=$data['notes']??'';
  match($data['action']) { 'receive'=>$this->workflow->receive($u,$order), 'begin_diagnosis'=>$this->workflow->beginDiagnosis($u,$order), 'start'=>$this->workflow->start($u,$order), 'progress'=>$this->workflow->progress($u,$order,$notes), 'complete'=>$this->workflow->complete($u,$order,$notes), 'cancel'=>$this->workflow->cancel($u,$order,$notes) };
  return $this->show($order->fresh());
 }
}
