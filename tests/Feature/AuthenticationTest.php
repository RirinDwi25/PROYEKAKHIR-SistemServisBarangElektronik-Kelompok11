<?php
namespace Tests\Feature;
use App\Models\{User,Customer};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class AuthenticationTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->withoutVite(); $this->seed(); }
 private function registration(array $extra=[]): array { return array_merge(['name'=>'Pelanggan Baru','email'=>'baru@example.test','phone'=>'081234567890','address'=>'Surabaya','password'=>'PasswordBaru!123','password_confirmation'=>'PasswordBaru!123'],$extra); }
 public function test_guests_can_view_auth_forms_and_cannot_view_dashboard(): void {
  $this->get(route('login'))->assertOk(); $this->get(route('register'))->assertOk(); $this->get(route('dashboard'))->assertRedirect(route('login'));
 }
 public function test_registration_creates_customer_and_ignores_privileged_fields(): void {
  $walkin=Customer::whereNull('user_id')->firstOrFail();
  $this->post(route('register.store'),$this->registration(['role'=>'admin','is_active'=>false,'customer_id'=>$walkin->id,'permissions'=>['users.manage']]))->assertRedirect(route('dashboard'));
  $user=User::whereEmail('baru@example.test')->firstOrFail();
  $this->assertAuthenticatedAs($user); $this->assertTrue($user->hasExactRoles(['customer'])); $this->assertTrue($user->is_active);
  $this->assertTrue(Hash::check('PasswordBaru!123',$user->password)); $this->assertSame('081234567890',$user->customer->phone);
  $this->assertNotSame($walkin->id,$user->customer->id); $this->assertNull($walkin->fresh()->user_id);
 }
 public function test_invalid_and_duplicate_registration_do_not_create_accounts(): void {
  $this->post(route('register.store'),$this->registration(['email'=>'customer@servicehub.test','phone'=>'x','password_confirmation'=>'bad']))->assertSessionHasErrors(['email','phone','password']);
  $this->assertDatabaseCount('users',4); $this->assertDatabaseCount('customers',2);
 }
 public function test_registration_rolls_back_if_role_is_missing(): void {
  \Spatie\Permission\Models\Role::findByName('customer','web')->delete();
  $this->withoutExceptionHandling();
  try { $this->post(route('register.store'),$this->registration()); $this->fail('Expected missing role.'); }
  catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $exception) { $this->assertDatabaseMissing('users',['email'=>'baru@example.test']); $this->assertDatabaseCount('customers',2); }
 }
 public function test_login_remember_and_logout(): void {
  $this->post(route('login.store'),['email'=>'admin@servicehub.test','password'=>'ServiceHubDemo!2026','remember'=>'1'])->assertRedirect(route('dashboard'));
  $user=User::whereEmail('admin@servicehub.test')->firstOrFail(); $this->assertAuthenticatedAs($user); $this->assertNotEmpty($user->remember_token);
  $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard')); $this->get(route('login'))->assertRedirect(route('dashboard'));
  $this->post(route('logout'))->assertRedirect(route('public.home')); $this->assertGuest();
 }
 public function test_inactive_user_cannot_login_and_existing_session_is_blocked(): void {
  $user=User::whereEmail('staff@servicehub.test')->firstOrFail(); $user->update(['is_active'=>false]);
  $this->post(route('login.store'),['email'=>$user->email,'password'=>'ServiceHubDemo!2026'])->assertSessionHasErrors('email'); $this->assertGuest();
  $this->asAccount($user)->get(route('staff.dashboard'))->assertRedirect(route('login')); $this->assertGuest();
 }
 public function test_five_failures_lock_login_even_with_correct_password(): void {
  for($i=0;$i<5;$i++) $this->post(route('login.store'),['email'=>'admin@servicehub.test','password'=>'wrong'])->assertSessionHasErrors('email');
  $this->post(route('login.store'),['email'=>'admin@servicehub.test','password'=>'ServiceHubDemo!2026'])->assertSessionHasErrors('email');
  $this->assertGuest();
 }
 public function test_customer_can_update_own_profile_but_not_role(): void {
  $user=User::whereEmail('customer@servicehub.test')->firstOrFail();
  $this->asAccount($user)->patch(route('profile.update'),['name'=>'Nadia Baru','email'=>$user->email,'phone'=>'081234567999','role'=>'admin','is_active'=>false])->assertSessionHasNoErrors();
  $this->assertSame('Nadia Baru',$user->fresh()->customer->name); $this->assertTrue($user->fresh()->hasExactRoles(['customer'])); $this->assertTrue($user->fresh()->is_active);
 }
 public function test_password_change_requires_current_password(): void {
  $user=User::whereEmail('customer@servicehub.test')->firstOrFail(); $this->asAccount($user);
  $data=['current_password'=>'bad','password'=>'NewPassword!123','password_confirmation'=>'NewPassword!123'];
  $this->put(route('password.update'),$data)->assertSessionHasErrors('current_password');
  $data['current_password']='ServiceHubDemo!2026'; $this->put(route('password.update'),$data)->assertSessionHasNoErrors();
  $this->assertTrue(Hash::check('NewPassword!123',$user->fresh()->password));
 }
}
