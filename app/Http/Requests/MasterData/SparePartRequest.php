<?php
namespace App\Http\Requests\MasterData;
use App\Models\SparePart;
use App\Enums\StockMath;
use Illuminate\Validation\Rule;
class SparePartRequest extends MasterRequest {
 protected function prepareForValidation(): void { if(is_string($this->input('code'))) $this->merge(['code'=>strtoupper(trim($this->input('code')))]); }
 public function authorize(): bool { $p=$this->route('spare_part'); return $p?$this->user()->can('update',$p):$this->user()->can('create',SparePart::class); }
 public function rules(): array {
  $price=['required','regex:/^\d{1,12}(?:\.\d{1,2})?$/D','numeric','min:0'];
  return ['code'=>['required','string','max:50','regex:/^[A-Z0-9_-]+$/D',Rule::unique('spare_parts','code')->ignore($this->route('spare_part')?->id)],'name'=>'required|string|max:255','purchase_price'=>$price,'selling_price'=>$price,'minimum_stock'=>['required','integer','min:0','max:'.StockMath::MAX],'is_active'=>'required|boolean','stock'=>'missing'];
 }
 public function attributes(): array { return array_merge(parent::attributes(),['code'=>'kode spare part','purchase_price'=>'harga beli','selling_price'=>'harga jual','minimum_stock'=>'stok minimum','stock'=>'stok']); }
}
