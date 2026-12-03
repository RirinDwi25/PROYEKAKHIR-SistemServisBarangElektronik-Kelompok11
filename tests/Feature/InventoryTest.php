<?php
namespace Tests\Feature;
use App\Models\{User,ServiceOrder,SparePart,ServiceType,ServiceSparePart};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
class InventoryTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(); }
 private function asRole(string $role): self { $this->app['session']->flush(); return $this->asAccount(User::whereEmail($role.'@servicehub.test')->firstOrFail()); }
 private function part(): SparePart { return SparePart::whereCode('SP-DEMO-001')->firstOrFail(); }
 private function order(): ServiceOrder { return ServiceOrder::whereTicketNumber('SH-DEMO-002')->firstOrFail(); }
 private function data(array $extra=[]): array { return array_replace(['code'=>'sp-test','name'=>'Resistor uji','purchase_price'=>'1000.25','selling_price'=>'2000.50','minimum_stock'=>2,'is_active'=>1],$extra); }
 private function adjust(SparePart $p,array $d){ return $this->postJson(route('inventory.parts.adjust',$p),$d); }
 private function adjustment(string $type,int $qty): array { return ['type'=>$type,'quantity'=>$qty,'reference'=>(string)Str::uuid(),'notes'=>'Mutasi uji']; }
 private function action(ServiceOrder $o,string $action,array $data=[]){ return $this->postJson(route('orders.'.$action,$o),$data); }
 private function quote(int $version,int $qty): array { return ['expected_version'=>$version,'items'=>[['selection'=>'service:'.ServiceType::active()->firstOrFail()->id,'quantity'=>1],['selection'=>'part:'.$this->part()->id,'quantity'=>$qty]]]; }
 private function approve(ServiceOrder $o): void { $this->asRole('staff')->action($o,'decide',['estimate_id'=>$o->latestEstimate()->firstOrFail()->id,'decision'=>'approve','notes'=>'Pelanggan walk-in setuju'])->assertRedirect(); }
 private function ready(int $qty=2): ServiceOrder { $o=$this->order(); $this->asRole('technician')->action($o,'diagnose',['diagnosis'=>'Kapasitor rusak'])->assertRedirect(); $this->action($o,'estimate',$this->quote(0,$qty))->assertRedirect(); $this->approve($o); $this->asRole('technician')->action($o,'start')->assertRedirect(); return $o->fresh(); }
 private function useData(ServiceOrder $o,int $qty=1): array { return ['estimate_item_id'=>$o->latestEstimate()->firstOrFail()->items()->whereNotNull('spare_part_id')->firstOrFail()->id,'quantity'=>$qty,'reference'=>(string)Str::uuid()]; }
 private function consume(ServiceOrder $o,array $d){ return $this->postJson(route('orders.parts.consume',$o),$d); }
 private function restore(ServiceOrder $o,ServiceSparePart $u,array $d=['return_notes'=>'Belum dipasang, layak stok']){ return $this->postJson(route('orders.parts.return',[$o,$u]),$d); }
 public function test_admin_crud_and_stock_cannot_be_set_directly(): void {
  $this->asRole('admin')->get(route('inventory.parts.create'))->assertOk();
  $this->postJson(route('inventory.parts.store'),$this->data(['stock'=>100]))->assertUnprocessable();
  $this->postJson(route('inventory.parts.store'),$this->data())->assertRedirect(); $p=SparePart::whereCode('SP-TEST')->firstOrFail(); $this->assertSame(0,$p->stock);
  $this->get(route('inventory.parts.show',$p))->assertOk(); $this->get(route('inventory.parts.edit',$p))->assertOk();
  $this->putJson(route('inventory.parts.update',$p),$this->data(['selling_price'=>'3000.10']))->assertRedirect(); $this->assertSame('3000.10',$p->fresh()->selling_price);
  $this->deleteJson(route('inventory.parts.destroy',$p))->assertRedirect(); $this->assertModelMissing($p);
 }
 public function test_unique_code_and_price_validation(): void {
  $this->asRole('admin')->postJson(route('inventory.parts.store'),$this->data(['code'=>'sp-demo-001','purchase_price'=>'-1','minimum_stock'=>-1]))->assertUnprocessable()->assertJsonValidationErrors(['code','purchase_price','minimum_stock']);
 }
 public function test_stock_in_out_idempotency_and_audit(): void {
  $p=$this->part(); $before=$p->stock; $this->asRole('admin'); $in=$this->adjustment('in',4); $out=$this->adjustment('out',2);
  $this->adjust($p,$in)->assertRedirect(); $this->adjust($p,$in)->assertRedirect(); $this->adjust($p,$out)->assertRedirect(); $this->assertSame($before+2,$p->fresh()->stock);
  $this->assertDatabaseHas('stock_movements',['spare_part_id'=>$p->id,'request_reference'=>$in['reference'],'stock_before'=>$before,'stock_after'=>$before+4]);
  $this->assertDatabaseHas('stock_movements',['spare_part_id'=>$p->id,'request_reference'=>$out['reference'],'stock_before'=>$before+4,'stock_after'=>$before+2]);
  $this->assertSame(1,$p->movements()->where('request_reference',$in['reference'])->count());
  $this->adjust($p,array_replace($in,['quantity'=>5]))->assertUnprocessable();
 }
 public function test_insufficient_stock_rolls_back_and_history_prevents_delete(): void {
  $p=$this->part(); $stock=$p->stock; $count=$p->movements()->count(); $this->asRole('admin')->adjust($p,$this->adjustment('out',$stock+1))->assertUnprocessable();
  $this->assertSame($stock,$p->fresh()->stock); $this->assertSame($count,$p->movements()->count()); $this->deleteJson(route('inventory.parts.destroy',$p))->assertUnprocessable();
 }
 public function test_staff_read_only_customer_and_technician_no_inventory_access(): void {
  $p=$this->part(); $this->asRole('staff')->get(route('inventory.parts.index'))->assertOk()->assertSee($p->code); $this->get(route('inventory.parts.show',$p))->assertOk()->assertDontSee('Harga beli')->assertDontSee('Riwayat stok');
  $this->adjust($p,$this->adjustment('in',1))->assertForbidden(); $this->postJson(route('inventory.parts.store'),$this->data())->assertForbidden();
  foreach(['customer','technician'] as $role) $this->asRole($role)->get(route('inventory.parts.index'))->assertForbidden();
 }
 public function test_search_low_stock_and_pagination(): void {
  $this->asRole('admin')->get(route('inventory.parts.index',['availability'=>'low','q'=>'Konektor','sort'=>'stock','per_page'=>10]))->assertOk()->assertSee('SP-DEMO-002')->assertDontSee('SP-DEMO-001');
  for($i=0;$i<12;$i++) SparePart::create($this->data(['code'=>'PAGE-'.$i,'name'=>'Uji pagination '.$i])+['stock'=>0]);
  $this->get(route('inventory.parts.index',['q'=>'PAGE-','sort'=>'code','per_page'=>10,'page'=>2]))->assertOk()->assertSee('PAGE-9')->assertDontSee('SP-DEMO-001');
 }
 public function test_use_approved_snapshot_and_replay_only_decrements_once(): void {
  $o=$this->ready(); $p=$this->part(); $stock=$p->stock; $item=$o->latestEstimate()->firstOrFail()->items()->whereNotNull('spare_part_id')->firstOrFail();
  $p->update(['selling_price'=>'99999.00']); $d=$this->useData($o); $this->get(route('orders.show',$o))->assertOk()->assertSee('Catat pemakaian');
  $this->consume($o,$d)->assertRedirect(); $this->consume($o,$d)->assertRedirect();
  $this->assertSame($stock-1,$p->fresh()->stock); $this->assertSame(1,$o->usages()->count()); $u=$o->usages()->firstOrFail();
  $this->assertSame($item->unit_price,$u->unit_price); $this->assertDatabaseHas('stock_movements',['service_spare_part_id'=>$u->id,'type'=>'out','quantity'=>1]);
  $this->consume($o,array_replace($d,['quantity'=>2]))->assertUnprocessable();
 }
 public function test_use_denied_when_stock_or_approved_quantity_insufficient(): void {
  $o=$this->ready(2); $p=$this->part(); $this->consume($o,$this->useData($o,3))->assertUnprocessable();
  $this->asRole('admin')->adjust($p,$this->adjustment('out',$p->stock))->assertRedirect();
  $this->asRole('technician')->consume($o,$this->useData($o))->assertUnprocessable(); $this->assertSame(0,$p->fresh()->stock); $this->assertSame(0,$o->usages()->count());
 }
 public function test_price_injection_and_cross_order_access_rejected(): void {
  $o=$this->ready(); $d=$this->useData($o); $this->consume($o,$d+['unit_price'=>1])->assertUnprocessable();
  $other=User::factory()->create(['is_active'=>true]); $other->assignRole('technician'); $this->asAccount($other)->consume($o,$d)->assertForbidden();
  $this->asRole('staff')->consume($o,$d)->assertForbidden(); $this->asRole('customer')->consume($o,$d)->assertForbidden();
  $this->assertSame(0,$o->usages()->count());
 }
 public function test_revision_reapproval_and_consumed_price_preserved(): void {
  $o=$this->ready(); $p=$this->part(); $old=$this->useData($o); $this->consume($o,$old)->assertRedirect(); $oldPrice=$o->usages()->firstOrFail()->unit_price;
  $p->update(['selling_price'=>'55555.00']); $this->action($o,'estimate',['expected_version'=>1,'items'=>[$this->quote(1,3)['items'][0]]])->assertUnprocessable();
  $this->action($o,'estimate',$this->quote(1,3))->assertRedirect(); $this->assertSame('awaiting_approval',$o->fresh()->status);
  $latest=$o->latestEstimate()->firstOrFail(); $this->assertSame($oldPrice,$latest->items()->whereNotNull('spare_part_id')->firstOrFail()->unit_price);
  $this->consume($o,$this->useData($o))->assertUnprocessable(); $this->approve($o); $this->asRole('technician')->action($o,'start')->assertRedirect();
  $stale=array_replace($old,['reference'=>(string)Str::uuid()]); $this->consume($o,$stale)->assertUnprocessable(); $this->consume($o,$this->useData($o,2))->assertRedirect();
  $this->assertEquals(3,$o->netUsages()->sum('quantity'));
 }
 public function test_return_once_keeps_history_and_releases_approved_quantity(): void {
  $o=$this->ready(); $p=$this->part(); $stock=$p->stock; $this->consume($o,$this->useData($o,2))->assertRedirect(); $u=$o->usages()->firstOrFail();
  $this->restore($o,$u)->assertForbidden(); $this->asRole('admin')->restore($o,$u)->assertRedirect(); $this->restore($o,$u)->assertRedirect();
  $this->assertSame($stock,$p->fresh()->stock); $this->assertNotNull($u->fresh()->returned_at); $this->assertSame(0,$o->netUsages()->count()); $this->assertSame(1,$o->usages()->count());
  $this->assertDatabaseHas('stock_movements',['id'=>$u->fresh()->return_movement_id,'type'=>'return','quantity'=>2]);
  $this->asRole('technician')->consume($o,$this->useData($o,2))->assertRedirect(); $this->assertSame($stock-2,$p->fresh()->stock);
 }
 public function test_return_and_use_after_completion_blocked(): void {
  $o=$this->ready(); $this->consume($o,$this->useData($o))->assertRedirect(); $u=$o->usages()->firstOrFail();
  $this->action($o,'complete',['notes'=>'Pengujian selesai'])->assertRedirect(); $this->consume($o,$this->useData($o))->assertUnprocessable();
  $this->asRole('admin')->restore($o,$u)->assertUnprocessable(); $this->assertNull($u->fresh()->returned_at);
  $other=ServiceOrder::whereTicketNumber('SH-DEMO-003')->firstOrFail(); $this->restore($other,$u)->assertNotFound();
 }
 public function test_request_without_approval_does_not_reserve_stock(): void {
  $o=$this->order(); $p=$this->part(); $stock=$p->stock; $this->asRole('technician')->action($o,'diagnose',['diagnosis'=>'Komponen rusak'])->assertRedirect(); $this->action($o,'estimate',$this->quote(0,3))->assertRedirect();
  $this->consume($o,$this->useData($o))->assertUnprocessable(); $this->assertSame($stock,$p->fresh()->stock); $this->assertSame(0,$o->usages()->count());
 }
}
