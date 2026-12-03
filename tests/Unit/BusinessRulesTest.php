<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use App\Enums\{ServiceStatus,StockMath};
use App\Services\BillMath;
use App\Support\SecurityConfiguration;
use Tests\Support\TestDatabaseGuard;
final class BusinessRulesTest extends TestCase {
 public function test_exact_bill(): void { $this->assertSame(['service_fee'=>'150000.15','spare_part_fee'=>'80000.50','amount'=>'230000.65'],BillMath::calculate([['unit_price'=>'150000.15','quantity'=>1]],[['unit_price'=>'40000.25','quantity'=>2]])); }
 public function test_bill_limit(): void { $this->expectException(\OverflowException::class); BillMath::add(BillMath::MAX,1); }
 public function test_bill_line_overflow(): void { $this->expectException(\InvalidArgumentException::class); BillMath::line('999999999999.99',2); }
 public function test_stock_moves_and_remaining(): void { $this->assertSame(8,StockMath::after(10,2,'out'));$this->assertSame(10,StockMath::after(8,2,'return'));$this->assertSame(0,StockMath::remaining(2,5)); }
 public function test_stock_negative_blocked(): void { $this->expectException(\DomainException::class); StockMath::after(1,2,'out'); }
 public function test_stock_overflow_blocked(): void { $this->expectException(\DomainException::class); StockMath::after(StockMath::MAX,1,'in'); }
 public function test_status_edges(): void { $this->assertTrue(ServiceStatus::Pending->allows(ServiceStatus::Received)); $this->assertFalse(ServiceStatus::Pending->allows(ServiceStatus::Delivered)); $this->assertTrue(ServiceStatus::InProgress->allows(ServiceStatus::AwaitingApproval));$this->assertFalse(ServiceStatus::Delivered->allows(ServiceStatus::Pending)); }
 public function test_test_database_guard_rejects_remote(): void { $this->expectException(\RuntimeException::class); TestDatabaseGuard::assertSafe('testing','pgsql',['driver'=>'pgsql','host'=>'db.example.test','database'=>'servicehub_test','username'=>'servicehub_test','search_path'=>'public']); }
 public function test_test_database_guard_allows_memory_only(): void { TestDatabaseGuard::assertSafe('testing','sqlite',['driver'=>'sqlite','database'=>':memory:','foreign_key_constraints'=>true]);$this->addToAssertionCount(1); }
 public function test_staging_is_not_exempt_from_security_check(): void { $issues=SecurityConfiguration::issues(['php'=>'8.4.27','env'=>'staging','debug'=>true,'url'=>'http://example.test','key'=>true,'secure'=>true,'http_only'=>true,'encrypt'=>true,'session'=>'database','cache'=>'database','db'=>'pgsql','db_user'=>'app','db_password'=>true,'ssl'=>'require']);$this->assertCount(2,$issues); }
}
