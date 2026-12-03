<?php
namespace App\Http\Controllers\MasterData;
use App\Models\{Customer,ElectronicCategory,ElectronicDevice};
use App\Http\Requests\MasterData\DeviceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
class ElectronicDeviceController extends MasterController {
 public function index(Request $request) {
  Gate::authorize('viewAny',ElectronicDevice::class);
  $sorts=['brand'=>'brand','model'=>'model','created_at'=>'created_at'];
  $own=$request->user()->hasRole('customer');
  $data=$this->filters($request,$sorts,['category_id'=>['nullable','integer','exists:electronic_categories,id'],'customer_id'=>$own?['missing']:['nullable','integer','exists:customers,id']]);
  $query=ElectronicDevice::visibleTo($request->user())->with(['category:id,name','customer:id,name'])->withCount('orders');
  foreach(['category_id','customer_id'] as $key) if(isset($data[$key])) $query->where($key,$data[$key]);
  $records=$this->listing($query,$data,$sorts,'brand');
  return view('master.devices.index', ['records'=>$records,...$this->options($request,!$own)]);
 }
 private function options(Request $request,bool $includeCustomers=false): array {
  return ['categories'=>ElectronicCategory::orderBy('name')->pluck('name','id')->all(),
   'customers'=>$includeCustomers && !$request->user()->hasRole('customer') ? Customer::orderBy('name')->get(['id','name','phone'])->mapWithKeys(fn($c)=>[$c->id=>$c->name.' · '.$c->phone])->all() : []];
 }
 public function create(Request $request) {
  Gate::authorize('create',ElectronicDevice::class);
  $own=$request->user()->hasRole('customer');
  $data=$request->validate(['customer_id'=>$own?['missing']:['nullable','integer','exists:customers,id']],['customer_id.exists'=>'Pelanggan tidak ditemukan.']);
  return view('master.devices.form',['record'=>new ElectronicDevice(['customer_id'=>$data['customer_id']??null]),...$this->options($request,!$own)]);
 }
 public function store(DeviceRequest $request) {
  $data=$request->validated();
  if($request->user()->hasRole('customer')) {
   $owner=$request->user()->customer()->first();
   if(!$owner) throw ValidationException::withMessages(['customer_id'=>'Profil pelanggan belum tersedia.']);
   $data['customer_id']=$owner->id;
  }
  $record=ElectronicDevice::create($data);
  return redirect()->route('master.devices.show',$record)->with('status','Barang elektronik berhasil dibuat.');
 }
 public function show(ElectronicDevice $device) { Gate::authorize('view',$device); $record=$device->load(['category:id,name','customer:id,name'])->loadCount('orders'); return view('master.devices.show',compact('record')); }
 public function edit(Request $request,ElectronicDevice $device) { Gate::authorize('update',$device); return view('master.devices.form',['record'=>$device->load('customer:id,name'),...$this->options($request)]); }
 public function update(DeviceRequest $request,ElectronicDevice $device) { $device->update($request->validated()); return redirect()->route('master.devices.show',$device)->with('status','Barang elektronik diperbarui.'); }
 public function destroy(ElectronicDevice $device) { $this->deleteSafely($device,fn(ElectronicDevice $d)=>$d->orders()->exists(),'Barang memiliki riwayat transaksi servis dan tidak dapat dihapus.'); return redirect()->route('master.devices.index')->with('status','Barang elektronik dihapus.'); }
}
