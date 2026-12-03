<?php
namespace Tests\Feature;
use App\Models\{User,ServiceOrder,ServiceType,SparePart,Payment,PaymentProof};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Tests\TestCase;
class PaymentTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void {parent::setUp();$this->withoutVite();$this->seed();}
 private function asRole(string $role): self {$this->app['session']->flush();return $this->asAccount(User::whereEmail($role.'@servicehub.test')->firstOrFail());}
 private function order(string $ticket='SH-DEMO-003'): ServiceOrder {return ServiceOrder::whereTicketNumber($ticket)->firstOrFail();}
 private function action(ServiceOrder $o,string $action,array $data=[]){return $this->postJson(route('orders.'.$action,$o),$data);}
 private function pay(ServiceOrder $o,string $action,array $data=[]){return $this->postJson(route('payments.'.$action,$o),$data+['revision'=>$o->payment()->first()?->revision??0]);}
 private function ready(bool $walkin=false,bool $parts=false): ServiceOrder {
  $o=$this->order($walkin?'SH-DEMO-002':'SH-DEMO-003');
  if(!$walkin){$this->asRole('staff')->action($o,'receive')->assertRedirect();$this->action($o,'assign',['technician_id'=>User::whereEmail('technician@servicehub.test')->firstOrFail()->id])->assertRedirect();$this->asRole('technician')->action($o,'begin-diagnosis')->assertRedirect();}
  $this->asRole('technician')->action($o,'diagnose',['diagnosis'=>'Rangkaian daya rusak'])->assertRedirect();
  $service=ServiceType::whereName('Perbaikan rangkaian daya')->firstOrFail();$part=SparePart::whereCode('SP-DEMO-001')->firstOrFail();$items=[['selection'=>'service:'.$service->id,'quantity'=>1]];if($parts)$items[]=['selection'=>'part:'.$part->id,'quantity'=>3];
  $this->action($o,'estimate',['expected_version'=>0,'items'=>$items])->assertRedirect();
  $this->asRole($walkin?'staff':'customer')->action($o,'decide',['estimate_id'=>$o->latestEstimate()->firstOrFail()->id,'decision'=>'approve','notes'=>'Setuju'])->assertRedirect();
  $this->asRole('technician')->action($o,'start')->assertRedirect();
  if($parts){$item=$o->latestEstimate()->firstOrFail()->items()->whereNotNull('spare_part_id')->firstOrFail();$part->update(['selling_price'=>'99999.99']);$service->update(['price'=>'99999.99']);
   foreach([1,1] as $qty)$this->postJson(route('orders.parts.consume',$o),['estimate_item_id'=>$item->id,'quantity'=>$qty,'reference'=>(string)Str::uuid()])->assertRedirect();
   $this->asRole('admin')->postJson(route('orders.parts.return',[$o,$o->usages()->firstOrFail()]),['return_notes'=>'Belum dipasang'])->assertRedirect();
   $this->asRole('technician');}
  return $o->fresh();
 }
 private function completed(bool $walkin=false,bool $parts=false): ServiceOrder {$o=$this->ready($walkin,$parts);$this->action($o,'complete',['notes'=>'Uji fungsi lulus'])->assertRedirect();return $o->fresh();}
 private function png(): UploadedFile {return UploadedFile::fake()->createWithContent('proof.png',base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jR1sAAAAASUVORK5CYII='));}
 private function upload(ServiceOrder $o,string $method='transfer') {return $this->post(route('payments.submit',$o),['method'=>$method,'revision'=>$o->payment()->firstOrFail()->revision,'proof'=>$this->png()]);}
 public function test_bill_uses_approved_service_snapshot_and_net_consumed_parts(): void {
  $o=$this->completed(false,true);$p=$o->payment()->firstOrFail();$this->assertSame('150000.00',$p->service_fee);$this->assertSame('40000.00',$p->spare_part_fee);$this->assertSame('190000.00',$p->amount);$this->assertSame('unpaid',$p->status);
  $this->asRole('staff')->pay($o,'bill')->assertRedirect();$this->assertSame(1,$o->payment()->count());$this->assertSame(1,$p->histories()->count());
 }
 public function test_cash_requires_staff_and_delivery_requires_paid_completed(): void {
  $o=$this->completed();$this->asRole('staff')->pay($o,'deliver',['notes'=>'Belum bayar'])->assertUnprocessable();
  $this->asRole('customer')->pay($o,'submit',['method'=>'cash'])->assertRedirect();$this->pay($o,'verify',['decision'=>'cash','notes'=>'Palsu'])->assertForbidden();
  $this->asRole('staff')->pay($o,'verify',['decision'=>'cash','notes'=>'Dana tunai diterima'])->assertRedirect();$p=$o->payment()->firstOrFail();$this->assertSame('paid',$p->status);$this->assertNotNull($p->paid_at);
  $this->pay($o,'verify',['decision'=>'cash','notes'=>'Duplikat'])->assertUnprocessable();$this->pay($o,'deliver',['notes'=>'Diambil pemilik'])->assertRedirect();$this->assertSame('delivered',$o->fresh()->status);
  $this->assertDatabaseHas('service_status_histories',['service_order_id'=>$o->id,'old_status'=>'completed','new_status'=>'delivered']);$this->pay($o,'deliver',['notes'=>'Duplikat'])->assertUnprocessable();
 }
 public function test_transfer_upload_private_reject_and_resubmit_qris(): void {
  $o=$this->completed();$this->asRole('customer')->upload($o)->assertRedirect();$p=$o->payment()->firstOrFail();$this->assertSame('pending_verification',$p->status);$this->assertSame(1,$p->proofs()->count());$proof=$p->proof_path;
  $this->get(route('payments.proof',[$o,$proof]))->assertOk()->assertHeader('Content-Type','application/octet-stream');
  $this->asRole('technician')->get(route('payments.proof',[$o,$proof]))->assertForbidden();$this->asRole('staff')->get(route('payments.proof',[$o,$proof]))->assertOk();
  $this->pay($o,'verify',['decision'=>'reject','notes'=>'Nominal belum sesuai'])->assertRedirect();$this->assertSame('unpaid',$p->fresh()->status);
  $this->asRole('customer')->get(route('payments.proof',[$o,$proof]))->assertNotFound();$this->upload($o,'qris')->assertRedirect();$this->assertSame(2,$p->proofs()->count());
  $this->asRole('staff')->pay($o,'verify',['decision'=>'approve','notes'=>'Dana QRIS diterima'])->assertRedirect();$this->assertSame('paid',$p->fresh()->status);
 }
 public function test_bad_upload_and_price_injection_rejected(): void {
  $o=$this->completed();$this->asRole('customer');$this->pay($o,'submit',['method'=>'cash','amount'=>1,'status'=>'paid'])->assertUnprocessable()->assertJsonValidationErrors(['amount','status']);
  $this->pay($o,'submit',['method'=>'qris'])->assertUnprocessable()->assertJsonValidationErrors('proof');
  $bad=tempnam(sys_get_temp_dir(),'sh-proof-');file_put_contents($bad,'<script>bad</script>');try{$this->post(route('payments.submit',$o),['revision'=>0,'method'=>'transfer','proof'=>new UploadedFile($bad,'bad.png',null,null,true)])->assertSessionHasErrors('proof');}finally{if(is_file($bad))unlink($bad);}
  $this->post(route('payments.submit',$o),['revision'=>0,'method'=>'transfer','proof'=>UploadedFile::fake()->create('large.pdf',2049,'application/pdf')])->assertSessionHasErrors('proof');
  $this->assertSame(0,PaymentProof::count());$this->assertSame('unpaid',$o->payment()->firstOrFail()->status);
 }
 public function test_admin_correction_with_audit_and_stale_verification_rejected(): void {
  $o=$this->completed();$this->asRole('customer')->upload($o)->assertRedirect();$revision=$o->payment()->firstOrFail()->revision;$this->asRole('staff')->pay($o,'verify',['decision'=>'approve','notes'=>'Lunas'])->assertRedirect();
  $this->pay($o,'correct',['reason'=>'Tidak berhak'])->assertForbidden();$this->asRole('admin')->pay($o,'correct',['reason'=>''])->assertUnprocessable();$this->pay($o,'correct',['reason'=>'Salah catat; kas direkonsiliasi'])->assertRedirect();
  $p=$o->payment()->firstOrFail();$h=$p->histories()->latest('id')->firstOrFail();$this->assertSame('paid',$h->before_data['status']);$this->assertSame('unpaid',$h->after_data['status']);$this->assertNull($p->paid_at);$this->assertSame(1,$p->proofs()->count());
  $this->asRole('customer')->upload($o)->assertRedirect();$this->asRole('staff')->pay($o,'verify',['revision'=>$revision,'decision'=>'approve','notes'=>'Form lama'])->assertUnprocessable();$this->assertSame('pending_verification',$p->fresh()->status);
 }
 public function test_walkin_payment_and_ownership_permissions(): void {
  $o=$this->completed(true);$this->asRole('customer')->get(route('payments.show',$o))->assertForbidden();$this->pay($o,'submit',['method'=>'cash'])->assertForbidden();
  $this->asRole('staff')->upload($o,'qris')->assertRedirect();$this->pay($o,'verify',['decision'=>'approve','notes'=>'Dana masuk'])->assertRedirect();$this->pay($o,'deliver',['notes'=>'Barang diserahkan'])->assertRedirect();
  $this->asRole('admin')->pay($o,'correct',['reason'=>'Tidak boleh setelah diserahkan'])->assertUnprocessable();
 }
 public function test_invoice_only_owner_or_authorized_staff_admin_and_status_printed(): void {
  $o=$this->completed();$this->asRole('customer')->get(route('payments.invoice',$o))->assertOk()->assertSee('BELUM LUNAS');$this->get(route('payments.show',$o))->assertOk()->assertSee('Pilih metode');
  $this->asRole('staff')->pay($o,'verify',['decision'=>'cash','notes'=>'Lunas'])->assertRedirect();$this->get(route('payments.invoice',$o))->assertOk()->assertSee('LUNAS')->assertDontSee('BELUM LUNAS');
  $other=User::factory()->create(['is_active'=>true]);$other->assignRole('customer');$this->asAccount($other)->get(route('payments.invoice',$o))->assertForbidden();
 }
 public function test_no_bill_before_completion_and_inactive_user_cannot_pay(): void {
  $o=$this->ready();$this->asRole('staff')->pay($o,'bill')->assertUnprocessable();$this->assertFalse($o->payment()->exists());
  $this->asRole('customer');$this->app['auth']->user()->update(['is_active'=>false]);$this->get(route('payments.index'))->assertRedirect(route('login'));
 }
}
