<?php
namespace App\Http\Controllers;
use App\Enums\ServiceStatus;
use App\Http\Requests\{ServiceOrderRequest,ServiceEstimateRequest};
use App\Models\{ServiceOrder,ElectronicDevice,User,ServiceType,SparePart};
use App\Services\ServiceOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class ServiceOrderController extends Controller {
 public function __construct(private ServiceOrderService $workflow) {}
 public function index(Request $request) {
  Gate::authorize('viewAny',ServiceOrder::class); $labels=ServiceStatus::labels();
  $data=$request->validate(['q'=>'nullable|string|max:100','status'=>['nullable',Rule::in(array_keys($labels))],'sort'=>['nullable',Rule::in(['created_at','ticket_number','status'])],'direction'=>'nullable|in:asc,desc','per_page'=>'nullable|in:10,25,50']);
  $query=ServiceOrder::visibleTo($request->user())->withDetails();
  if (filled($data['q']??null)) $query->search($data['q']);
  if (filled($data['status']??null)) $query->where('status',$data['status']);
  $orders=$query->orderBy($data['sort']??'created_at',$data['direction']??'desc')->orderByDesc('id')->paginate((int)($data['per_page']??10))->appends(array_diff_key($data,['page'=>true]));
  return view('service-orders.index',compact('orders','labels'));
 }
 public function create(Request $request) {
  Gate::authorize('create',ServiceOrder::class);
  $devices=ElectronicDevice::visibleTo($request->user())->with(['customer','category'])->whereDoesntHave('orders',fn($q)=>$q->active())->orderBy('brand')->get()->mapWithKeys(fn($d)=>[$d->id=>$d->brand.' '.$d->model.' · '.$d->customer->name.' · '.($d->serial_number?:'tanpa nomor seri').' (#'.$d->id.')'])->all();
  return view('service-orders.create',compact('devices'));
 }
 public function store(ServiceOrderRequest $request) {
  [$order,$secret]=$this->workflow->create($request->user(),$request->validated());
  return redirect()->route('orders.show',$order)->with('status','Tiket servis berhasil dibuat.')->with('tracking_secret',$secret)->with('tracking_order_id',$order->id);
 }
 public function show(Request $request,ServiceOrder $order) {
  Gate::authorize('view',$order); $order->load(['customer','device.category','technician','receiver','diagnostics.technician','estimates.items.sparePart','statusHistories.actor','payment','usages.sparePart','usages.recorder','usages.returner']);
  $labels=ServiceStatus::labels(); $latest=$order->estimates->sortByDesc('version')->first();
  $canAssign=$request->user()->can('assign',$order)&&in_array($order->status,['received','diagnosing','awaiting_approval','approved','in_progress']);
  $technicians=$canAssign?User::role('technician')->active()->orderBy('name')->pluck('name','id')->all():[];
  $canEstimate=$request->user()->can('work',$order)&&in_array($order->status,['diagnosing','awaiting_approval','approved','in_progress'])&&$order->diagnostics->isNotEmpty();
  $canCancel=$request->user()->can('cancel',$order)&&in_array($order->status,['pending','received','diagnosing','awaiting_approval','approved'])&&!$order->hasStartedWork()&&!$order->payment()->where('status','!=','unpaid')->exists();
  $secret=$request->user()->can('tracking',$order) && (int)session('tracking_order_id')===(int)$order->id?$request->session()->pull('tracking_secret'):null;
  return response()->view('service-orders.show',compact('order','labels','latest','technicians','canAssign','canEstimate','canCancel','secret'))->header('Cache-Control','private, no-store');
 }
 public function receive(Request $r,ServiceOrder $order) { $this->workflow->receive($r->user(),$order); return $this->done($order,'Barang diterima.'); }
 public function assign(Request $r,ServiceOrder $order) { Gate::authorize('assign',$order); $d=$r->validate(['technician_id'=>'required|integer|exists:users,id'],['technician_id.required'=>'Pilih teknisi.']); $this->workflow->assign($r->user(),$order,(int)$d['technician_id']); return $this->done($order,'Penugasan tersimpan.'); }
 public function beginDiagnosis(Request $r,ServiceOrder $order) { $this->workflow->beginDiagnosis($r->user(),$order); return $this->done($order,'Diagnosis dimulai.'); }
 public function diagnose(Request $r,ServiceOrder $order) { Gate::authorize('work',$order); $d=$r->validate(['diagnosis'=>'required|string|max:3000','recommendation'=>'nullable|string|max:3000'],['diagnosis.required'=>'Hasil diagnosis wajib diisi.']); $this->workflow->diagnose($r->user(),$order,$d); return $this->done($order,'Diagnosis tersimpan.'); }
 public function estimateForm(Request $r,ServiceOrder $order) {
  Gate::authorize('work',$order); abort_unless(in_array($order->status,['diagnosing','awaiting_approval','approved','in_progress'])&&$order->diagnostics()->exists(),403);
  $latest=$order->estimates()->with('items')->orderByDesc('version')->first();
  $used=$order->netUsages()->get()->groupBy('spare_part_id');
  $options=[]; foreach(ServiceType::active()->orderBy('name')->get() as $s) $options['service:'.$s->id]='Jasa · '.$s->name.' — Rp'.number_format((float)$s->price,2,',','.');
  foreach(SparePart::where(fn($q)=>$q->where('is_active',true)->orWhereIn('id',$used->keys()->all()))->orderBy('name')->get() as $p) { $prior=$used->get($p->id); $options['part:'.$p->id]='Spare part · '.$p->code.' '.$p->name.' — Rp'.number_format((float)($prior?$prior->first()->unit_price:$p->selling_price),2,',','.').' · Stok '.$p->stock.($prior?' · Snapshot pemakaian':''); }
  $rows=$latest?->items->map(fn($i)=>['selection'=>$i->service_type_id?'service:'.$i->service_type_id:'part:'.$i->spare_part_id,'quantity'=>$i->quantity])->all()??[];
  return view('service-orders.estimate',compact('order','latest','options','rows'));
 }
 public function estimate(ServiceEstimateRequest $r,ServiceOrder $order) { $this->workflow->estimate($r->user(),$order,$r->validated()); return $this->done($order,'Estimasi diajukan untuk persetujuan.'); }
 public function decide(Request $r,ServiceOrder $order) { Gate::authorize('decide',$order); $d=$r->validate(['estimate_id'=>'required|integer|min:1','decision'=>'required|in:approve,reject','notes'=>'nullable|string|max:2000']); $this->workflow->decide($r->user(),$order,$d); return $this->done($order,'Keputusan estimasi tersimpan.'); }
 public function start(Request $r,ServiceOrder $order) { $this->workflow->start($r->user(),$order); return $this->done($order,'Pengerjaan dimulai.'); }
 public function progress(Request $r,ServiceOrder $order) { Gate::authorize('work',$order); $d=$this->notes($r); $this->workflow->progress($r->user(),$order,$d); return $this->done($order,'Progres dicatat.'); }
 public function complete(Request $r,ServiceOrder $order) { Gate::authorize('work',$order); $this->workflow->complete($r->user(),$order,$this->notes($r)); return $this->done($order,'Pengerjaan selesai. Tagihan dibuat; penyerahan menunggu pelunasan.'); }
 public function cancel(Request $r,ServiceOrder $order) { Gate::authorize('cancel',$order); $this->workflow->cancel($r->user(),$order,$this->notes($r)); return $this->done($order,'Transaksi dibatalkan.'); }
 public function tracking(Request $r,ServiceOrder $order) { $secret=$this->workflow->rotateTracking($r->user(),$order); return redirect()->route('orders.show',$order)->with('status','Kode tracking baru dibuat; kode lama tidak berlaku.')->with('tracking_secret',$secret)->with('tracking_order_id',$order->id); }
 private function notes(Request $r): string { return $r->validate(['notes'=>'required|string|max:2000'],['notes.required'=>'Catatan wajib diisi.'])['notes']; }
 private function done(ServiceOrder $order,string $message) { return redirect()->route('orders.show',$order)->with('status',$message); }
}
