<?php
namespace Tests\Feature;
use App\Models\{Customer,ElectronicCategory,ElectronicDevice,ServiceType,ServiceOrder,ServiceEstimateItem,User};
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class MasterDataTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(); }
 private function account(string $role): User { return User::whereEmail($role.'@servicehub.test')->firstOrFail(); }
 private function customerData(array $overrides=[]): array { return array_replace(['name'=>'Pelanggan Uji','phone'=>'081234567890','address'=>'Surabaya'],$overrides); }
 private function deviceData(array $overrides=[]): array { return array_replace(['category_id'=>ElectronicCategory::firstOrFail()->id,'brand'=>'Lenovo','model'=>'ThinkPad','serial_number'=>'SN-TEST-100'],$overrides); }
 private function serviceData(array $overrides=[]): array { return array_replace(['name'=>'Uji fungsi','price'=>'75000.50','is_active'=>1],$overrides); }
 public function test_staff_can_create_read_update_delete_walkin_without_account(): void {
  $this->asAccount($this->account('staff'));
  $this->get(route('master.customers.index'))->assertOk(); $this->get(route('master.customers.create'))->assertOk();
  $this->post(route('master.customers.store'),$this->customerData())->assertRedirect();
  $c=Customer::whereName('Pelanggan Uji')->firstOrFail(); $this->assertNull($c->user_id); $this->assertDatabaseCount('users',4);
  $this->get(route('master.customers.show',$c))->assertOk()->assertSee($c->name);
  $this->get(route('master.customers.edit',$c))->assertOk();
  $this->patch(route('master.customers.update',$c),$this->customerData(['name'=>'Pelanggan Baru']))->assertRedirect(route('master.customers.show',$c));
  $this->assertEquals('Pelanggan Baru',$c->fresh()->name);
  $this->delete(route('master.customers.destroy',$c))->assertRedirect(route('master.customers.index')); $this->assertModelMissing($c);
 }
 public function test_customer_validation_and_no_account_link_manipulation(): void {
  $this->asAccount($this->account('admin'));
  $this->postJson(route('master.customers.store'),['name'=>'','phone'=>'abc','user_id'=>$this->account('customer')->id])->assertUnprocessable()->assertJsonValidationErrors(['name','phone','user_id']);
  $this->assertDatabaseCount('customers',2);
  $walkin=Customer::whereNull('user_id')->firstOrFail();
  $this->patchJson(route('master.customers.update',$walkin),$this->customerData(['user_id'=>$this->account('customer')->id]))->assertUnprocessable()->assertJsonValidationErrors('user_id');
  $this->assertNull($walkin->fresh()->user_id);
 }
 public function test_registered_customer_name_is_synced_without_access_change(): void {
  $user=$this->account('customer'); $c=$user->customer;
  $this->asAccount($this->account('staff'))->patch(route('master.customers.update',$c),$this->customerData(['name'=>'Nama Baru','email'=>'admin@example.test','role'=>'admin','is_active'=>false]))->assertRedirect();
  $this->assertSame('Nama Baru',$user->fresh()->name); $this->assertSame('Nama Baru',$c->fresh()->name);
  $this->assertSame($user->email,$user->fresh()->email); $this->assertTrue($user->fresh()->hasExactRoles(['customer'])); $this->assertTrue($user->fresh()->is_active);
 }
 public function test_admin_category_resource_crud_and_unique_name(): void {
  $this->asAccount($this->account('admin')); $this->get(route('master.categories.index'))->assertOk(); $this->get(route('master.categories.create'))->assertOk();
  $this->post(route('master.categories.store'),['name'=>'Konsol','description'=>'Perangkat gaming'])->assertRedirect();
  $c=ElectronicCategory::whereName('Konsol')->firstOrFail();
  $this->postJson(route('master.categories.store'),['name'=>'Konsol'])->assertUnprocessable()->assertJsonValidationErrors('name');
  $this->get(route('master.categories.show',$c))->assertOk(); $this->get(route('master.categories.edit',$c))->assertOk();
  $this->patch(route('master.categories.update',$c),['name'=>'Konsol','description'=>'Konsol permainan'])->assertRedirect();
  $this->assertSame('Konsol permainan',$c->fresh()->description);
  $this->delete(route('master.categories.destroy',$c))->assertRedirect(route('master.categories.index')); $this->assertModelMissing($c);
 }
 public function test_staff_reads_but_cannot_write_category_and_price_without_permission(): void {
  $staff=$this->account('staff'); $this->asAccount($staff);
  $c=ElectronicCategory::firstOrFail(); $s=ServiceType::firstOrFail();
  foreach(['categories'=>$c,'service-types'=>$s] as $resource=>$record) {
   $prefix='master.'.$resource; $this->get(route($prefix.'.index'))->assertOk(); $this->get(route($prefix.'.show',$record))->assertOk();
   $this->get(route($prefix.'.create'))->assertForbidden(); $this->get(route($prefix.'.edit',$record))->assertForbidden();
   $this->post(route($prefix.'.store'),[])->assertForbidden(); $this->patch(route($prefix.'.update',$record),[])->assertForbidden(); $this->delete(route($prefix.'.destroy',$record))->assertForbidden();
  }
  $staff->givePermissionTo('categories.manage'); $this->asAccount($staff->fresh());
  $this->post(route('master.categories.store'),['name'=>'Kategori berizin'])->assertRedirect();
  $this->assertDatabaseHas('electronic_categories',['name'=>'Kategori berizin']);
 }
 public function test_service_type_crud_price_validation_and_snapshot(): void {
  $this->asAccount($this->account('admin'));
  $this->get(route('master.service-types.index'))->assertOk(); $this->get(route('master.service-types.create'))->assertOk();
  $this->post(route('master.service-types.store'),$this->serviceData())->assertRedirect();
  $s=ServiceType::whereName('Uji fungsi')->firstOrFail(); $this->assertSame('75000.50',$s->price);
  $this->get(route('master.service-types.show',$s))->assertOk(); $this->get(route('master.service-types.edit',$s))->assertOk();
  foreach(['-1','1.234','1000000000000.00','1e5'] as $price) $this->patchJson(route('master.service-types.update',$s),$this->serviceData(['price'=>$price]))->assertUnprocessable()->assertJsonValidationErrors('price');
  $this->postJson(route('master.service-types.store'),$this->serviceData())->assertUnprocessable()->assertJsonValidationErrors('name');
  $this->patch(route('master.service-types.update',$s),$this->serviceData(['price'=>'80000','is_active'=>0]))->assertRedirect();
  $this->assertSame('80000.00',$s->fresh()->price); $this->assertFalse($s->fresh()->is_active);
  $this->delete(route('master.service-types.destroy',$s))->assertRedirect(route('master.service-types.index')); $this->assertModelMissing($s);
  $item=ServiceEstimateItem::whereNotNull('service_type_id')->firstOrFail(); $old=$item->unit_price; $used=ServiceType::findOrFail($item->service_type_id);
  $this->patch(route('master.service-types.update',$used),$this->serviceData(['name'=>$used->name,'price'=>'250000','is_active'=>0]))->assertRedirect();
  $this->assertSame($old,$item->fresh()->unit_price);
 }
 public function test_staff_device_crud_requires_valid_owner_and_category(): void {
  $this->asAccount($this->account('staff')); $owner=Customer::whereNull('user_id')->firstOrFail();
  $this->get(route('master.devices.index'))->assertOk(); $this->get(route('master.devices.create',['customer_id'=>$owner->id]))->assertOk();
  $this->postJson(route('master.devices.store'),$this->deviceData(['customer_id'=>999999,'category_id'=>999999]))->assertUnprocessable()->assertJsonValidationErrors(['customer_id','category_id']);
  $this->post(route('master.devices.store'),$this->deviceData(['customer_id'=>$owner->id]))->assertRedirect();
  $d=ElectronicDevice::whereSerialNumber('SN-TEST-100')->firstOrFail(); $this->assertTrue($d->customer->is($owner)); $this->assertTrue($owner->devices()->whereKey($d->id)->exists());
  $this->get(route('master.devices.show',$d))->assertOk(); $this->get(route('master.devices.edit',$d))->assertOk();
  $this->patch(route('master.devices.update',$d),$this->deviceData(['brand'=>'Dell']))->assertRedirect(); $this->assertSame('Dell',$d->fresh()->brand);
  $this->patchJson(route('master.devices.update',$d),$this->deviceData(['customer_id'=>$this->account('customer')->customer->id]))->assertUnprocessable()->assertJsonValidationErrors('customer_id');
  $this->assertEquals($owner->id,$d->fresh()->customer_id);
  $this->delete(route('master.devices.destroy',$d))->assertRedirect(route('master.devices.index')); $this->assertModelMissing($d);
 }
 public function test_customer_own_device_crud_and_server_side_owner(): void {
  $user=$this->account('customer'); $this->asAccount($user); $own=$user->customer;
  $this->get(route('master.devices.index'))->assertOk()->assertSee('DEMO-L001')->assertDontSee('DEMO-T001');
  $this->get(route('master.devices.create'))->assertOk();
  $this->post(route('master.devices.store'),$this->deviceData())->assertRedirect();
  $d=ElectronicDevice::whereSerialNumber('SN-TEST-100')->firstOrFail(); $this->assertSame($own->id,$d->customer_id);
  $this->get(route('master.devices.show',$d))->assertOk(); $this->get(route('master.devices.edit',$d))->assertOk();
  $this->patch(route('master.devices.update',$d),$this->deviceData(['model'=>'ThinkPad X1']))->assertRedirect(); $this->assertSame('ThinkPad X1',$d->fresh()->model);
  $this->delete(route('master.devices.destroy',$d))->assertRedirect(); $this->assertModelMissing($d);
 }
 public function test_customer_cannot_read_modify_delete_or_filter_other_owner(): void {
  $this->asAccount($this->account('customer')); $other=ElectronicDevice::whereSerialNumber('DEMO-T001')->firstOrFail();
  foreach(['show','edit'] as $action) $this->get(route('master.devices.'.$action,$other))->assertForbidden();
  $this->patch(route('master.devices.update',$other),$this->deviceData())->assertForbidden(); $this->delete(route('master.devices.destroy',$other))->assertForbidden();
  $this->postJson(route('master.devices.store'),$this->deviceData(['customer_id'=>$other->customer_id]))->assertUnprocessable()->assertJsonValidationErrors('customer_id');
  $this->getJson(route('master.devices.index',['customer_id'=>$other->customer_id]))->assertUnprocessable()->assertJsonValidationErrors('customer_id');
  $this->getJson(route('master.devices.create',['customer_id'=>$other->customer_id]))->assertUnprocessable()->assertJsonValidationErrors('customer_id');
  $this->get(route('master.devices.index',['q'=>'DEMO-T001']))->assertOk()->assertViewHas('records',fn($rows)=>$rows->total()===0);
  $this->assertModelExists($other);
 }
 public function test_history_and_foreign_references_block_deletion(): void {
  $this->asAccount($this->account('admin'));
  $order=ServiceOrder::whereTicketNumber('SH-DEMO-001')->firstOrFail(); $d=$order->device; $c=$order->customer;
  $service=ServiceType::whereHas('estimateItems')->firstOrFail();
  foreach(['customers'=>$c,'devices'=>$d,'categories'=>$d->category,'service-types'=>$service] as $resource=>$record) {
   $this->deleteJson(route('master.'.$resource.'.destroy',$record))->assertUnprocessable()->assertJsonValidationErrors('delete'); $this->assertModelExists($record);
  }
  $this->assertModelExists($order);
 }
 public function test_registered_customer_without_history_still_cannot_be_deleted(): void {
  $c=Customer::factory()->create(); $this->asAccount($this->account('admin'))->deleteJson(route('master.customers.destroy',$c))->assertUnprocessable()->assertJsonValidationErrors('delete'); $this->assertModelExists($c);
 }
 public function test_customer_search_filter_sort_and_pagination(): void {
  foreach(range(1,12) as $n) Customer::factory()->create(['user_id'=>null,'name'=>sprintf('Uji %02d',$n)]);
  $this->asAccount($this->account('staff'));
  $params=['q'=>'Uji','type'=>'walkin','sort'=>'name','direction'=>'desc','per_page'=>10];
  $this->get(route('master.customers.index',$params))->assertOk()->assertViewHas('records',fn($rows)=>$rows->total()===12 && $rows->count()===10 && $rows->first()->name==='Uji 12' && str_contains($rows->nextPageUrl(),'type=walkin'));
  $this->get(route('master.customers.index',$params+['page'=>2]))->assertOk()->assertViewHas('records',fn($rows)=>$rows->count()===2 && $rows->first()->name==='Uji 02');
  $this->get(route('master.customers.index',['type'=>'registered']))->assertOk()->assertViewHas('records',fn($rows)=>$rows->total()===1);
 }
 public function test_other_resource_filters_and_aggregates(): void {
  $this->asAccount($this->account('admin'));
  $unused=ElectronicCategory::create(['name'=>'Audio']);
  $this->get(route('master.categories.index',['usage'=>'unused','q'=>'Audio']))->assertOk()->assertViewHas('records',fn($r)=>$r->total()===1 && $r->first()->is($unused) && $r->first()->devices_count===0);
  $d=ElectronicDevice::whereSerialNumber('DEMO-L001')->firstOrFail();
  $this->get(route('master.devices.index',['category_id'=>$d->category_id,'customer_id'=>$d->customer_id,'q'=>'ASUS']))->assertOk()->assertViewHas('records',fn($r)=>$r->total()===1 && $r->first()->is($d) && $r->first()->relationLoaded('category') && $r->first()->relationLoaded('customer'));
  $s=ServiceType::factory()->create(['name'=>'Layanan nonaktif','is_active'=>false]);
  $this->get(route('master.service-types.index',['active'=>0,'sort'=>'price','direction'=>'desc']))->assertOk()->assertViewHas('records',fn($r)=>$r->total()===1 && $r->first()->is($s));
 }
 public function test_invalid_sort_page_filter_and_xss_escaping(): void {
  $this->asAccount($this->account('admin'));
  $this->getJson(route('master.customers.index',['sort'=>'name; DROP TABLE users','per_page'=>1000,'type'=>'bad','page'=>0]))->assertUnprocessable()->assertJsonValidationErrors(['sort','per_page','type','page']);
  $c=Customer::create($this->customerData(['name'=>'<script>alert(123)</script>']));
  $this->get(route('master.customers.show',$c))->assertOk()->assertSee('<script>alert(123)</script>')->assertDontSee('<script>alert(123)</script>',false);
 }
 public function test_guest_and_technician_cannot_access_master_resources(): void {
  $this->get(route('master.customers.index'))->assertRedirect(route('login'));
  $this->asAccount($this->account('technician'));
  foreach(['customers','categories','devices','service-types'] as $resource) $this->get(route('master.'.$resource.'.index'))->assertForbidden();
 }
 public function test_permission_revocation_blocks_resource_access_even_for_admin(): void {
  $admin=$this->account('admin'); $admin->roles->first()->revokePermissionTo('devices.view');
  $this->asAccount($admin->fresh())->get(route('master.devices.index'))->assertForbidden();
 }
 public function test_database_foreign_key_restricts_direct_delete_and_invalid_category(): void {
  $d=ElectronicDevice::whereSerialNumber('DEMO-L001')->firstOrFail();
  try { \Illuminate\Support\Facades\DB::transaction(fn()=>$d->delete()); $this->fail('Foreign key tidak melindungi histori.'); } catch(QueryException $e) { $this->assertModelExists($d); }
  $this->expectException(QueryException::class);
  \Illuminate\Support\Facades\DB::transaction(fn()=>ElectronicDevice::create($this->deviceData(['customer_id'=>$d->customer_id,'category_id'=>999999])));
 }
 public function test_technicians_are_managed_through_admin_users(): void {
  $this->asAccount($this->account('admin'))->get(route('admin.users.index',['role'=>'technician','sort'=>'name','direction'=>'desc']))->assertOk()->assertViewHas('users',fn($r)=>$r->total()===1 && $r->first()->hasRole('technician'));
  $this->post(route('admin.users.store'),['name'=>'Teknisi baru','email'=>'teknisi2@example.test','role'=>'technician','password'=>'Password!123','password_confirmation'=>'Password!123'])->assertRedirect();
  $u=User::whereEmail('teknisi2@example.test')->firstOrFail(); $this->assertTrue($u->hasExactRoles(['technician']));
  $this->patch(route('admin.users.update',$u),['role'=>'technician','is_active'=>0])->assertRedirect(); $this->assertFalse($u->fresh()->is_active);
 }
}
