<?php
namespace Tests\Feature;
use App\Models\{ServiceOrder,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;
class SpaTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void {parent::setUp(); $this->withoutVite(); $this->seed();}
 private function account(string $role): User {return User::whereEmail($role.'@servicehub.test')->firstOrFail();}
 private function order(string $number): ServiceOrder {return ServiceOrder::whereTicketNumber($number)->firstOrFail();}
 public function test_guest_redirected_and_blade_login_retained(): void {
  $this->get(route('spa.monitor'))->assertRedirect(route('login'));
  $this->get(route('login'))->assertOk()->assertViewIs('auth.login');
 }
 public function test_monitoring_role_filters_and_inertia_props(): void {
  foreach(['admin','staff'] as $role) $this->asAccount($this->account($role))->get(route('spa.monitor',['q'=>'ASUS','status'=>'delivered','page'=>2]))->assertOk()->assertInertia(fn(Assert $p)=>$p->component('Monitoring')->where('auth.role',$role)->where('filters.q','ASUS')->where('filters.status','delivered')->where('filters.page',2)->missing('orders')->missing('auth.password')->etc());
 }
 public function test_spa_inertia_json_navigation(): void {
  $this->asAccount($this->account('customer'));
  $version=(new \App\Http\Middleware\HandleInertiaRequests)->version(request());
  $this->get(route('spa.tracking',['q'=>'Xiaomi']),['X-Inertia'=>'true','X-Inertia-Version'=>$version??''])->assertOk()->assertHeader('X-Inertia','true')->assertJsonPath('component','Tracking')->assertJsonPath('props.filters.q','Xiaomi')->assertJsonMissingPath('props.auth.password');
 }
 public function test_role_route_protection(): void {
  $this->asAccount($this->account('customer'))->get(route('spa.monitor'))->assertForbidden();
  $this->get(route('spa.kanban'))->assertForbidden();
  $this->asAccount($this->account('staff'))->get(route('spa.tracking'))->assertForbidden();
  $this->get(route('spa.kanban'))->assertForbidden();
 }
 public function test_technician_kanban_and_customer_tracking(): void {
  $this->asAccount($this->account('technician'))->get(route('spa.kanban'))->assertOk()->assertInertia(fn(Assert $p)=>$p->component('Kanban')->where('auth.role','technician')->etc());
  $this->asAccount($this->account('customer'))->get(route('spa.tracking'))->assertOk()->assertInertia(fn(Assert $p)=>$p->component('Tracking')->where('auth.role','customer')->etc());
 }
 public function test_detail_enforces_ownership_before_page_is_rendered(): void {
  $mine=$this->order('SH-DEMO-001'); $foreign=$this->order('SH-DEMO-002');
  $this->asAccount($this->account('customer'))->get(route('spa.detail',$mine))->assertOk()->assertInertia(fn(Assert $p)=>$p->component('OrderDetail')->where('orderId',$mine->id)->missing('order')->etc());
  $this->get(route('spa.detail',$foreign))->assertForbidden();
  $other=User::factory()->create(['is_active'=>true]); $other->assignRole('technician');
  $this->asAccount($other)->get(route('spa.detail',$foreign))->assertForbidden();
 }
 public function test_stateful_api_for_tracking_uses_existing_ownership(): void {
  $this->asAccount($this->account('customer'),'web');
  $headers=['Referer'=>'http://127.0.0.1:8000/'];
  $this->getJson('/api/v1/service-orders',$headers)->assertOk()->assertJsonPath('meta.total',2)->assertJsonPath('data.0.can_work',false);
  $this->getJson('/api/v1/service-orders/'.$this->order('SH-DEMO-001')->id,$headers)->assertOk()->assertJsonStructure(['data'=>['timeline']]);
  $this->getJson('/api/v1/service-orders/'.$this->order('SH-DEMO-002')->id,$headers)->assertForbidden();
 }
 public function test_kanban_status_action_is_verified_and_requires_csrf(): void {
  $order=$this->order('SH-DEMO-002');$order->update(['status'=>'received']);
  $this->asAccount($this->account('technician'),'web')->withSession(['_token'=>'test-csrf']);
  $url='/api/v1/service-orders/'.$order->id.'/status';$headers=['Referer'=>'http://127.0.0.1:8000/'];
  $this->patchJson($url,['action'=>'begin_diagnosis'],$headers)->assertStatus(419);
  $this->assertSame('received',$order->fresh()->status);
  $this->patchJson($url,['action'=>'begin_diagnosis'],$headers+['X-CSRF-TOKEN'=>'test-csrf'])->assertOk()->assertJsonPath('data.status','diagnosing')->assertJsonPath('data.can_work',true);
  $this->patchJson($url,['action'=>'complete','notes'=>'Invalid'],$headers+['X-CSRF-TOKEN'=>'test-csrf'])->assertUnprocessable();
  $this->assertSame('diagnosing',$order->fresh()->status);
 }
 public function test_inactive_user_cannot_open_spa(): void {
  $u=$this->account('customer'); $u->update(['is_active'=>false]);
  $this->asAccount($u)->get(route('spa.tracking'))->assertRedirect(route('login'));
 }
}
