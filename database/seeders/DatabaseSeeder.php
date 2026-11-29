<?php
namespace Database\Seeders;
use App\Models\DeviceCategory;
use App\Models\Customer;
use App\Models\Device;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach (['Laptop dan Komputer','Smartphone dan Tablet','Televisi','Printer','Elektronik Rumah Tangga','Elektronik Lainnya'] as $name) {
                DeviceCategory::firstOrCreate(['name' => $name]);
            }
            if (app()->environment(['local', 'testing'])) {
                $customer = Customer::firstOrCreate(['phone' => '080000000001'], ['name' => 'Pelanggan Demo Lokal', 'address' => 'Alamat contoh']);
                $device = new Device(['name' => 'Laptop Demo', 'brand' => 'Demo', 'model' => 'A1']);
                $device->customer()->associate($customer);
                $device->deviceCategory()->associate(DeviceCategory::where('name', 'Laptop dan Komputer')->firstOrFail());
                if (!$customer->devices()->where('name', 'Laptop Demo')->exists()) { $device->save(); }
            }
        });
    }
}
