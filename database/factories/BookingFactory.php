<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class BookingFactory extends Factory
{
    protected $model = Booking::class;
    public function definition(): array { return ['booking_code' => 'BKG-'.Str::ulid(), 'device_id' => Device::factory(), 'customer_id' => fn(array $a) => Device::findOrFail($a['device_id'])->customer_id, 'complaint' => 'Tidak menyala', 'scheduled_at' => now()->addDay()->startOfHour(), 'status' => 'pending']; }
}
