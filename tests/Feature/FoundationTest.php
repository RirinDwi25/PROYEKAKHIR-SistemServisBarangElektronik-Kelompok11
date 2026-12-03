<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User,Customer,ElectronicCategory,ElectronicDevice,ServiceOrder,SparePart,Payment};
use Illuminate\Database\QueryException;
class FoundationTest extends TestCase {
 use RefreshDatabase;
 public function test_named_routes_and_middleware(): void {
  $this->withoutVite(); $this->seed();
  $this->get(route('public.home'))->assertOk()->assertSee('Laptop')->assertHeader('X-Content-Type-Options','nosniff');
  $this->get(route('public.about'))->assertOk()->assertSee('Tentang ServiceHub');
  $this->get('/up')->assertOk();
 }
 public function test_demo_relations_and_scopes(): void {
  $this->seed(); $this->seed();
  $this->assertDatabaseCount('service_orders',3);
  $order=ServiceOrder::withDetails()->where('ticket_number','SH-DEMO-001')->firstOrFail();
  $this->assertTrue($order->relationLoaded('customer'));
  $this->assertTrue($order->device->relationLoaded('category'));
  $this->assertTrue($order->customer->user->customer->is($order->customer));
  $this->assertTrue($order->customer->devices->contains($order->device));
  $this->assertEquals(1,$order->spareParts->first()->pivot->quantity);
  $this->assertEquals('190000.00',$order->payment->amount);
  $this->assertEquals(2,ServiceOrder::active()->count());
  $this->assertEquals(1,SparePart::lowStock()->count());
  $this->assertEquals(1,Payment::paid()->count());
  $this->assertEquals(8,$order->statusHistories()->count());
 }
 public function test_factory_keeps_device_owner_consistent(): void {
  $order=ServiceOrder::factory()->create();
  $this->assertSame($order->device->customer_id,$order->customer_id);
 }
 public function test_database_rejects_wrong_device_owner(): void {
  $device=ElectronicDevice::factory()->create(); $other=Customer::factory()->create();
  $this->expectException(QueryException::class);
  ServiceOrder::factory()->create(['device_id'=>$device->id,'customer_id'=>$other->id]);
 }
 public function test_unique_ticket_constraint(): void {
  $order=ServiceOrder::factory()->create();
  $this->expectException(QueryException::class);
  ServiceOrder::factory()->create(['ticket_number'=>$order->ticket_number]);
 }
}
