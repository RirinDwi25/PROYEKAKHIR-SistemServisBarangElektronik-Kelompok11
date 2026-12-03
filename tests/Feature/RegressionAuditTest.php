<?php
namespace Tests\Feature;
use App\Models\{User,ServiceOrder,ServiceType};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
final class RegressionAuditTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void {parent::setUp();$this->withoutVite();$this->seed();}
 private function account(string $role): User {return User::whereEmail($role.'@servicehub.test')->firstOrFail();}
 public function test_distinct_accounts_use_distinct_sessions_without_disabling_middleware(): void {
  $this->asAccount($this->account('admin'))->get(route('admin.dashboard'))->assertOk();
  $this->asAccount($this->account('customer'))->get(route('customer.dashboard'))->assertOk();
  $this->get(route('admin.dashboard'))->assertForbidden();
 }
 public function test_demo_usage_has_approved_price_reference_and_timeline_order(): void {
  $o=ServiceOrder::whereTicketNumber('SH-DEMO-001')->firstOrFail();$usage=$o->usages()->firstOrFail();
  $this->assertSame($usage->unit_price,$usage->estimateItem->unit_price);
  $this->assertTrue($o->created_at->lessThanOrEqualTo($o->received_at));
  $this->assertTrue($o->completed_at->lessThanOrEqualTo($o->delivered_at));
  $dates=$o->statusHistories()->orderBy('id')->get()->pluck('created_at')->map(fn($d)=>$d->timestamp)->all();$sorted=$dates;sort($sorted);$this->assertSame($sorted,$dates);
 }
 public function test_estimate_total_overflow_rolls_back(): void {
  $o=ServiceOrder::whereTicketNumber('SH-DEMO-002')->firstOrFail();$s=ServiceType::firstOrFail();$s->update(['price'=>'999999999999.99']);
  $this->asAccount($this->account('technician'))->postJson(route('orders.diagnose',$o),['diagnosis'=>'Uji batas'])->assertRedirect();
  $this->postJson(route('orders.estimate',$o),['expected_version'=>0,'items'=>[['selection'=>'service:'.$s->id,'quantity'=>2]]])->assertUnprocessable()->assertJsonValidationErrors('items');
  $this->assertSame('diagnosing',$o->fresh()->status);$this->assertSame(0,$o->estimates()->count());
 }
 public function test_reports_effective_period_when_only_end_supplied(): void {
  $this->asAccount($this->account('admin'))->get(route('reports.index',['to'=>now()->toDateString()]))->assertOk();
  $this->getJson(route('reports.index',['to'=>'2000-01-01']))->assertUnprocessable()->assertJsonValidationErrors('to');
 }
 public function test_staff_api_and_blade_unpaid_metric_agree_for_legacy_completed_order(): void {
  $o=ServiceOrder::whereTicketNumber('SH-DEMO-002')->firstOrFail();$o->update(['status'=>'completed','completed_at'=>now()]);
  $staff=$this->account('staff');$r=$this->asAccount($staff)->get(route('staff.dashboard'))->assertOk();$unpaid=$r->viewData('stats')['Pembayaran belum lunas'];
  $this->assertSame(1,$unpaid);
  \Illuminate\Support\Facades\Auth::forgetGuards();\Illuminate\Support\Facades\Auth::shouldUse('web');
  $token=$staff->createToken('audit',['servicehub:api'])->plainTextToken;
  $this->getJson('/api/v1/dashboard/stats',['Authorization'=>'Bearer '.$token])->assertOk()->assertJsonPath('data.stats.unpaid',$unpaid);
 }
 public function test_client_uses_relative_api_path(): void {
  $this->asAccount($this->account('customer'))->get('/klien')->assertOk()->assertSee('data-base="/api/v1"',false);
 }
 public function test_database_driver_matches_selected_test_configuration(): void {
  $this->assertSame(config('database.default'),DB::connection()->getDriverName());
  $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('personal_access_tokens'));
  $this->assertSame(3,ServiceOrder::count());
 }
}
