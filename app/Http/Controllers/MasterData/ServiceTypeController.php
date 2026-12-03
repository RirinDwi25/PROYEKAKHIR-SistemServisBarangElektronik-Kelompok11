<?php
namespace App\Http\Controllers\MasterData;
use App\Models\ServiceType;
use App\Http\Requests\MasterData\ServiceTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class ServiceTypeController extends MasterController {
 public function index(Request $request) {
  Gate::authorize('viewAny',ServiceType::class);
  $sorts=['name'=>'name','price'=>'price','created_at'=>'created_at'];
  $data=$this->filters($request,$sorts,['active'=>['nullable','in:0,1']]);
  $query=ServiceType::withCount('estimateItems');
  if (isset($data['active'])) $query->where('is_active',(bool)$data['active']);
  $records=$this->listing($query,$data,$sorts);
  return view('master.service-types.index',compact('records'));
 }
 public function create() { Gate::authorize('create',ServiceType::class); return view('master.service-types.form',['record'=>new ServiceType(['is_active'=>true])]); }
 public function store(ServiceTypeRequest $request) { $record=ServiceType::create($request->validated()); return redirect()->route('master.service-types.show',$record)->with('status','Jenis layanan berhasil dibuat.'); }
 public function show(ServiceType $service_type) { Gate::authorize('view',$service_type); $record=$service_type->loadCount('estimateItems'); return view('master.service-types.show',compact('record')); }
 public function edit(ServiceType $service_type) { Gate::authorize('update',$service_type); return view('master.service-types.form',['record'=>$service_type]); }
 public function update(ServiceTypeRequest $request,ServiceType $service_type) { $service_type->update($request->validated()); return redirect()->route('master.service-types.show',$service_type)->with('status','Jenis layanan diperbarui.'); }
 public function destroy(ServiceType $service_type) { $this->deleteSafely($service_type,fn(ServiceType $s)=>$s->estimateItems()->exists(),'Jenis layanan memiliki riwayat estimasi. Nonaktifkan layanan sebagai alternatif.'); return redirect()->route('master.service-types.index')->with('status','Jenis layanan dihapus.'); }
}
