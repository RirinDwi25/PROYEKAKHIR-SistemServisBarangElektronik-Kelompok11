<?php
namespace Database\Factories;
use App\Models\{User, Customer, ElectronicCategory, ElectronicDevice, ServiceType, ServiceOrder, SparePart};
use Illuminate\Database\Eloquent\Factories\Factory;
class ServiceOrderFactory extends Factory {
 protected $model = ServiceOrder::class;
 public function definition(): array { return ['ticket_number'=>fake()->unique()->bothify('SH-####-????'),'device_id'=>ElectronicDevice::factory(),'customer_id'=>fn (array $attributes)=>ElectronicDevice::findOrFail($attributes['device_id'])->customer_id,'complaint'=>'Perangkat tidak dapat menyala','status'=>'pending']; }
}
