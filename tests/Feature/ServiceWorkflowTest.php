<?php
namespace Tests\Feature;
use App\Models\{User,Customer,ElectronicDevice,ServiceOrder,ServiceType,SparePart};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ServiceWorkflowTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(); }
 private function account(string $role): User { return User::whereEmail($role.'@servicehub.test')->firstOrFail(); }
 private function asRole(string $role): self { $this->app['session']->flush(); return $this->asAccount($this->account($role)); }
 private function pending(): ServiceOrder { return ServiceOrder::whereTicketNumber('SH-DEMO-003')->firstOrFail(); }
 private function walkin(): ServiceOrder { return ServiceOrder::whereTicketNumber('SH-DEMO-002')->firstOrFail(); }
 private function action(ServiceOrder $order,string $action,array $data=[]){ return $this->postJson(route('orders.'.$action,$order),$data); }
 private function quote(int $version=0,int $qty=1): array { return ['expected_version'=>$version,'items'=>[['selection'=>'service:'.ServiceType::active()->firstOrFail()->id,'quantity'=>$qty]]]; }
 private function ready(): ServiceOrder {
  $order=$this->pending(); $this->asRole('staff')->action($order,'receive')->assertRedirect(); $this->action($order,'assign',['technician_id'=>$this->account('technician')->id])->assertRedirect();
  $this->asRole('technician')->action($order,'begin-diagnosis')->assertRedirect(); $this->action($order,'diagnose',['diagnosis'=>'Konektor bermasalah','recommendation'=>'Perbaiki konektor'])->assertRedirect();
  $this->action($order,'estimate',$this->quote())->assertRedirect(); return $order->fresh();
 }
 private function approve(ServiceOrder $order): void { $this->asRole('customer')->action($order,'decide',['estimate_id'=>$order->latestEstimate()->firstOrFail()->id,'decision'=>'approve'])->assertRedirect(); }
 public function test_customer_submission_uses_owner_and_unique_ticket_and_hash(): void {
  $customer=$this->account('customer')->customer; $device=ElectronicDevice::factory()->create(['customer_id'=>$customer->id]);
  $this->asRole('customer')->get(route('orders.create'))->assertOk();
  $response=$this->post(route('orders.store'),['device_id'=>$device->id,'complaint'=>'Mati total']); $response->assertRedirect()->assertSessionHas('tracking_secret');
  $order=ServiceOrder::whereDeviceId($device->id)->firstOrFail(); $secret=session('tracking_secret');
  $this->assertEquals($customer->id,$order->customer_id); $this->assertSame('pending',$order->status); $this->assertSame(hash('sha256',$secret),$order->tracking_token_hash); $this->assertStringStartsWith('SH-',$order->ticket_number);
  $this->assertDatabaseHas('service_status_histories',['service_order_id'=>$order->id,'new_status'=>'pending','changed_by'=>$this->account('customer')->id]);
  $this->postJson(route('orders.store'),['device_id'=>$device->id,'complaint'=>'Duplikat'])->assertUnprocessable()->assertJsonValidationErrors('device_id');
  $this->get(route('orders.show',$order))->assertOk();
 }
 public function test_customer_cannot_submit_other_device_or_inject_status(): void {
  $this->asRole('customer')->postJson(route('orders.store'),['device_id'=>$this->walkin()->device_id,'complaint'=>'Uji'])->assertForbidden();
  $this->postJson(route('orders.store'),['device_id'=>$this->pending()->device_id,'complaint'=>'Uji','status'=>'delivered','customer_id'=>$this->walkin()->customer_id])->assertUnprocessable()->assertJsonValidationErrors(['status','customer_id']);
 }
 public function test_staff_walkin_creation_receives_goods_atomically(): void {
  $customer=Customer::whereNull('user_id')->firstOrFail(); $device=ElectronicDevice::factory()->create(['customer_id'=>$customer->id]);
  $this->asRole('staff')->post(route('orders.store'),['device_id'=>$device->id,'complaint'=>'Tidak menyala'])->assertRedirect();
  $order=ServiceOrder::whereDeviceId($device->id)->firstOrFail(); $this->assertSame('received',$order->status); $this->assertNotNull($order->received_at); $this->assertEquals($this->account('staff')->id,$order->received_by); $this->assertSame(['pending','received'],$order->statusHistories()->orderBy('id')->pluck('new_status')->all());
 }
 public function test_normal_workflow_and_unpaid_delivery_is_blocked(): void {
  $order=$this->ready(); $this->assertSame('awaiting_approval',$order->status); $this->approve($order);
  $this->asRole('technician')->action($order,'start')->assertRedirect(); $this->action($order,'progress',['notes'=>'Pengecekan rangkaian selesai'])->assertRedirect();
  $this->action($order,'complete',['notes'=>'Uji fungsi lulus'])->assertRedirect(); $this->assertSame('completed',$order->fresh()->status); $this->assertNotNull($order->fresh()->completed_at); $this->assertNull($order->fresh()->delivered_at); $this->assertSame('unpaid',$order->payment()->firstOrFail()->status);
  $history=$order->statusHistories()->orderBy('id')->get(); $this->assertSame(['pending','received','received','diagnosing','diagnosing','awaiting_approval','approved','in_progress','in_progress','completed'],$history->pluck('new_status')->all()); $this->assertTrue($history->every(fn($h)=>$h->changed_by && $h->created_at));
  $this->asRole('staff')->postJson(route('payments.deliver',$order),['revision'=>0,'notes'=>'Belum lunas'])->assertUnprocessable(); $this->action($order,'receive')->assertUnprocessable();
 }
 public function test_invalid_transitions_and_inactive_technician(): void {
  $order=$this->pending(); $this->asRole('staff')->action($order,'assign',['technician_id'=>$this->account('technician')->id])->assertUnprocessable(); $this->action($order,'receive')->assertRedirect();
  $this->account('technician')->update(['is_active'=>false]); $this->action($order,'assign',['technician_id'=>$this->account('technician')->id])->assertUnprocessable(); $this->action($order,'assign',['technician_id'=>$this->account('admin')->id])->assertUnprocessable(); $this->assertNull($order->fresh()->technician_id);
  $this->action($order,'receive')->assertUnprocessable(); $this->assertSame('received',$order->fresh()->status);
 }
 public function test_estimate_rejection_returns_to_diagnosis_and_requires_reason(): void {
  $order=$this->ready(); $estimate=$order->latestEstimate()->firstOrFail();
  $this->asRole('customer')->action($order,'decide',['estimate_id'=>$estimate->id,'decision'=>'reject'])->assertUnprocessable();
  $this->action($order,'decide',['estimate_id'=>$estimate->id,'decision'=>'reject','notes'=>'Mohon opsi lebih murah'])->assertRedirect();
  $this->assertSame('diagnosing',$order->fresh()->status); $this->assertSame('rejected',$estimate->fresh()->approval_status);
  $this->asRole('technician')->action($order,'start')->assertUnprocessable(); $this->action($order,'estimate',$this->quote(1))->assertRedirect(); $this->assertSame(2,$order->latestEstimate()->firstOrFail()->version);
 }
 public function test_walkin_staff_approval_with_note_and_time_but_not_registered_customer(): void {
  $order=$this->walkin(); $this->asRole('technician')->action($order,'diagnose',['diagnosis'=>'Panel bermasalah'])->assertRedirect(); $this->action($order,'estimate',$this->quote())->assertRedirect();
  $estimate=$order->latestEstimate()->firstOrFail(); $this->asRole('staff')->action($order,'decide',['estimate_id'=>$estimate->id,'decision'=>'approve'])->assertUnprocessable();
  $this->action($order,'decide',['estimate_id'=>$estimate->id,'decision'=>'approve','notes'=>'Pelanggan setuju langsung di loket'])->assertRedirect();
  $this->assertNotNull($estimate->fresh()->approved_at); $this->assertEquals($this->account('staff')->id,$estimate->fresh()->approved_by); $this->assertSame('approved',$order->fresh()->status);
  $other=$this->ready(); $this->asRole('staff')->action($other,'decide',['estimate_id'=>$other->latestEstimate()->firstOrFail()->id,'decision'=>'approve','notes'=>'Tidak sah'])->assertForbidden();
 }
 public function test_revision_blocks_work_and_stale_approval(): void {
  $order=$this->ready(); $old=$order->latestEstimate()->firstOrFail(); $this->approve($order); $this->asRole('technician')->action($order,'start')->assertRedirect();
  $this->action($order,'estimate',$this->quote(1,2))->assertRedirect(); $this->assertSame('awaiting_approval',$order->fresh()->status); $this->assertSame('approved',$old->fresh()->approval_status);
  $this->action($order,'progress',['notes'=>'Tidak boleh'])->assertUnprocessable(); $this->action($order,'complete',['notes'=>'Tidak boleh'])->assertUnprocessable();
  $this->action($order,'estimate',$this->quote(1,3))->assertUnprocessable();
  $this->asRole('customer')->action($order,'decide',['estimate_id'=>$old->id,'decision'=>'approve'])->assertUnprocessable(); $this->approve($order); $this->asRole('technician')->action($order,'start')->assertRedirect();
 }
 public function test_prices_snapshotted_and_stock_not_mutated(): void {
  $order=$this->ready(); $service=ServiceType::active()->firstOrFail(); $part=SparePart::firstOrFail(); $stock=$part->stock; $service->update(['price'=>'1234.56']); $part->update(['selling_price'=>'100.01']);
  $old=$order->latestEstimate()->firstOrFail(); $oldTotal=$old->total_amount;
  $this->asRole('technician')->action($order,'estimate',['expected_version'=>1,'items'=>[['selection'=>'service:'.$service->id,'quantity'=>2],['selection'=>'part:'.$part->id,'quantity'=>3]]])->assertRedirect();
  $this->assertSame('2769.15',$order->latestEstimate()->firstOrFail()->total_amount); $this->assertSame($oldTotal,$old->fresh()->total_amount); $this->assertSame('superseded',$old->fresh()->approval_status); $this->assertSame($stock,$part->fresh()->stock); $this->assertFalse($order->usages()->exists());
 }
 public function test_estimate_invalid_items_leave_no_partial_changes(): void {
  $order=$this->ready(); $this->asRole('technician')->action($order,'estimate',['expected_version'=>1,'items'=>[$this->quote()['items'][0],['selection'=>'part:999999','quantity'=>1]]])->assertUnprocessable();
  $this->assertSame(1,$order->estimates()->count()); $this->assertSame('pending',$order->latestEstimate()->firstOrFail()->approval_status); $this->assertSame('awaiting_approval',$order->fresh()->status);
 }
 public function test_cancellation_before_work_keeps_history_and_blocks_reopening(): void {
  $order=$this->pending(); $this->asRole('customer')->action($order,'cancel',['notes'=>'Tidak jadi servis'])->assertRedirect(); $this->assertSame('cancelled',$order->fresh()->status);
  $this->assertDatabaseHas('service_status_histories',['service_order_id'=>$order->id,'old_status'=>'pending','new_status'=>'cancelled','changed_by'=>$this->account('customer')->id]);
  $this->asRole('staff')->action($order,'receive')->assertUnprocessable();
 }
 public function test_cancel_after_work_started_even_during_revision_is_blocked(): void {
  $order=$this->ready(); $this->approve($order); $this->asRole('technician')->action($order,'start')->assertRedirect(); $this->action($order,'estimate',$this->quote(1,2))->assertRedirect();
  $this->asRole('admin')->action($order,'cancel',['notes'=>'Batal'])->assertUnprocessable(); $this->assertSame('awaiting_approval',$order->fresh()->status);
 }
 public function test_ownership_and_role_access_for_list_detail_and_mutations(): void {
  $order=$this->walkin(); $this->get(route('orders.index'))->assertRedirect(route('login'));
  $this->asRole('customer')->get(route('orders.index'))->assertOk()->assertDontSee($order->ticket_number); $this->get(route('orders.show',$order))->assertForbidden(); $this->action($order,'decide',['estimate_id'=>1,'decision'=>'approve'])->assertForbidden();
  $this->asRole('technician')->get(route('orders.show',$this->pending()))->assertForbidden(); $this->action($this->pending(),'diagnose',['diagnosis'=>'Tidak sah'])->assertForbidden();
  $this->asRole('admin')->action($order,'diagnose',['diagnosis'=>'Tidak sah'])->assertForbidden();
 }
 public function test_reassignment_removes_previous_technician_access(): void {
  $order=$this->walkin(); $other=User::factory()->create(['is_active'=>true]); $other->assignRole('technician');
  $this->asRole('admin')->action($order,'assign',['technician_id'=>$other->id])->assertRedirect(); $this->asRole('technician')->get(route('orders.show',$order))->assertForbidden();
  $this->action($order,'diagnose',['diagnosis'=>'Tidak sah'])->assertForbidden();
 }
 public function test_tracking_only_valid_secret_and_rotation_no_sensitive_data(): void {
  $order=$this->pending(); $this->asRole('customer')->action($order,'tracking')->assertRedirect(); $secret=session('tracking_secret');
  $this->action($order,'tracking')->assertRedirect(); $new=session('tracking_secret'); $this->assertNotSame($secret,$new); $this->assertSame(hash('sha256',$new),$order->fresh()->tracking_token_hash);
  $this->post(route('logout')); $this->get(route('tracking.index'))->assertOk();
  $this->post(route('tracking.lookup'),['ticket_number'=>$order->ticket_number,'tracking_code'=>$secret])->assertStatus(422)->assertDontSee($order->complaint);
  $this->post(route('tracking.lookup'),['ticket_number'=>$order->ticket_number,'tracking_code'=>$new])->assertOk()->assertSee('Pengajuan baru')->assertDontSee($order->complaint)->assertDontSee($order->customer->name)->assertDontSee($new);
  $this->post(route('tracking.lookup'),['ticket_number'=>'NOT-FOUND','tracking_code'=>$new])->assertStatus(422)->assertSee('Nomor tiket atau kode tracking tidak valid.');
 }
 public function test_tracking_throttled(): void {
  for($i=0;$i<10;$i++) $this->post(route('tracking.lookup'),['ticket_number'=>'NOT-FOUND','tracking_code'=>str_repeat('a',64)])->assertStatus(422);
  $this->post(route('tracking.lookup'),['ticket_number'=>'NOT-FOUND','tracking_code'=>str_repeat('a',64)])->assertStatus(429);
 }
 public function test_estimate_form_and_list_filters(): void {
  $order=$this->ready(); $this->asRole('technician')->get(route('orders.estimate.form',$order))->assertOk();
  $this->get(route('orders.index',['status'=>'awaiting_approval','q'=>$order->ticket_number,'sort'=>'ticket_number','direction'=>'asc']))->assertOk()->assertSee($order->ticket_number)->assertDontSee('SH-DEMO-002');
 }
}
