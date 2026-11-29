<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DeviceFactory extends Factory
{
    protected $model = Device::class;
    public function definition(): array { return ['customer_id' => Customer::factory(), 'device_category_id' => DeviceCategory::factory(), 'name' => 'Laptop', 'brand' => 'Demo', 'model' => 'A1']; }
}
