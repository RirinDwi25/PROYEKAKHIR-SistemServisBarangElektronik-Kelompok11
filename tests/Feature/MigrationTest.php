<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Support\Facades\Schema;
class MigrationTest extends TestCase {
 #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
 #[\PHPUnit\Framework\Attributes\PreserveGlobalState(false)]
 public function test_migrate_rollback_and_migrate_again(): void {
  $this->artisan('migrate:fresh',['--force'=>true])->assertExitCode(0);
  $this->assertTrue(Schema::hasTable('payments'));
  $this->assertTrue(Schema::hasTable('roles'));
  $this->assertTrue(Schema::hasTable('model_has_roles'));
  $this->assertTrue(Schema::hasTable('payment_proofs'));
  $this->assertTrue(Schema::hasTable('personal_access_tokens'));
  $this->assertTrue(Schema::hasColumn('service_spare_parts','returned_at'));
  $this->artisan('migrate:rollback',['--force'=>true])->assertExitCode(0);
  $this->assertFalse(Schema::hasTable('payments'));
  $this->assertFalse(Schema::hasTable('users'));
  $this->assertFalse(Schema::hasTable('roles'));
  $this->artisan('migrate',['--force'=>true])->assertExitCode(0);
  $this->assertTrue(Schema::hasTable('service_orders'));
 }
}
