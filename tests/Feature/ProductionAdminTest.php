<?php
namespace Tests\Feature;
use App\Models\User;
use App\Services\ProductionAdminService;
use Database\Seeders\{PermissionSeeder,RoleSeeder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
class ProductionAdminTest extends TestCase {
 use RefreshDatabase;
 private function roles(): void { $this->seed([PermissionSeeder::class,RoleSeeder::class]); }
 public function test_production_admin_is_hashed_and_has_single_admin_role(): void {
  $this->roles(); $password='Test-only-unique-2026!';
  $u=app(ProductionAdminService::class)->create('Production Admin','PRIVATE-ADMIN@example.test',$password,$password);
  $this->assertSame('private-admin@example.test',$u->email);
  $this->assertTrue(Hash::check($password,$u->password));
  $this->assertNotSame($password,$u->password);
  $this->assertSame(['admin'],$u->getRoleNames()->all());
 }
 public function test_existing_user_is_never_promoted_by_admin_bootstrap(): void {
  $this->roles(); $u=User::factory()->create(['email'=>'existing@example.test']); $u->assignRole('customer');
  try { app(ProductionAdminService::class)->create('New','EXISTING@example.test','Test-only-unique-2026!','Test-only-unique-2026!'); $this->fail('Expected duplicate rejection'); }
  catch(ValidationException $e) { $this->assertSame(['customer'],$u->fresh()->getRoleNames()->all()); }
 }
 public function test_demo_credentials_are_rejected(): void {
  $this->roles(); $this->expectException(ValidationException::class);
  app(ProductionAdminService::class)->create('Demo','admin@servicehub.test','Test-only-unique-2026!','Test-only-unique-2026!');
 }
 public function test_cli_refuses_nonproduction(): void {
  $this->artisan('servicehub:admin-create')->assertExitCode(1);
 }
}
