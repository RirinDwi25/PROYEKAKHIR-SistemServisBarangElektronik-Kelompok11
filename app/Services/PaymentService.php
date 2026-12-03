<?php
namespace App\Services;
use App\Models\{ServiceOrder,Payment,User};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB,Gate};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class PaymentService {
 private function fail(string $message): never {throw ValidationException::withMessages(['payment'=>$message]);}
 private function snapshot(Payment $p): array {return ['status'=>$p->status,'method'=>$p->method,'amount'=>$p->amount,'proof_path'=>$p->proof_path,'paid_at'=>$p->paid_at?->toIso8601String(),'verified_by'=>$p->verified_by,'revision'=>$p->revision];}
 private function audit(Payment $p,User $actor,?array $before,string $reason): void {
  $p->histories()->create(['old_status'=>$before['status']??null,'new_status'=>$p->status,'reason'=>$reason,'changed_by'=>$actor->id,'before_data'=>$before,'after_data'=>$this->snapshot($p)]);
 }
 // Only called with the order row locked in an active transaction, including workflow completion.
 public function createBillLocked(ServiceOrder $o,User $actor): Payment {
  if (DB::transactionLevel()<1) throw new \LogicException('Tagihan memerlukan transaction.');
  if ($o->status!=='completed') $this->fail('Tagihan hanya dibuat setelah pengerjaan selesai.');
  if ($p=$o->payment()->lockForUpdate()->first()) return $p;
  $latest=$o->estimates()->orderByDesc('version')->first();
  if (!$latest || $latest->approval_status!=='approved') $this->fail('Estimasi terbaru belum disetujui.');
  try {
   $services=$latest->items()->whereNotNull('service_type_id')->get(['unit_price','quantity'])->toArray();
   $parts=$o->netUsages()->get(['unit_price','quantity'])->toArray();
   $fees=BillMath::calculate($services,$parts);
   if (BillMath::cents($fees['amount'])>BillMath::cents($latest->total_amount)) $this->fail('Tagihan melebihi estimasi disetujui.');
  } catch (\InvalidArgumentException|\OverflowException $e) {$this->fail('Data harga atau jumlah tagihan tidak valid.');}
  $p=$o->payment()->create($fees+['invoice_number'=>'INV-'.strtoupper((string)Str::ulid()),'status'=>'unpaid','revision'=>0]);
  $this->audit($p,$actor,null,'Tagihan dibuat dari estimasi disetujui dan pemakaian bersih.'); return $p;
 }
 private function locked(User $actor,ServiceOrder $order,string $ability,callable $action): mixed {
  return DB::transaction(function()use($actor,$order,$ability,$action){
   $o=ServiceOrder::query()->lockForUpdate()->findOrFail($order->id); $u=User::query()->lockForUpdate()->findOrFail($actor->id);
   Gate::forUser($u)->authorize($ability,$o);
   if($o->status!=='completed') $this->fail('Tindakan hanya tersedia untuk servis selesai yang belum diserahkan.');
   return $action($o,$u);
  },3);
 }
 public function bill(User $u,ServiceOrder $o): void {$this->locked($u,$o,'bill',fn($o,$u)=>$this->createBillLocked($o,$u));}
 private function current(ServiceOrder $o,int $revision): Payment {
  $p=$o->payment()->lockForUpdate()->first();
  if(!$p) $this->fail('Tagihan belum tersedia.');
  if($p->revision!==$revision) $this->fail('Tagihan telah berubah. Muat ulang halaman sebelum mencoba lagi.');
  return $p;
 }
 private function change(Payment $p,User $u,array $fields,string $reason): void {
  $before=$this->snapshot($p); $p->fill($fields); $p->revision++; $p->save(); $this->audit($p,$u,$before,$reason);
 }
 public function submit(User $u,ServiceOrder $o,int $revision,string $method,?UploadedFile $file): void {
  $this->locked($u,$o,'submitPayment',function($o,$u)use($revision,$method,$file){
   $p=$this->current($o,$revision); if($p->status!=='unpaid') $this->fail('Pembayaran sudah diajukan atau lunas.');
   if(!in_array($method,['cash','transfer','qris'],true)) $this->fail('Metode tidak valid.');
   if($method==='cash') {if($file) $this->fail('Tunai tidak memerlukan bukti unggahan.'); $this->change($p,$u,['method'=>'cash','proof_path'=>null],'Metode tunai dipilih; tunggu penerimaan kasir.');return;}
   if(!$file || !$file->isValid() || $file->getSize()>2097152) $this->fail('Bukti valid maksimal 2 MB wajib diunggah.');
   $bytes=file_get_contents($file->getRealPath()); $mime=$bytes===false?null:(new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
   if($bytes===false || strlen($bytes)===0 || strlen($bytes)>2097152 || !in_array($mime,['image/jpeg','image/png','application/pdf'],true)) $this->fail('Bukti harus berupa JPG, PNG atau PDF maksimal 2 MB.');
   $id=(string)Str::uuid();
   $p->proofs()->create(['id'=>$id,'uploaded_by'=>$u->id,'mime'=>$mime,'size'=>strlen($bytes),'sha256'=>hash('sha256',$bytes),'content_base64'=>base64_encode($bytes)]);
   $this->change($p,$u,['method'=>$method,'proof_path'=>$id,'status'=>'pending_verification'],'Bukti pembayaran diunggah; menunggu pemeriksaan staff.');
  });
 }
 public function verify(User $u,ServiceOrder $o,int $revision,string $decision,string $notes): void {
  $this->locked($u,$o,'verifyPayment',function($o,$u)use($revision,$decision,$notes){
   $p=$this->current($o,$revision); $notes=trim($notes); if($notes==='') $this->fail('Catatan pemeriksaan wajib diisi.');
   if($decision==='cash') {
    if($p->status!=='unpaid'||!in_array($p->method,[null,'cash'],true)) $this->fail('Tagihan bukan pembayaran tunai yang belum diterima.');
    $this->change($p,$u,['method'=>'cash','status'=>'paid','paid_at'=>now(),'verified_by'=>$u->id,'proof_path'=>null],'Tunai diterima. '.$notes);return;
   }
   if($p->status!=='pending_verification'||!in_array($p->method,['transfer','qris'],true)||!$p->proof_path||!$p->proofs()->whereKey($p->proof_path)->exists()) $this->fail('Tidak ada bukti pembayaran yang menunggu verifikasi.');
   if($decision==='approve') $this->change($p,$u,['status'=>'paid','paid_at'=>now(),'verified_by'=>$u->id],'Bukti diverifikasi; dana diterima. '.$notes);
   elseif($decision==='reject') $this->change($p,$u,['status'=>'unpaid','method'=>null,'proof_path'=>null,'paid_at'=>null,'verified_by'=>null],'Bukti ditolak. '.$notes);
   else $this->fail('Keputusan tidak valid.');
  });
 }
 public function correct(User $u,ServiceOrder $o,int $revision,string $reason): void {
  $this->locked($u,$o,'correctPayment',function($o,$u)use($revision,$reason){
   $p=$this->current($o,$revision); if($p->status==='unpaid'&&$p->method===null) $this->fail('Tidak ada pencatatan pembayaran untuk dikoreksi.');
   if(trim($reason)==='') $this->fail('Alasan koreksi wajib diisi.');
   $this->change($p,$u,['status'=>'unpaid','method'=>null,'proof_path'=>null,'paid_at'=>null,'verified_by'=>null],'Koreksi admin (pencatatan, bukan refund otomatis): '.trim($reason));
  });
 }
 public function deliver(User $u,ServiceOrder $o,int $revision,string $notes): void {
  $this->locked($u,$o,'deliver',function($o,$u)use($revision,$notes){
   $p=$this->current($o,$revision); if($p->status!=='paid'||!$p->paid_at||!$p->verified_by) $this->fail('Barang hanya boleh diserahkan setelah pembayaran lunas.');
   if(trim($notes)==='') $this->fail('Catatan serah terima wajib diisi.');
   if (!\App\Enums\ServiceStatus::from($o->status)->allows(\App\Enums\ServiceStatus::Delivered)) $this->fail('Transisi penyerahan tidak valid.');
   $o->update(['status'=>'delivered','delivered_at'=>now()]);
   $o->statusHistories()->create(['old_status'=>'completed','new_status'=>'delivered','changed_by'=>$u->id,'notes'=>trim($notes)]);
  });
 }
}
