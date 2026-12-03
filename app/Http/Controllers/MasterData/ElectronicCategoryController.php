<?php
namespace App\Http\Controllers\MasterData;
use App\Models\ElectronicCategory;
use App\Http\Requests\MasterData\CategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class ElectronicCategoryController extends MasterController {
 public function index(Request $request) {
  Gate::authorize('viewAny',ElectronicCategory::class);
  $sorts=['name'=>'name','created_at'=>'created_at','devices_count'=>'devices_count'];
  $data=$this->filters($request,$sorts,['usage'=>['nullable','in:used,unused']]);
  $query=ElectronicCategory::withCount('devices');
  if (($data['usage']??null)==='used') $query->has('devices');
  if (($data['usage']??null)==='unused') $query->doesntHave('devices');
  $records=$this->listing($query,$data,$sorts);
  return view('master.categories.index',compact('records'));
 }
 public function create() { Gate::authorize('create',ElectronicCategory::class); return view('master.categories.form',['record'=>new ElectronicCategory]); }
 public function store(CategoryRequest $request) { $record=ElectronicCategory::create($request->validated()); return redirect()->route('master.categories.show',$record)->with('status','Kategori berhasil dibuat.'); }
 public function show(ElectronicCategory $category) { Gate::authorize('view',$category); $record=$category->loadCount('devices'); return view('master.categories.show',compact('record')); }
 public function edit(ElectronicCategory $category) { Gate::authorize('update',$category); return view('master.categories.form',['record'=>$category]); }
 public function update(CategoryRequest $request,ElectronicCategory $category) { $category->update($request->validated()); return redirect()->route('master.categories.show',$category)->with('status','Kategori diperbarui.'); }
 public function destroy(ElectronicCategory $category) { $this->deleteSafely($category,fn(ElectronicCategory $c)=>$c->devices()->exists(),'Kategori masih digunakan oleh barang elektronik.'); return redirect()->route('master.categories.index')->with('status','Kategori dihapus.'); }
}
