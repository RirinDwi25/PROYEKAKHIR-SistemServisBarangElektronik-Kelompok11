<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DeviceCategoryFactory extends Factory
{
    protected $model = DeviceCategory::class;
    public function definition(): array { return ['name' => fake()->unique()->bothify('Kategori-####??'), 'description' => fake()->sentence()]; }
}
