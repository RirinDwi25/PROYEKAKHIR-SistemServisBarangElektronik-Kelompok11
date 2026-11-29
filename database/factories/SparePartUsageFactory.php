<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class SparePartUsageFactory extends Factory
{
    protected $model = SparePartUsage::class;
    public function definition(): array { return ['work_order_id' => WorkOrder::factory(), 'spare_part_id' => SparePart::factory(), 'quantity' => 1, 'unit_cost' => 10000, 'unit_price' => 15000, 'stock_movement_id' => fn(array $a) => StockMovement::factory()->create(['spare_part_id' => $a['spare_part_id'], 'work_order_id' => $a['work_order_id'], 'movement_type' => 'out', 'quantity' => $a['quantity'], 'stock_before' => $a['quantity'], 'stock_after' => 0])->id]; }
}
