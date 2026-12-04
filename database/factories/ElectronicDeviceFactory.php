<?php

namespace Database\Factories;

use App\Models\{User, Customer, ElectronicCategory, ElectronicDevice, ServiceType, ServiceOrder, SparePart};
use Illuminate\Database\Eloquent\Factories\Factory;

class ElectronicDeviceFactory extends Factory
{
    protected $model = ElectronicDevice::class;
    public function definition(): array
    {
        return ['customer_id' => Customer::factory(), 'category_id' => ElectronicCategory::factory(), 'brand' => 'ASUS', 'model' => 'VivoBook', 'serial_number' => fake()->unique()->bothify('SN-####-????')];
    }
}
