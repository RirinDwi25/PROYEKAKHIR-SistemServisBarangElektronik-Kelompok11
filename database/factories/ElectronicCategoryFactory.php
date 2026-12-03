<?php
namespace Database\Factories;
use App\Models\{User, Customer, ElectronicCategory, ElectronicDevice, ServiceType, ServiceOrder, SparePart};
use Illuminate\Database\Eloquent\Factories\Factory;
class ElectronicCategoryFactory extends Factory {
 protected $model = ElectronicCategory::class;
 public function definition(): array { return ['name'=>fake()->unique()->word(),'description'=>'Kategori perangkat elektronik']; }
}
