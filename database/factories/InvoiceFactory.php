<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;
    public function definition(): array { return ['work_order_id' => WorkOrder::factory(), 'invoice_number' => 'INV-'.Str::ulid(), 'issued_at' => now(), 'labor_amount' => 50000, 'parts_amount' => 0, 'total_amount' => 50000]; }
}
