<?php
namespace Database\Factories;
use App\Models\{Customer, DeviceCategory, Device, Booking, Queue, WorkOrder, ServiceHistory, SparePart, StockMovement, SparePartUsage, Invoice, Payment, Warranty, WarrantyClaim, User};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class WarrantyClaimFactory extends Factory
{
    protected $model = WarrantyClaim::class;
    public function definition(): array { return ['warranty_id' => Warranty::factory(), 'claim_code' => 'CLM-'.Str::ulid(), 'complaint' => 'Keluhan contoh', 'claim_date' => now(), 'status' => 'submitted']; }
}
