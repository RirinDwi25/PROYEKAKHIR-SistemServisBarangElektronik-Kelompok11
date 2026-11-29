<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class WarrantyFactory extends Factory
{
    protected $model = Warranty::class;
    public function definition(): array { return ['work_order_id' => WorkOrder::factory()->state(['status' => 'delivered', 'delivered_at' => now()]), 'warranty_code' => 'WAR-'.Str::ulid(), 'duration_days' => 7, 'start_date' => now()->timezone('Asia/Jakarta')->toDateString(), 'end_date' => now()->timezone('Asia/Jakarta')->addDays(6)->toDateString(), 'terms' => 'Garansi contoh pengujian', 'created_by' => User::factory()]; }
}
