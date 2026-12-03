<?php
namespace Tests\Feature;
use App\Models\{User,ElectronicDevice,ElectronicCategory,ServiceOrder,SparePart,PaymentProof};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\{Auth,Gate};
use Illuminate\Support\Str;
use Tests\TestCase;
class SecurityAuditTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void {parent::setUp();$this->withoutVite();$this->seed();}
 private function account(string $role): User {return User::whereEmail($role.'@servicehub.test')->firstOrFail();}
 private function api(string $method,string $path,array $data=[],?string $token=null) {
  Auth::forgetGuards();Auth::shouldUse('web');
  return $this->json($method,'/api/v1/'.$path,$data,$token?['Authorization'=>'Bearer '.$token]:[]);
 }
 private function token(User $user): string {return $user->createToken('security-audit',['servicehub:api'])->plainTextToken;}
 private function deviceData(array $data=[]): array {return array_replace(['brand'=>'Security test','model'=>'Device','category_id'=>ElectronicCategory::firstOrFail()->id],$data);}
 private function foreignOrder(): ServiceOrder {return ServiceOrder::whereTicketNumber('SH-DEMO-002')->firstOrFail();}
 private function ownOrder(): ServiceOrder {return ServiceOrder::whereTicketNumber('SH-DEMO-001')->firstOrFail();}
 public function test_stored_xss_rendered_as_text_in_blade(): void {
  $payload='<script>alert("audit-only")</script>';
  $this->asAccount($this->account('customer'))->postJson(route('master.devices.store'),$this->deviceData(['brand'=>$payload]))->assertRedirect();
  $device=ElectronicDevice::where('brand',$payload)->firstOrFail();
  $this->get(route('master.devices.show',$device))->assertOk()->assertSee($payload)->assertDontSee($payload,false);
 }
 public function test_sql_binding_and_sort_allowlist(): void {
  $u=$this->account('customer');$token=$this->token($u);$payload="' OR '1'='1";
  $this->api('GET','devices?'.http_build_query(['q'=>$payload]),[],$token)->assertOk()->assertJsonPath('meta.total',0);
  $this->api('GET','devices?'.http_build_query(['sort'=>$payload]),[],$token)->assertUnprocessable()->assertJsonValidationErrors('sort');
  $query=ElectronicDevice::where('brand',$payload);
  $this->assertContains($payload,$query->getBindings()); $this->assertStringNotContainsString($payload,$query->toSql());
  $this->assertSame([],\Illuminate\Support\Facades\DB::select('select id from electronic_devices where brand = ?',[$payload]));
  $this->assertSame(3,ElectronicDevice::count());
 }
 public function test_actual_web_csrf_middleware_without_phpunit_bypass(): void {
  // Override only the framework's test bypass, in the testing container, never in application routes.
  $this->app->instance(PreventRequestForgery::class,new class($this->app,$this->app['encrypter']) extends PreventRequestForgery {
   protected function runningUnitTests() {return false;}
  });
  $token=Str::random(40);$this->asAccount($this->account('customer'))->withSession(['_token'=>$token]);
  $this->postJson(route('master.devices.store'),$this->deviceData())->assertStatus(419);
  $this->assertDatabaseMissing('electronic_devices',['brand'=>'Security test']);
  $this->postJson(route('master.devices.store'),$this->deviceData(),['X-CSRF-TOKEN'=>$token])->assertRedirect();
  $this->assertDatabaseHas('electronic_devices',['brand'=>'Security test']);
 }
 public function test_stateful_api_requires_explicit_csrf_even_with_session(): void {
  $token=Str::random(40);$this->asAccount($this->account('customer'),'web')->withSession(['_token'=>$token]);
  $headers=['Referer'=>'http://127.0.0.1:8000/klien'];
  $this->postJson('/api/v1/devices',$this->deviceData(),$headers)->assertStatus(419);
  $this->assertDatabaseMissing('electronic_devices',['brand'=>'Security test']);
  $this->postJson('/api/v1/devices',$this->deviceData(),$headers+['X-CSRF-TOKEN'=>$token])->assertCreated();
 }
 public function test_bearer_api_write_does_not_need_csrf(): void {
  $this->api('POST','devices',$this->deviceData(),$this->token($this->account('customer')))->assertCreated();
 }
 public function test_idor_web_and_bola_api_no_foreign_order_or_device(): void {
  $u=$this->account('customer');$o=$this->foreignOrder();$device=$o->device;$this->asAccount($u);
  $this->get(route('orders.show',$o))->assertForbidden();
  $this->get(route('master.devices.edit',$device))->assertForbidden();
  $this->deleteJson(route('master.devices.destroy',$device))->assertForbidden();
  $this->get(route('payments.invoice',$o))->assertForbidden();
  $token=$this->token($u);
  $this->api('GET','service-orders/'.$o->id,[],$token)->assertForbidden();
  $this->api('GET','service-orders/'.$o->id.'/timeline',[],$token)->assertForbidden();
  $this->api('DELETE','devices/'.$device->id,[],$token)->assertForbidden();
  $this->assertModelExists($device);
 }
 public function test_bfla_denied_even_when_customer_or_staff_send_admin_fields(): void {
  $customer=$this->account('customer');$staff=$this->account('staff');
  $this->asAccount($customer)->get(route('admin.dashboard'))->assertForbidden();
  $this->postJson(route('admin.users.store'),['role'=>'admin'])->assertForbidden();
  $this->asAccount($staff)->patchJson(route('admin.users.update',$staff),['role'=>'admin','is_active'=>true])->assertForbidden();
  $this->get(route('reports.index',['format'=>'csv']))->assertForbidden();
  $this->assertTrue($staff->fresh()->hasExactRoles(['staff']));
 }
 public function test_technician_cannot_manage_unassigned_work_web_or_api(): void {
  $other=User::factory()->create(['is_active'=>true]);$other->assignRole('technician');$o=$this->foreignOrder();
  $this->asAccount($other)->postJson(route('orders.diagnose',$o),['diagnosis'=>'Unauthorized'])->assertForbidden();
  $this->api('PATCH','service-orders/'.$o->id.'/status',['action'=>'progress','notes'=>'Unauthorized'],$this->token($other))->assertForbidden();
  $this->assertDatabaseMissing('service_diagnostics',['diagnosis'=>'Unauthorized']);
 }
 public function test_mass_assignment_and_state_stock_amount_are_protected(): void {
  $customer=$this->account('customer');$o=$this->ownOrder();$part=SparePart::firstOrFail();$stock=$part->stock;$amount=$o->payment->amount;
  $this->asAccount($customer)->postJson(route('payments.submit',$o),['revision'=>0,'method'=>'cash','amount'=>1,'status'=>'paid'])->assertUnprocessable();
  $this->assertSame($amount,$o->payment()->firstOrFail()->amount);
  $this->patchJson(route('profile.update'),['name'=>$customer->name,'email'=>$customer->email,'phone'=>$customer->customer->phone,'role'=>'admin','is_active'=>false])->assertRedirect();
  $this->assertTrue($customer->fresh()->hasExactRoles(['customer']));$this->assertTrue($customer->fresh()->is_active);
  $this->api('POST','devices',$this->deviceData(['customer_id'=>$this->foreignOrder()->customer_id]),$this->token($customer))->assertUnprocessable();
  $this->asAccount($this->account('admin'),'web')->putJson(route('inventory.parts.update',$part),['code'=>$part->code,'name'=>$part->name,'purchase_price'=>$part->purchase_price,'selling_price'=>$part->selling_price,'minimum_stock'=>$part->minimum_stock,'is_active'=>true,'stock'=>999])->assertUnprocessable();
  $this->assertSame($stock,$part->fresh()->stock);
  $this->api('PATCH','service-orders/'.$o->id.'/status',['action'=>'receive','status'=>'delivered'],$this->token($this->account('staff')))->assertUnprocessable();
  $this->assertSame('delivered',$o->fresh()->status);
 }
 public function test_inactive_and_multiple_role_accounts_fail_closed(): void {
  $u=$this->account('staff');$token=$this->token($u);$u->update(['is_active'=>false]);
  $this->api('GET','me',[],$token)->assertForbidden();
  $this->asAccount($u->fresh(),'web')->get(route('staff.dashboard'))->assertRedirect(route('login'));
  $customer=$this->account('customer');$customer->assignRole('admin');$token=$this->token($customer);
  $this->api('GET','dashboard/stats',[],$token)->assertForbidden();
  $this->assertFalse(Gate::forUser($customer->fresh())->allows('viewAny',ServiceOrder::class));
 }
 public function test_private_proof_cannot_be_read_by_other_owner_or_guest(): void {
  $order=$this->ownOrder();$p=$order->payment;$bytes='private audit fixture';$id=(string)Str::uuid();
  $proof=PaymentProof::create(['id'=>$id,'payment_id'=>$p->id,'uploaded_by'=>$this->account('customer')->id,'mime'=>'application/pdf','size'=>strlen($bytes),'sha256'=>hash('sha256',$bytes),'content_base64'=>base64_encode($bytes)]);$p->update(['proof_path'=>$id]);
  $path=route('payments.proof',[$order,$id]);$this->get($path)->assertRedirect(route('login'));
  $foreign=User::factory()->create(['is_active'=>true]);$foreign->assignRole('customer');$this->asAccount($foreign)->get($path)->assertForbidden();
  $this->asAccount($this->account('technician'))->get($path)->assertForbidden();
  $this->asAccount($this->account('customer'))->get($path)->assertOk()->assertHeader('Content-Type','application/octet-stream')->assertSee($bytes,false);
  $this->assertArrayNotHasKey('content_base64',$proof->toArray());
 }
 public function test_sensitive_fields_hidden_and_errors_not_cached(): void {
  $user=$this->account('customer');$token=$this->token($user);
  $this->assertArrayNotHasKey('password',$user->toArray());$this->assertArrayNotHasKey('remember_token',$user->toArray());
  $this->api('GET','me',[],$token)->assertOk()->assertJsonMissingPath('data.password')->assertJsonMissingPath('data.remember_token')->assertJsonMissingPath('token')->assertHeader('X-Content-Type-Options','nosniff');
  $res=$this->api('GET','me');$res->assertUnauthorized()->assertHeader('X-Frame-Options','DENY');$this->assertStringContainsString('no-store',$res->headers->get('Cache-Control'));
  $this->get('/.env')->assertNotFound();
  $this->getJson('/api/v1/me?token=do-not-reflect-this')->assertStatus(400)->assertDontSee('do-not-reflect-this');
 }
 public function test_demo_accounts_blocked_in_production_and_debug_policy(): void {
  $u=$this->account('admin');$token=$this->token($u);config(['app.env'=>'production','app.debug'=>false]);
  $this->api('GET','me',[],$token)->assertForbidden();
  $this->api('POST','login',['email'=>$u->email,'password'=>'ServiceHubDemo!2026'])->assertUnauthorized();
  $res=$this->get('/nonexistent-audit-route');$res->assertNotFound()->assertHeader('Content-Security-Policy');
  $this->assertStringNotContainsString(base_path(),$res->getContent());
  $request=\Illuminate\Http\Request::create('/api/v1/nonexistent-audit-route'); $request->headers->set('Accept','application/json');
  $error=$this->app[\Illuminate\Contracts\Debug\ExceptionHandler::class]->render($request,new \RuntimeException('private-test-marker'));
  $this->assertSame(500,$error->getStatusCode()); $this->assertStringNotContainsString('private-test-marker',$error->getContent());
 }
 public function test_login_rate_limit_and_token_ability(): void {
  $body=['email'=>$this->account('customer')->email,'password'=>'incorrect'];
  for($i=0;$i<5;$i++) $this->api('POST','login',$body)->assertUnauthorized();
  $this->api('POST','login',$body)->assertStatus(429);
  $token=$this->account('staff')->createToken('limited',['unrelated'])->plainTextToken;
  $this->api('GET','me',[],$token)->assertForbidden();
 }
}
