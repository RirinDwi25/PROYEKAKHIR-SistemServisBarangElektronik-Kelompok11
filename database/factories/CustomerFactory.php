<?php
namespace Database\Factories;
use App\Models\{User, Customer, ElectronicCategory, ElectronicDevice, ServiceType, ServiceOrder, SparePart};
use Illuminate\Database\Eloquent\Factories\Factory;
class CustomerFactory extends Factory {
 protected $model = Customer::class;
 public function definition(): array { return ['user_id'=>User::factory(),'name'=>fake()->name(),'phone'=>fake()->numerify('0812########'),'address'=>fake()->city()]; }
}
