<?php
namespace App\Services;
use App\Enums\ServiceStatus as S;
use App\Models\{User,Customer,ElectronicDevice,ServiceOrder,ServiceEstimate,ServiceType,SparePart};
use Illuminate\Support\Facades\{DB,Gate};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class ServiceOrderService {
 private function fail(string $message,string $field='workflow'): never { throw ValidationException::withMessages([$field=>$message]); }
 // All mutations serialize on the order row; permissions and state checked again inside the transaction.
 private function locked(User $actor,ServiceOrder $order,string $ability,callable $action): mixed {
  return DB::transaction(function() use($actor,$order,$ability,$action){
   $current=ServiceOrder::query()->lockForUpdate()->findOrFail($order->id);
   $user=User::query()->lockForUpdate()->findOrFail($actor->id);
   Gate::forUser($user)->authorize($ability,$current);
   return $action($current,$user);
  },3);
 }
 private function state(ServiceOrder $order,array $states): void { if (!in_array($order->status,$states,true)) $this->fail('Tindakan tidak diizinkan pada status servis saat ini. Muat ulang halaman.'); }
 private function history(ServiceOrder $order,User $actor,?string $from,string $to,?string $notes): void { $order->statusHistories()->create(['old_status'=>$from,'new_status'=>$to,'changed_by'=>$actor->id,'notes'=>$notes]); }
 private function transition(ServiceOrder $order,User $actor,S $next,?string $notes=null): void {
  $from=S::from($order->status);
  if (!$from->allows($next)) $this->fail('Transisi status tidak valid.');
  $order->status=$next->value;
  if ($next===S::Received) { $order->received_at=now(); $order->received_by=$actor->id; }
  if ($next===S::Completed) $order->completed_at=now();
  $order->save(); $this->history($order,$actor,$from->value,$next->value,$notes);
 }
 private function token(ServiceOrder $order): string { $secret=bin2hex(random_bytes(32)); $order->tracking_token_hash=hash('sha256',$secret); $order->save(); return $secret; }
 public function create(User $actor,array $data): array {
  return DB::transaction(function() use($actor,$data){
   $user=User::query()->lockForUpdate()->findOrFail($actor->id); Gate::forUser($user)->authorize('create',ServiceOrder::class);
   $device=ElectronicDevice::query()->lockForUpdate()->findOrFail($data['device_id']);
   $customer=Customer::findOrFail($device->customer_id);
   if ($user->hasRole('customer') && (int)$customer->user_id!==(int)$user->id) abort(403);
   if (ServiceOrder::where('device_id',$device->id)->active()->lockForUpdate()->first(['id'])) $this->fail('Perangkat masih memiliki servis aktif.','device_id');
   $order=ServiceOrder::create(['ticket_number'=>'SH-'.strtoupper((string)Str::ulid()),'customer_id'=>$customer->id,'device_id'=>$device->id,'complaint'=>$data['complaint'],'status'=>'pending']);
   $this->history($order,$user,null,'pending','Pengajuan servis dibuat.');
   if ($user->hasRole('staff')) $this->transition($order,$user,S::Received,'Barang diterima langsung oleh staff.');
   return [$order,$this->token($order)];
  },3);
 }
 public function receive(User $actor,ServiceOrder $order): void { $this->locked($actor,$order,'receive',fn($o,$u)=>$this->transition($o,$u,S::Received,'Barang diterima oleh staff.')); }
 public function assign(User $actor,ServiceOrder $order,int $technicianId): void {
  $this->locked($actor,$order,'assign',function($o,$u) use($technicianId){
   $this->state($o,['received','diagnosing','awaiting_approval','approved','in_progress']);
   $tech=User::query()->lockForUpdate()->findOrFail($technicianId);
   if (!$tech->mayUseServiceHub() || !$tech->hasRole('technician') || !$tech->can('orders.work')) $this->fail('Pilih teknisi aktif yang memiliki izin kerja.','technician_id');
   if ((int)$o->technician_id===$tech->id) return;
   $old=$o->technician_id; $o->technician_id=$tech->id; $o->save();
   $this->history($o,$u,$o->status,$o->status,'Penugasan teknisi: '.($old??'belum ditugaskan').' → '.$tech->id.' ('.$tech->name.').');
  });
 }
 public function beginDiagnosis(User $actor,ServiceOrder $order): void { $this->locked($actor,$order,'work',fn($o,$u)=>$this->transition($o,$u,S::Diagnosing,'Pemeriksaan dimulai.')); }
 public function diagnose(User $actor,ServiceOrder $order,array $data): void {
  $this->locked($actor,$order,'work',function($o,$u) use($data){
   $this->state($o,['diagnosing']);
   $o->diagnostics()->create(['technician_id'=>$u->id,'diagnosis'=>$data['diagnosis'],'recommendation'=>$data['recommendation']??null]);
   $this->history($o,$u,$o->status,$o->status,'Diagnosis dicatat.');
  });
 }
 public function estimate(User $actor,ServiceOrder $order,array $data): void {
  $this->locked($actor,$order,'work',function($o,$u) use($data){
   $this->state($o,['diagnosing','awaiting_approval','approved','in_progress']);
   if (!$o->diagnostics()->exists()) $this->fail('Catat diagnosis sebelum membuat estimasi.');
   $latest=$o->estimates()->orderByDesc('version')->first();
   if ((int)($latest?->version??0)!==(int)$data['expected_version']) $this->fail('Estimasi sudah berubah. Muat ulang halaman.');
   $items=[]; $total=0; $seen=[];
   $used=$o->netUsages()->get()->groupBy('spare_part_id');
   foreach ($data['items'] as $item) {
    [$kind,$reference]=explode(':',$item['selection'],2); $id=(int)$reference; $key=$kind.':'.$id;
    if (isset($seen[$key])) $this->fail('Jasa atau spare part yang sama tidak boleh diduplikasi.','items'); $seen[$key]=true;
    $alreadyUsed=$kind==='part'?$used->get($id):null;
    $master=($kind==='service'?ServiceType::query():SparePart::query())->lockForUpdate()->find($id);
    if (!$master || (!$master->is_active && !$alreadyUsed)) $this->fail('Jasa atau spare part tidak tersedia.','items');
    $qty=(int)$item['quantity'];
    if ($alreadyUsed && $qty<$alreadyUsed->sum('quantity')) $this->fail('Rincian tidak boleh kurang dari pemakaian yang belum dikembalikan.','items');
    if ($alreadyUsed && $alreadyUsed->pluck('unit_price')->unique()->count()!==1) $this->fail('Snapshot pemakaian tidak konsisten. Hubungi admin.','items');
    try {
     $price=(string)($alreadyUsed?$alreadyUsed->first()->unit_price:($kind==='service'?$master->price:$master->selling_price));
     $unit=BillMath::cents($price); $subtotal=BillMath::line($price,$qty); $total=BillMath::add($total,$subtotal);
    } catch (\InvalidArgumentException|\OverflowException $e) { $this->fail('Harga, jumlah atau total estimasi melampaui batas atau tidak valid.','items'); }
    $items[]=['service_type_id'=>$kind==='service'?$id:null,'spare_part_id'=>$kind==='part'?$id:null,'description'=>$master->name,'quantity'=>$qty,'unit_price'=>BillMath::decimal($unit),'subtotal'=>BillMath::decimal($subtotal)];
   }
   foreach ($used as $partId=>$rows) if (!isset($seen['part:'.$partId])) $this->fail('Spare part yang telah dipakai tidak boleh dihilangkan dari revisi.','items');
   if ($latest?->approval_status==='pending') $latest->update(['approval_status'=>'superseded']);
   $estimate=$o->estimates()->create(['version'=>($latest?->version??0)+1,'total_amount'=>BillMath::decimal($total),'approval_status'=>'pending']); $estimate->items()->createMany($items);
   $note='Estimasi versi '.$estimate->version.' diajukan. '.($data['notes']??'');
   if ($o->status==='awaiting_approval') $this->history($o,$u,$o->status,$o->status,$note); else $this->transition($o,$u,S::AwaitingApproval,$note);
  });
 }
 public function decide(User $actor,ServiceOrder $order,array $data): void {
  $this->locked($actor,$order,'decide',function($o,$u) use($data){
   $this->state($o,['awaiting_approval']); $latest=$o->estimates()->orderByDesc('version')->first();
   if (!$latest || $latest->approval_status!=='pending' || $latest->id!=(int)$data['estimate_id']) $this->fail('Estimasi tidak lagi berlaku. Muat ulang halaman.');
   $notes=trim($data['notes']??'');
   if (($u->hasRole('staff') || $data['decision']==='reject') && $notes==='') $this->fail('Catatan persetujuan walk-in atau alasan penolakan wajib diisi.','notes');
   $approved=$data['decision']==='approve';
   // Timestamp records either decision; rejected records use history timestamp, not approved_at.
   $latest->update(['approval_status'=>$approved?'approved':'rejected','approved_at'=>$approved?now():null,'approved_by'=>$u->id,'approval_notes'=>$notes?:'Disetujui melalui portal pelanggan.']);
   $this->transition($o,$u,$approved?S::Approved:S::Diagnosing,($u->hasRole('staff')?'Keputusan pelanggan walk-in dicatat staff. ':'').($approved?'Estimasi disetujui. ':'Estimasi ditolak; perlu revisi atau pembatalan. ').$notes);
  });
 }
 private function requireApproved(ServiceOrder $order): void { if ($order->estimates()->orderByDesc('version')->first()?->approval_status!=='approved') $this->fail('Versi estimasi terbaru belum disetujui.'); }
 public function start(User $actor,ServiceOrder $order): void { $this->locked($actor,$order,'work',function($o,$u){ $this->state($o,['approved']); $this->requireApproved($o); $this->transition($o,$u,S::InProgress,'Perbaikan dimulai/dilanjutkan.'); }); }
 public function progress(User $actor,ServiceOrder $order,string $notes): void { $this->locked($actor,$order,'work',function($o,$u) use($notes){ $this->state($o,['in_progress']); $this->requireApproved($o); $this->history($o,$u,$o->status,$o->status,$notes); }); }
 public function complete(User $actor,ServiceOrder $order,string $notes): void { $this->locked($actor,$order,'work',function($o,$u) use($notes){ $this->state($o,['in_progress']); $this->requireApproved($o); $this->transition($o,$u,S::Completed,$notes); app(PaymentService::class)->createBillLocked($o,$u); }); }
 public function cancel(User $actor,ServiceOrder $order,string $notes): void { $this->locked($actor,$order,'cancel',function($o,$u) use($notes){
  $this->state($o,['pending','received','diagnosing','awaiting_approval','approved']);
  if ($o->hasStartedWork() || $o->payment()->where('status','!=','unpaid')->exists()) $this->fail('Pembatalan setelah pengerjaan atau pembayaran memerlukan prosedur lanjutan.');
  $o->estimates()->where('approval_status','pending')->update(['approval_status'=>'superseded']); $this->transition($o,$u,S::Cancelled,$notes);
 }); }
 public function rotateTracking(User $actor,ServiceOrder $order): string { return $this->locked($actor,$order,'tracking',fn($o,$u)=>$this->token($o)); }
}
