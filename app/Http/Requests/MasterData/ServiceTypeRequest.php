<?php
namespace App\Http\Requests\MasterData;
use App\Models\ServiceType;
use Illuminate\Validation\Rule;
class ServiceTypeRequest extends MasterRequest {
 public function authorize(): bool { $record=$this->route('service_type'); return $record ? $this->user()->can('update',$record) : $this->user()->can('create',ServiceType::class); }
 public function rules(): array { return ['name'=>['required','string','max:255',Rule::unique('service_types','name')->ignore($this->route('service_type')?->id)],'price'=>['required','numeric','regex:/^\d{1,12}(?:\.\d{1,2})?$/','min:0','max:999999999999.99'],'is_active'=>['required','boolean']]; }
}
