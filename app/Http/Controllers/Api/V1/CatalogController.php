<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\{ElectronicCategory,ElectronicDevice,SparePart};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class CatalogController extends Controller {
 public function categories(Request $r) {
  Gate::authorize('lookup',ElectronicCategory::class);
  $d=$r->validate(['q'=>'nullable|string|max:100','per_page'=>'nullable|integer|min:1|max:100','page'=>'nullable|integer|min:1']);
  $q=ElectronicCategory::query(); if(filled($d['q']??null)) $q->search($d['q']);
  return response()->json($q->orderBy('name')->orderBy('id')->paginate($d['per_page']??25,['id','name','description'])->appends(array_diff_key($d,['page'=>true])));
 }
 public function category(ElectronicCategory $category) { Gate::authorize('lookup',ElectronicCategory::class); return response()->json(['data'=>$category->only(['id','name','description'])]); }
 public function parts(Request $r) {
  Gate::authorize('viewAny',SparePart::class); $d=$r->validate(['q'=>'nullable|string|max:100','availability'=>'nullable|in:low,available,out','per_page'=>'nullable|integer|min:1|max:50','page'=>'nullable|integer|min:1']);
  $q=SparePart::query(); if(filled($d['q']??null)) $q->search($d['q']);
  if(($d['availability']??'')==='low') $q->lowStock(); elseif(($d['availability']??'')==='available') $q->where('stock','>',0); elseif(($d['availability']??'')==='out') $q->where('stock',0);
  return response()->json($q->orderBy('code')->paginate($d['per_page']??25,$this->fields($r))->appends(array_diff_key($d,['page'=>true])));
 }
 public function part(Request $r,SparePart $sparePart) { Gate::authorize('view',$sparePart); return response()->json(['data'=>$sparePart->only($this->fields($r))]); }
 private function fields(Request $r): array { return ['id','code','name','selling_price','stock','minimum_stock','is_active',...($r->user()->hasRole('admin')?['purchase_price']:[])]; }
}
