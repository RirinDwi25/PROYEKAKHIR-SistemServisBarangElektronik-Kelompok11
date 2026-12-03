<?php
namespace Database\Seeders;
use App\Models\{User,Customer,ElectronicCategory,ElectronicDevice,ServiceType,ServiceOrder,ServiceDiagnostic,ServiceEstimate,ServiceEstimateItem,ServiceStatusHistory,SparePart,ServiceSparePart,StockMovement,Payment,PaymentHistory};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DemoSeeder extends Seeder {
 public function run(): void {
  if (!app()->environment(['local','testing'])) throw new \RuntimeException('Seeder demo hanya untuk local/testing.');
  DB::transaction(function () {
   if (ServiceOrder::where('ticket_number','SH-DEMO-001')->exists()) return;
   $time=now();
   $accounts=[];
   foreach (['admin'=>'Admin Demo','staff'=>'Rina Staff','technician'=>'Dimas Teknisi','customer'=>'Nadia Pelanggan'] as $key=>$name) {
    $accounts[$key]=User::firstOrCreate(['email'=>$key.'@servicehub.test'],['name'=>$name,'password'=>'ServiceHubDemo!2026','is_active'=>true]);
   }
   $registered=Customer::firstOrCreate(['user_id'=>$accounts['customer']->id],['name'=>'Nadia Pelanggan','phone'=>'081200000001','address'=>'Surabaya']);
   $walkin=Customer::create(['name'=>'Budi Walk-in','phone'=>'081200000002','address'=>'Sidoarjo']);
   $laptop=ElectronicCategory::firstOrCreate(['name'=>'Laptop'],['description'=>'Laptop dan notebook']);
   $tv=ElectronicCategory::firstOrCreate(['name'=>'Televisi'],['description'=>'TV dan monitor']);
   $phone=ElectronicCategory::firstOrCreate(['name'=>'Smartphone'],['description'=>'Ponsel dan perangkat seluler']);
   $devices=[
    ElectronicDevice::factory()->create(['customer_id'=>$registered->id,'category_id'=>$laptop->id,'brand'=>'ASUS','model'=>'VivoBook 14','serial_number'=>'DEMO-L001']),
    ElectronicDevice::factory()->create(['customer_id'=>$walkin->id,'category_id'=>$tv->id,'brand'=>'Samsung','model'=>'LED 32','serial_number'=>'DEMO-T001']),
    ElectronicDevice::factory()->create(['customer_id'=>$registered->id,'category_id'=>$phone->id,'brand'=>'Xiaomi','model'=>'Redmi Note','serial_number'=>'DEMO-P001']),
   ];
   $service=ServiceType::firstOrCreate(['name'=>'Perbaikan rangkaian daya'],['price'=>150000,'is_active'=>true]);
   ServiceType::firstOrCreate(['name'=>'Diagnosis perangkat'],['price'=>50000,'is_active'=>true]);
   $part=SparePart::create(['code'=>'SP-DEMO-001','name'=>'Kapasitor 470 µF','purchase_price'=>25000,'selling_price'=>40000,'stock'=>9,'minimum_stock'=>3]);
   $low=SparePart::create(['code'=>'SP-DEMO-002','name'=>'Konektor DC laptop','purchase_price'=>35000,'selling_price'=>60000,'stock'=>2,'minimum_stock'=>3]);
   foreach ([[$part,10],[$low,2]] as [$item,$qty]) StockMovement::forceCreate(['created_at'=>$time->copy()->subDays(4),'updated_at'=>$time->copy()->subDays(4),'spare_part_id'=>$item->id,'type'=>'in','quantity'=>$qty,'stock_before'=>0,'stock_after'=>$qty,'created_by'=>$accounts['admin']->id,'notes'=>'Stok awal demo']);
   $staff=$accounts['staff']->id; $tech=$accounts['technician']->id;
   $order=ServiceOrder::factory()->create(['created_at'=>$time->copy()->subDays(3),'ticket_number'=>'SH-DEMO-001','device_id'=>$devices[0]->id,'customer_id'=>$registered->id,'technician_id'=>$tech,'received_by'=>$staff,'complaint'=>'Laptop mati saat adaptor terpasang','status'=>'delivered','received_at'=>$time->copy()->subDays(3)->addHour(),'completed_at'=>$time->copy()->subDay(),'delivered_at'=>$time]);
   ServiceDiagnostic::forceCreate(['created_at'=>$time->copy()->subDays(3)->addHours(3),'updated_at'=>$time->copy()->subDays(3)->addHours(3),'service_order_id'=>$order->id,'technician_id'=>$tech,'diagnosis'=>'Kapasitor rangkaian daya rusak','recommendation'=>'Ganti kapasitor dan uji daya']);
   $estimate=ServiceEstimate::forceCreate(['created_at'=>$time->copy()->subDays(2)->subHour(),'updated_at'=>$time->copy()->subDays(2),'service_order_id'=>$order->id,'version'=>1,'total_amount'=>190000,'approval_status'=>'approved','approved_at'=>$time->copy()->subDays(2),'approved_by'=>$accounts['customer']->id,'approval_notes'=>'Pelanggan menyetujui estimasi']);
   ServiceEstimateItem::forceCreate(['created_at'=>$estimate->created_at,'updated_at'=>$estimate->created_at,'estimate_id'=>$estimate->id,'service_type_id'=>$service->id,'description'=>'Perbaikan rangkaian daya','quantity'=>1,'unit_price'=>150000,'subtotal'=>150000]);
   $partItem=ServiceEstimateItem::forceCreate(['created_at'=>$estimate->created_at,'updated_at'=>$estimate->created_at,'estimate_id'=>$estimate->id,'spare_part_id'=>$part->id,'description'=>$part->name,'quantity'=>1,'unit_price'=>40000,'subtotal'=>40000]);
   $usage=ServiceSparePart::forceCreate(['created_at'=>$time->copy()->subDays(1)->subHour(),'updated_at'=>$time->copy()->subDays(1)->subHour(),'service_order_id'=>$order->id,'spare_part_id'=>$part->id,'quantity'=>1,'unit_price'=>40000,'recorded_by'=>$tech,'usage_reference'=>'DEMO-USAGE-001','estimate_item_id'=>$partItem->id]);
   StockMovement::forceCreate(['created_at'=>$usage->created_at,'updated_at'=>$usage->created_at,'spare_part_id'=>$part->id,'service_spare_part_id'=>$usage->id,'type'=>'out','quantity'=>1,'stock_before'=>10,'stock_after'=>9,'created_by'=>$tech,'notes'=>'Pemakaian demo']);
   $pay=Payment::forceCreate(['created_at'=>$order->completed_at,'updated_at'=>$time,'service_order_id'=>$order->id,'invoice_number'=>'INV-DEMO-001','service_fee'=>150000,'spare_part_fee'=>40000,'amount'=>190000,'method'=>'cash','status'=>'paid','paid_at'=>$time,'verified_by'=>$staff]);
   PaymentHistory::forceCreate(['created_at'=>$order->completed_at,'updated_at'=>$order->completed_at,'payment_id'=>$pay->id,'new_status'=>'unpaid','reason'=>'Tagihan dibuat']);
   PaymentHistory::forceCreate(['created_at'=>$time,'updated_at'=>$time,'payment_id'=>$pay->id,'old_status'=>'unpaid','new_status'=>'paid','reason'=>'Tunai diterima','changed_by'=>$staff]);
   $statuses=['pending','received','diagnosing','awaiting_approval','approved','in_progress','completed','delivered'];
   $actors=[$accounts['customer']->id,$staff,$tech,$tech,$accounts['customer']->id,$tech,$tech,$staff];
   $dates=[$time->copy()->subDays(3),$order->received_at,$time->copy()->subDays(3)->addHours(2),$time->copy()->subDays(2)->subHour(),$estimate->approved_at,$time->copy()->subDays(2)->addHour(),$order->completed_at,$order->delivered_at];
   foreach ($statuses as $i=>$status) ServiceStatusHistory::forceCreate(['service_order_id'=>$order->id,'old_status'=>$statuses[$i-1]??null,'new_status'=>$status,'changed_by'=>$actors[$i],'notes'=>'Histori demo','created_at'=>$dates[$i],'updated_at'=>$dates[$i]]);
   $second=ServiceOrder::factory()->create(['ticket_number'=>'SH-DEMO-002','device_id'=>$devices[1]->id,'customer_id'=>$walkin->id,'received_by'=>$staff,'technician_id'=>$tech,'complaint'=>'Gambar TV bergaris','status'=>'diagnosing','received_at'=>now()]);
   foreach (['pending','received','diagnosing'] as $i=>$status) ServiceStatusHistory::create(['service_order_id'=>$second->id,'old_status'=>[null,'pending','received'][$i],'new_status'=>$status,'changed_by'=>$i===2?$tech:$staff]);
   $third=ServiceOrder::factory()->create(['ticket_number'=>'SH-DEMO-003','device_id'=>$devices[2]->id,'customer_id'=>$registered->id,'complaint'=>'Baterai cepat habis','status'=>'pending']);
   ServiceStatusHistory::create(['service_order_id'=>$third->id,'new_status'=>'pending','changed_by'=>$accounts['customer']->id]);
  });
 }
}
