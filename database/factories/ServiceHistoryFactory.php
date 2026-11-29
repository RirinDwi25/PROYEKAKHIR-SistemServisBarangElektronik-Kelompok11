<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class ServiceHistoryFactory extends Factory
{
    protected $model = ServiceHistory::class;
    public function definition(): array { return ['work_order_id' => WorkOrder::factory(), 'user_id' => User::factory(), 'new_status' => 'pending']; }
}
