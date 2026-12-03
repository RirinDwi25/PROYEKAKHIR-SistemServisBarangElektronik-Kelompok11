<?php
namespace App\Http\Controllers;
use App\Models\{ServiceOrder,ServiceSparePart};
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class ServiceInventoryController extends Controller {
 public function consume(Request $r,ServiceOrder $order,InventoryService $service){
  Gate::authorize('useParts',$order);
  $data=$r->validate(['estimate_item_id'=>'required|integer|min:1','quantity'=>'required|integer|min:1|max:100','reference'=>'required|uuid','unit_price'=>'missing','selling_price'=>'missing','spare_part_id'=>'missing','service_order_id'=>'missing'],['quantity.min'=>'Jumlah minimal satu.']);
  $service->usePart($r->user(),$order,$data);
  return redirect()->route('orders.show',$order)->with('status','Pemakaian spare part tercatat.');
 }
 public function restore(Request $r,ServiceOrder $order,ServiceSparePart $usage,InventoryService $service){
  Gate::authorize('returnParts',$order); abort_unless((int)$usage->service_order_id===$order->id,404);
  $d=$r->validate(['return_notes'=>'required|string|max:1000','quantity'=>'missing','unit_price'=>'missing'],['return_notes.required'=>'Alasan pengembalian wajib diisi.']);
  $service->returnPart($r->user(),$order,$usage,$d['return_notes']);
  return redirect()->route('orders.show',$order)->with('status','Pengembalian stok tercatat.');
 }
}
