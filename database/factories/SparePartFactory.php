<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class SparePartFactory extends Factory
{
    protected $model = SparePart::class;
    public function definition(): array { return ['code' => 'SP-'.Str::ulid(), 'name' => fake()->words(2, true), 'purchase_price' => 10000, 'selling_price' => 15000, 'stock' => 0, 'minimum_stock' => 2]; }
}
