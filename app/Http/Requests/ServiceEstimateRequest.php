<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ServiceEstimateRequest extends FormRequest {
 public function authorize(): bool { return $this->user()->can('work',$this->route('order')); }
 protected function prepareForValidation(): void {
  if (is_array($this->input('items'))) $this->merge(['items'=>array_filter($this->input('items'),fn($row)=>!is_array($row) || filled($row['selection']??null))]);
 }
 public function rules(): array { return ['expected_version'=>['required','integer','min:0'],'items'=>['required','array','min:1','max:20'],'items.*'=>['required','array:selection,quantity'],'items.*.selection'=>['required','string','regex:/^(service|part):[1-9][0-9]{0,17}$/D'],'items.*.quantity'=>['required','integer','min:1','max:100'],'notes'=>['nullable','string','max:1000'],'total_amount'=>['prohibited'],'approval_status'=>['prohibited']]; }
 public function messages(): array { return ['items.required'=>'Tambahkan minimal satu rincian estimasi.','items.*.selection.regex'=>'Pilih jasa atau spare part yang valid.','items.*.quantity.min'=>'Jumlah minimal satu.','items.*.quantity.max'=>'Jumlah maksimal 100.']; }
}
