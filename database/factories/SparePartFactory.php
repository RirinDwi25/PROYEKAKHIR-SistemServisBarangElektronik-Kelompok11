<?php
namespace Database\Factories;
use App\Models\{User, Customer, ElectronicCategory, ElectronicDevice, ServiceType, ServiceOrder, SparePart};
use Illuminate\Database\Eloquent\Factories\Factory;
class SparePartFactory extends Factory {
 protected $model = SparePart::class;
 public function definition(): array { return ['code'=>fake()->unique()->bothify('SP-####-??'),'name'=>'Kapasitor elektronik','purchase_price'=>25000,'selling_price'=>40000,'stock'=>0,'minimum_stock'=>3,'is_active'=>true]; }
}
