<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\MasterData\MasterController;
use App\Http\Requests\Api\DeviceRequest;
use App\Http\Resources\DeviceResource;
use App\Models\ElectronicDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Gate};
class DeviceController extends MasterController {
 public function index(Request $request) {
  Gate::authorize('viewAny',ElectronicDevice::class);
  $sorts=['brand'=>'brand','model'=>'model','created_at'=>'created_at'];
  $data=$this->filters($request,$sorts,['category_id'=>'nullable|integer|exists:electronic_categories,id','customer_id'=>$request->user()->hasRole('customer')?['missing']:['nullable','integer','exists:customers,id']]);
  $q=ElectronicDevice::visibleTo($request->user())->with(['category:id,name','customer:id,name'])->withCount('orders');
  foreach(['category_id','customer_id'] as $key) if(isset($data[$key])) $q->where($key,$data[$key]);
  return DeviceResource::collection($this->listing($q,$data,$sorts,'brand'));
 }
 public function store(DeviceRequest $request) {
  $data=$request->validated();
  $device=DB::transaction(function() use($request,$data){
   if($request->user()->hasRole('customer')) $data['customer_id']=$request->user()->customer()->firstOrFail()->id;
   return ElectronicDevice::create($data);
  });
  return (new DeviceResource($device->load(['category','customer'])->loadCount('orders')))->response()->setStatusCode(201)->header('Location',route('api.v1.devices.show',$device));
 }
 public function show(ElectronicDevice $device) { Gate::authorize('view',$device); return new DeviceResource($device->load(['category','customer'])->loadCount('orders')); }
 public function update(DeviceRequest $request,ElectronicDevice $device) { $device->update($request->validated()); return new DeviceResource($device->load(['category','customer'])->loadCount('orders')); }
 public function destroy(ElectronicDevice $device) { $this->deleteSafely($device,fn($d)=>$d->orders()->exists(),'Barang memiliki histori servis dan tidak dapat dihapus.'); return response()->noContent(); }
}
