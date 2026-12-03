<?php
namespace Tests\Feature;
use App\Models\{User,ServiceOrder,Payment};
use App\Http\Controllers\ReportController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class DashboardReportTest extends TestCase {
 use RefreshDatabase;
 protected function setUp():void {parent::setUp();$this->withoutVite();$this->seed();}
 private function asRole(string $role): self {$this->app['session']->flush();return $this->asAccount(User::whereEmail($role.'@servicehub.test')->firstOrFail());}
 public function test_admin_dashboard_aggregates_real_data_and_charts():void {
  $r=$this->asRole('admin')->get(route('admin.dashboard'))->assertOk();$stats=$r->viewData('stats');$this->assertEquals(ServiceOrder::count(),$stats['Total transaksi']);$this->assertEquals(Payment::paid()->sum('amount'),$stats['Total pendapatan (Rp)']);$this->assertCount(3,$r->viewData('charts'));$r->assertSee('data-chart',false);
 }
 public function test_dashboard_role_scopes():void {
  $this->asRole('staff')->get(route('staff.dashboard'))->assertOk()->assertSee('Pembayaran belum lunas');
  $this->asRole('technician')->get(route('technician.dashboard'))->assertOk()->assertSee('Papan pekerjaan saya')->assertDontSee('SH-DEMO-003');
  $this->asRole('customer')->get(route('customer.dashboard'))->assertOk()->assertSee('SH-DEMO-001')->assertDontSee('SH-DEMO-002');
 }
 public function test_all_report_types_and_print():void {
  $this->asRole('admin');foreach(['transactions','revenue','inventory','usage','technicians'] as $type){$r=$this->get(route('reports.index',['type'=>$type]))->assertOk();$this->assertNotEmpty($r->viewData('summary'));$this->get(route('reports.index',['type'=>$type,'format'=>'print']))->assertOk()->assertSee('Cetak laporan');}
 }
 public function test_period_status_and_revenue_excludes_unpaid():void {
  $this->asRole('admin');$r=$this->get(route('reports.index',['type'=>'transactions','status'=>'pending']))->assertOk()->assertSee('SH-DEMO-003')->assertDontSee('SH-DEMO-001');
  $r=$this->get(route('reports.index',['type'=>'revenue']))->assertOk();$this->assertEquals(190000,$r->viewData('summary')['Pendapatan (Rp)']);
  $this->get(route('reports.index',['type'=>'revenue','from'=>'2000-01-01','to'=>'2000-01-02']))->assertOk()->assertSee('Tidak ada data');
  $this->getJson(route('reports.index',['type'=>'revenue','status'=>'garbage']))->assertUnprocessable();
 }
 public function test_export_csv_and_formula_injection_guard():void {
  $r=$this->asRole('admin')->get(route('reports.index',['type'=>'revenue','format'=>'csv']))->assertOk()->assertDownload();$this->assertStringContainsString('INV-DEMO-001',$r->streamedContent());
  foreach(['=1+1','+1','-2','@SUM(A1)','  =1',"\tword"] as $bad)$this->assertSame("'".$bad,ReportController::safeCell($bad));$this->assertSame('190000.00',ReportController::safeCell('190000.00'));
 }
 public function test_reports_admin_only_including_csv():void {foreach(['staff','technician','customer'] as $role)$this->asRole($role)->get(route('reports.index',['format'=>'csv']))->assertForbidden();}
}
