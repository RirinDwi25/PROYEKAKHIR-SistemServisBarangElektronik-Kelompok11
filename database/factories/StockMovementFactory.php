<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class StockMovementFactory extends Factory
{
    protected $model = StockMovement::class;
    public function definition(): array { return ['spare_part_id' => SparePart::factory()->state(['stock' => 1]), 'user_id' => User::factory(), 'movement_type' => 'in', 'quantity' => 1, 'stock_before' => 0, 'stock_after' => 1, 'operation_key' => (string) Str::uuid()]; }
}
