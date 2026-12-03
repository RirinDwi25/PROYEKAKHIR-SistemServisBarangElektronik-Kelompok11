<?php
namespace App\Http\Controllers\MasterData;
use App\Models\{Customer,User};
use App\Http\Requests\MasterData\CustomerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Gate};
class CustomerController extends MasterController {
 public function index(Request $request) {
  Gate::authorize('viewAny',Customer::class);
  $sorts=['name'=>'name','phone'=>'phone','created_at'=>'created_at'];
  $data=$this->filters($request,$sorts,['type'=>['nullable','in:registered,walkin']]);
  $query=Customer::with('user:id,name,email')->withCount(['devices','orders']);
  if (($data['type']??null)==='registered') $query->whereNotNull('user_id');
  if (($data['type']??null)==='walkin') $query->whereNull('user_id');
  $records=$this->listing($query,$data,$sorts);
  return view('master.customers.index',compact('records'));
 }
 public function create() { Gate::authorize('create',Customer::class); return view('master.customers.form',['record'=>new Customer]); }
 public function store(CustomerRequest $request) { $record=Customer::create($request->safe()->only(['name','phone','address'])); return redirect()->route('master.customers.show',$record)->with('status','Pelanggan walk-in berhasil dibuat.'); }
 public function show(Customer $customer) { Gate::authorize('view',$customer); $record=$customer->load('user:id,name,email')->loadCount(['devices','orders']); return view('master.customers.show',compact('record')); }
 public function edit(Customer $customer) { Gate::authorize('update',$customer); return view('master.customers.form',['record'=>$customer]); }
 public function update(CustomerRequest $request,Customer $customer) {
  $data=$request->safe()->only(['name','phone','address']);
  DB::transaction(function() use($customer,$data) {
   // Same lock order as profile updates: user first, then customer. No account linking or email changes.
   if ($customer->user_id) User::query()->whereKey($customer->user_id)->lockForUpdate()->firstOrFail()->update(['name'=>$data['name']]);
   $customer->update($data);
  },3);
  return redirect()->route('master.customers.show',$customer)->with('status','Data pelanggan diperbarui.');
 }
 public function destroy(Customer $customer) {
  $this->deleteSafely($customer,fn(Customer $c)=>$c->user_id!==null || $c->devices()->exists() || $c->orders()->exists(),'Pelanggan terdaftar atau pelanggan yang memiliki barang/riwayat servis tidak dapat dihapus.');
  return redirect()->route('master.customers.index')->with('status','Pelanggan dihapus.');
 }
}
