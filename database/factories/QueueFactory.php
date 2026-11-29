<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class QueueFactory extends Factory
{
    protected $model = Queue::class;
    public function definition(): array { return ['queue_number' => fake()->unique()->numberBetween(1, 999999), 'queue_date' => now()->timezone('Asia/Jakarta')->toDateString(), 'customer_id' => Customer::factory(), 'source' => 'walk_in', 'status' => 'waiting', 'checked_in_at' => now()]; }
}
