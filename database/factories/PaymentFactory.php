<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class PaymentFactory extends Factory
{
    protected $model = Payment::class;
    public function definition(): array { return ['invoice_id' => Invoice::factory(), 'received_by' => User::factory(), 'payment_code' => 'PAY-'.Str::ulid(), 'payment_date' => now(), 'amount' => 10000, 'payment_method' => 'cash', 'operation_key' => (string) Str::uuid()]; }
}
