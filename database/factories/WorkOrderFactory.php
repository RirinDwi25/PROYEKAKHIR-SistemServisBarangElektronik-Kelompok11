<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class WorkOrderFactory extends Factory
{
    protected $model = WorkOrder::class;
    public function definition(): array { return ['service_code' => 'SRV-'.Str::ulid(), 'device_id' => Device::factory(), 'created_by' => User::factory(), 'complaint' => 'Tidak menyala', 'received_at' => now(), 'tracking_pin_hash' => Hash::make(Str::random(12))]; }
}
