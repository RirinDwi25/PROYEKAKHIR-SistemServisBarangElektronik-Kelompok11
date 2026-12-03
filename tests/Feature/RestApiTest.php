<?php
namespace Tests\Feature;
use App\Models\{User,ElectronicDevice,ElectronicCategory,ServiceOrder,SparePart};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;
class RestApiTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(); }
 private function account($role): User { return User::whereEmail($role.'@servicehub.test')->firstOrFail(); }
 private function token($role): string { return $this->account($role)->createToken('test',['servicehub:api'],now()->addDay())->plainTextToken; }
 private function resetAuth(): void { Auth::forgetGuards(); Auth::shouldUse('web'); }
 private function callApi(string $method,string $path,array $body=[],?string $token=null) { $this->resetAuth(); return $this->json($method,'/api/v1/'.$path,$body,$token?['Authorization'=>'Bearer '.$token]:[]); }
 private function deviceBody(array $extra=[]): array { return array_replace(['brand'=>'Lenovo','model'=>'ThinkPad','category_id'=>ElectronicCategory::firstOrFail()->id,'serial_number'=>'API-TEST'],$extra); }
 public function test_login_real_bearer_and_revocation(): void {
  $res=$this->callApi('POST','login',['email'=>$this->account('customer')->email,'password'=>'ServiceHubDemo!2026','device_name'=>'Postman'])->assertOk()->assertJsonPath('token_type','Bearer'); $token=$res->json('token');
  $this->assertDatabaseCount('personal_access_tokens',1); $this->assertDatabaseMissing('personal_access_tokens',['token'=>$token]);
  $this->callApi('GET','me',[],$token)->assertOk()->assertJsonPath('data.roles.0','customer')->assertJsonMissingPath('data.password');
  $this->callApi('POST','logout',[],$token)->assertOk(); $this->assertDatabaseCount('personal_access_tokens',0); $this->callApi('GET','me',[],$token)->assertUnauthorized();
 }
 public function test_missing_and_invalid_token_json_even_without_accept(): void {
  $this->get('/api/v1/me')->assertUnauthorized()->assertJsonStructure(['message']); $this->callApi('GET','devices',[],'bad-token')->assertUnauthorized();
  $this->callApi('GET','missing')->assertNotFound()->assertJsonStructure(['message']);
 }
 public function test_invalid_login_and_throttle(): void {
  $this->callApi('POST','login')->assertUnprocessable()->assertJsonValidationErrors(['email','password']);
  $body=['email'=>$this->account('customer')->email,'password'=>'wrong-password'];
  for($i=0;$i<5;$i++) $this->callApi('POST','login',$body)->assertUnauthorized();
  $this->callApi('POST','login',$body)->assertStatus(429)->assertHeader('Retry-After');
 }
 public function test_expired_inactive_and_limited_token(): void {
  $user=$this->account('customer'); $expired=$user->createToken('old',['servicehub:api'],now()->subMinute())->plainTextToken; $this->callApi('GET','me',[],$expired)->assertUnauthorized();
  $limited=$user->createToken('limited',['other'])->plainTextToken; $this->callApi('GET','me',[],$limited)->assertForbidden();
  $token=$this->token('customer'); $user->update(['is_active'=>false]); $this->callApi('GET','me',[],$token)->assertForbidden(); $this->callApi('POST','login',['email'=>$user->email,'password'=>'ServiceHubDemo!2026'])->assertUnauthorized();
 }
 public function test_customer_crud_uses_own_owner_and_validated_fields(): void {
  $token=$this->token('customer'); $created=$this->callApi('POST','devices',$this->deviceBody(),$token)->assertCreated()->assertHeader('Location'); $id=$created->json('data.id');
  $this->assertEquals($this->account('customer')->customer->id,$created->json('data.customer_id'));
  $this->callApi('GET','devices/'.$id,[],$token)->assertOk()->assertJsonPath('data.brand','Lenovo');
  $this->callApi('PUT','devices/'.$id,$this->deviceBody(['brand'=>'Dell']),$token)->assertOk()->assertJsonPath('data.brand','Dell');
  $this->callApi('PATCH','devices/'.$id,['brand'=>'HP'],$token)->assertOk()->assertJsonPath('data.brand','HP');
  $this->callApi('DELETE','devices/'.$id,[],$token)->assertNoContent(); $this->callApi('GET','devices/'.$id,[],$token)->assertNotFound();
 }
 public function test_device_validation_and_ownership_and_history(): void {
  $token=$this->token('customer'); $foreign=ElectronicDevice::whereHas('customer',fn($q)=>$q->whereNull('user_id'))->firstOrFail(); $own=ElectronicDevice::where('serial_number','DEMO-L001')->firstOrFail();
  $this->callApi('GET','devices',[],$token)->assertOk()->assertJsonMissing(['id'=>$foreign->id,'serial_number'=>$foreign->serial_number])->assertJsonPath('meta.total',2);
  foreach(['GET','PUT','DELETE'] as $method) $this->callApi($method,'devices/'.$foreign->id,$method==='PUT'?$this->deviceBody():[],$token)->assertForbidden();
  $this->callApi('POST','devices',$this->deviceBody(['customer_id'=>$foreign->customer_id]),$token)->assertUnprocessable()->assertJsonValidationErrors('customer_id');
  $this->callApi('POST','devices',$this->deviceBody(['category_id'=>999999]),$token)->assertUnprocessable()->assertJsonValidationErrors('category_id');
  $this->callApi('DELETE','devices/'.$own->id,[],$token)->assertUnprocessable();
 }
 public function test_wrong_roles_and_catalog_privacy(): void {
  $tech=$this->token('technician'); $this->callApi('GET','devices',[],$tech)->assertForbidden(); $this->callApi('POST','devices',$this->deviceBody(),$tech)->assertForbidden();
  $customer=$this->token('customer'); $this->callApi('GET','categories',[],$customer)->assertOk(); $this->callApi('GET','spare-parts',[],$customer)->assertForbidden();
  $part=SparePart::firstOrFail(); $this->callApi('GET','spare-parts/'.$part->id,[],$this->token('staff'))->assertOk()->assertJsonMissingPath('data.purchase_price'); $this->callApi('GET','spare-parts/'.$part->id,[],$this->token('admin'))->assertOk()->assertJsonStructure(['data'=>['purchase_price']]);
 }
 public function test_service_orders_scope_and_status_actions(): void {
  $customer=$this->token('customer'); $foreign=ServiceOrder::whereTicketNumber('SH-DEMO-002')->firstOrFail(); $pending=ServiceOrder::whereTicketNumber('SH-DEMO-003')->firstOrFail();
  $this->callApi('GET','service-orders',[],$customer)->assertOk()->assertJsonPath('meta.total',2); $this->callApi('GET','service-orders/'.$foreign->id,[],$customer)->assertForbidden(); $this->callApi('GET','service-orders/'.$foreign->id.'/timeline',[],$customer)->assertForbidden();
  $this->callApi('PATCH','service-orders/'.$pending->id.'/status',['action'=>'receive'],$customer)->assertForbidden();
  $staff=$this->token('staff'); $this->callApi('PATCH','service-orders/'.$pending->id.'/status',['action'=>'receive','status'=>'delivered'],$staff)->assertUnprocessable();
  $this->callApi('PATCH','service-orders/'.$pending->id.'/status',['action'=>'receive'],$staff)->assertOk()->assertJsonPath('data.status','received');
  $this->assertDatabaseHas('service_status_histories',['service_order_id'=>$pending->id,'new_status'=>'received','changed_by'=>$this->account('staff')->id]);
  $this->callApi('PATCH','service-orders/'.$pending->id.'/status',['action'=>'receive'],$staff)->assertUnprocessable();
 }
 public function test_order_create_and_dashboard_scoped(): void {
  $token=$this->token('customer'); $id=$this->callApi('POST','devices',$this->deviceBody(),$token)->assertCreated()->json('data.id');
  $this->callApi('POST','service-orders',['device_id'=>$id,'complaint'=>'Tidak menyala'],$token)->assertCreated()->assertJsonPath('data.status','pending')->assertJsonStructure(['tracking_code'])->assertJsonMissingPath('data.tracking_token_hash');
  $this->callApi('GET','dashboard/stats',[],$token)->assertOk()->assertJsonPath('data.stats.total',3)->assertJsonMissingPath('data.stats.revenue');
  $this->callApi('GET','dashboard/stats',[],$this->token('admin'))->assertOk()->assertJsonStructure(['data'=>['stats'=>['revenue','by_status']]]);
 }
 public function test_session_client_page_and_same_origin_api(): void {
  $this->asAccount($this->account('customer'),'web'); $this->get('/klien')->assertOk()->assertSee('device-api');
  $this->getJson('/api/v1/devices',['Referer'=>'http://127.0.0.1:8000/klien'])->assertOk()->assertJsonPath('meta.total',2);
 }
 public function test_profile_update_validated_and_role_unchanged(): void {
  $u=$this->account('customer'); $token=$this->token('customer');
  $this->callApi('PATCH','me',['name'=>'Nama API','email'=>$u->email,'phone'=>'081234567890','address'=>'Surabaya','role'=>'admin'],$token)->assertOk()->assertJsonPath('data.name','Nama API')->assertJsonPath('data.roles.0','customer');
  $this->assertSame('Nama API',$u->fresh()->customer->name);
  $this->callApi('PATCH','me',['name'=>'','email'=>'bad'],$token)->assertUnprocessable();
 }
 public function test_account_deactivation_revokes_tokens(): void {
  $staff=$this->account('staff'); $token=$this->token('staff'); app(\App\Services\UserAccessService::class)->update($this->account('admin'),$staff,['is_active'=>false]);
  $this->assertSame(0,$staff->tokens()->count()); $this->callApi('GET','me',[],$token)->assertUnauthorized();
 }
}
