<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class CustomerFactory extends Factory
{
    protected $model = Customer::class;
    public function definition(): array { return ['name' => fake()->name(), 'phone' => fake()->numerify('08##########'), 'email' => fake()->unique()->safeEmail(), 'address' => fake()->address()]; }
}
