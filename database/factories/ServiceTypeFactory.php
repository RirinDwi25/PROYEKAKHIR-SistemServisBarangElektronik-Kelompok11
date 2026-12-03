<?php
namespace Database\Factories;
use App\Models\{User, Customer, ElectronicCategory, ElectronicDevice, ServiceType, ServiceOrder, SparePart};
use Illuminate\Database\Eloquent\Factories\Factory;
class ServiceTypeFactory extends Factory {
 protected $model = ServiceType::class;
 public function definition(): array { return ['name'=>fake()->unique()->word(),'price'=>150000,'is_active'=>true]; }
}
