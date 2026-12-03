<?php
namespace App\Http\Requests\MasterData;
use App\Models\ElectronicCategory;
use Illuminate\Validation\Rule;
class CategoryRequest extends MasterRequest {
 public function authorize(): bool { $record=$this->route('category'); return $record ? $this->user()->can('update',$record) : $this->user()->can('create',ElectronicCategory::class); }
 public function rules(): array { return ['name'=>['required','string','max:255',Rule::unique('electronic_categories','name')->ignore($this->route('category')?->id)],'description'=>['nullable','string','max:2000']]; }
}
