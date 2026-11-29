<?php
namespace Tests\Feature;
use App\Models\{Customer, Device, Booking, Queue, WorkOrder, Invoice, Payment, SparePart};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
class FoundationTest extends TestCase
{
    use RefreshDatabase;
    protected function beforeRefreshingDatabase(): void
    {
        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");
        if (!app()->environment('testing') || ($database !== ':memory:' && !str_ends_with((string) $database, '_test'))) {
            throw new \RuntimeException('Use an isolated database ending in _test (or SQLite :memory:).');
        }
    }
    public function test_schema_and_seed(): void
    {
        $this->seed(); $this->seed();
        foreach (['users','customers','device_categories','devices','bookings','queues','work_orders','service_histories','spare_parts','stock_movements','spare_part_usages','invoices','payments','warranties','warranty_claims','roles','permissions','model_has_roles','model_has_permissions','role_has_permissions','personal_access_tokens'] as $table) {
            $this->assertTrue(Schema::hasTable($table), $table);
        }
        $this->assertDatabaseCount('device_categories', 6);
        $this->assertDatabaseHas('customers', ['phone' => '080000000001']);
    }
    public function test_relations_and_scopes(): void
    {
        $customer = Customer::factory()->create();
        $device = Device::factory()->for($customer)->create();
        $booking = Booking::factory()->for($device)->for($customer)->create();
        $queue = Queue::factory()->for($customer)->for($booking)->create(['source' => 'online']);
        $order = WorkOrder::factory()->for($device)->for($queue)->create();
        $invoice = Invoice::factory()->for($order)->create();
        Payment::factory()->for($invoice)->create();
        $this->assertTrue($customer->devices()->first()->is($device));
        $this->assertTrue($booking->queue->workOrder->is($order));
        $this->assertSame(10000, $order->invoice->payments()->sum('amount') + 0);
        $this->assertTrue(Booking::active()->whereKey($booking)->exists());
        $this->assertTrue(WorkOrder::active()->whereKey($order)->exists());
        $part = SparePart::factory()->create();
        $this->assertTrue(SparePart::lowStock()->whereKey($part)->exists());
        $this->assertArrayNotHasKey('tracking_pin_hash', $order->toArray());
    }
    public function test_home(): void { $this->withoutVite(); $this->get('/')->assertOk()->assertSee('ServiceHub'); }
}
