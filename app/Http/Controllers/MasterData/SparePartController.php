<?php
namespace App\Http\Controllers\MasterData;
use App\Models\SparePart;
use App\Http\Requests\MasterData\SparePartRequest;
use App\Services\InventoryService;
use App\Enums\StockMath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Gate};
class SparePartController extends MasterController {
 public function index(Request $request) {
  Gate::authorize('viewAny',SparePart::class);
  $sorts=['name'=>'name','code'=>'code','stock'=>'stock','selling_price'=>'selling_price'];
  $d=$this->filters($request,$sorts,['availability'=>'nullable|in:low,available,empty','active'=>'nullable|in:0,1']);
  $q=SparePart::query(); if(isset($d['active'])) $q->where('is_active',(bool)$d['active']);
  match($d['availability']??null){'low'=>$q->lowStock(),'available'=>$q->where('stock','>',0),'empty'=>$q->where('stock',0),default=>null};
  $records=$this->listing($q,$d,$sorts); $lowCount=SparePart::where('is_active',true)->lowStock()->count();
  return view('inventory.index',compact('records','lowCount'));
 }
 public function create(){ Gate::authorize('create',SparePart::class); return view('inventory.form',['record'=>new SparePart(['is_active'=>true,'minimum_stock'=>0])]); }
 public function store(SparePartRequest $r){ $p=SparePart::create($r->validated()+['stock'=>0]); return redirect()->route('inventory.parts.show',$p)->with('status','Spare part dibuat. Tambahkan stok melalui stok masuk.'); }
 public function show(Request $r,SparePart $spare_part){ Gate::authorize('view',$spare_part); $record=$spare_part; $movements=$r->user()->can('history',$record)?$record->movements()->with(['actor','usage.order'])->latest('id')->paginate(15)->withQueryString():null; return view('inventory.show',compact('record','movements')); }
 public function edit(SparePart $spare_part){ Gate::authorize('update',$spare_part); return view('inventory.form',['record'=>$spare_part]); }
 public function update(SparePartRequest $r,SparePart $spare_part){ DB::transaction(function()use($r,$spare_part){ $p=SparePart::lockForUpdate()->findOrFail($spare_part->id); Gate::authorize('update',$p); $p->update($r->validated()); },3); return redirect()->route('inventory.parts.show',$spare_part)->with('status','Master spare part diperbarui.'); }
 public function destroy(SparePart $spare_part){ $this->deleteSafely($spare_part,fn($p)=>$p->stock!==0||$p->movements()->exists()||$p->usages()->exists()||$p->estimateItems()->exists(),'Spare part memiliki stok atau histori; nonaktifkan sebagai gantinya.'); return redirect()->route('inventory.parts.index')->with('status','Spare part dihapus.'); }
 public function adjust(Request $r,SparePart $spare_part,InventoryService $inventory){ Gate::authorize('adjust',$spare_part); $d=$r->validate(['type'=>'required|in:in,out','quantity'=>'required|integer|min:1|max:'.StockMath::MAX,'reference'=>'required|uuid','notes'=>'required|string|max:1000','stock'=>'missing','unit_price'=>'missing','selling_price'=>'missing'],['quantity.min'=>'Jumlah minimal satu.','notes.required'=>'Alasan mutasi wajib diisi.']); $inventory->adjust($r->user(),$spare_part,$d); return redirect()->route('inventory.parts.show',$spare_part)->with('status','Mutasi stok tercatat.'); }
}
