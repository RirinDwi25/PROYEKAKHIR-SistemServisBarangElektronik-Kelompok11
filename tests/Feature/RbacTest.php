<?php
namespace Tests\Feature;
use App\Models\{User,ServiceOrder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;
class RbacTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(); }
 private function account(string $role): User { return User::whereEmail($role.'@servicehub.test')->firstOrFail(); }
 public function test_every_role_has_own_dashboard_and_no_cross_role_access(): void {
  foreach(['admin','staff','technician','customer'] as $role) {
   $this->app['session']->flush(); $this->asAccount($this->account($role)); $this->get(route('dashboard'))->assertRedirect(route($role.'.dashboard')); $this->get(route($role.'.dashboard'))->assertOk();
   foreach(['admin','staff','technician','customer'] as $other) if($other!==$role) $this->get(route($other.'.dashboard'))->assertForbidden();
   if($role!=='admin') $this->get(route('admin.users.index'))->assertForbidden();
  }
 }
 public function test_customer_and_technician_dashboard_is_scoped(): void {
  $customer=$this->account('customer'); $tech=$this->account('technician');
  $this->asAccount($customer)->get(route('customer.dashboard'))->assertOk()->assertSee('SH-DEMO-001')->assertSee('SH-DEMO-003')->assertDontSee('SH-DEMO-002');
  $this->app['session']->flush(); $this->asAccount($tech)->get(route('technician.dashboard'))->assertOk()->assertSee('SH-DEMO-002')->assertDontSee('SH-DEMO-003');
  $other=ServiceOrder::where('ticket_number','SH-DEMO-002')->firstOrFail(); $this->assertFalse(Gate::forUser($customer)->allows('view',$other));
 }
 public function test_staff_cannot_create_or_change_users_even_by_direct_request(): void {
  $this->asAccount($this->account('staff'))->post(route('admin.users.store'),['role'=>'admin'])->assertForbidden();
  $this->patch(route('admin.users.update',$this->account('customer')),['role'=>'admin','is_active'=>true])->assertForbidden();
 }
 public function test_admin_can_create_and_change_internal_user_access(): void {
  $admin=$this->account('admin'); $this->asAccount($admin);
  $this->get(route('admin.users.index'))->assertOk(); $this->get(route('admin.users.create'))->assertOk();
  $this->post(route('admin.users.store'),['name'=>'Staff Baru','email'=>'staff2@example.test','role'=>'staff','password'=>'Password!123','password_confirmation'=>'Password!123'])->assertRedirect(route('admin.users.index'));
  $user=User::whereEmail('staff2@example.test')->firstOrFail(); $this->assertTrue($user->hasRole('staff'));
  $this->get(route('admin.users.edit',$user))->assertOk();
  $this->patch(route('admin.users.update',$user),['role'=>'technician','is_active'=>false])->assertRedirect(route('admin.users.index'));
  $this->assertTrue($user->fresh()->hasExactRoles(['technician'])); $this->assertFalse($user->fresh()->is_active);
  $this->patch(route('admin.users.update',$user),['is_active'=>true])->assertRedirect(route('admin.users.index')); $this->assertTrue($user->fresh()->is_active);
 }
 public function test_admin_cannot_change_self_or_promote_customer(): void {
  $admin=$this->account('admin'); $customer=$this->account('customer'); $this->asAccount($admin);
  $this->patch(route('admin.users.update',$admin),['role'=>'staff','is_active'=>false])->assertForbidden();
  $this->patch(route('admin.users.update',$customer),['role'=>'admin','is_active'=>true])->assertSessionHasErrors('role');
  $this->assertTrue($admin->fresh()->is_active); $this->assertTrue($customer->fresh()->hasExactRoles(['customer']));
 }
 public function test_permission_is_required_even_if_role_matches(): void {
  $admin=$this->account('admin'); $admin->roles->first()->revokePermissionTo('users.manage');
  $this->asAccount($admin->fresh())->get(route('admin.users.index'))->assertForbidden();
 }
 public function test_demo_seeder_is_repeatable_and_preserves_changed_role(): void {
  $admin=$this->account('admin'); $staff=$this->account('staff'); $this->asAccount($admin)->patch(route('admin.users.update',$staff),['role'=>'technician','is_active'=>false])->assertRedirect(route('admin.users.index'));
  $this->seed(); $this->assertDatabaseCount('users',4); $this->assertDatabaseCount('customers',2); $this->assertTrue($staff->fresh()->hasExactRoles(['technician'])); $this->assertFalse($staff->fresh()->is_active);
 }
}
