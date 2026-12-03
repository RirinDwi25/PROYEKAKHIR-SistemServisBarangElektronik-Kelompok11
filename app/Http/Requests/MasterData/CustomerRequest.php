<?php
namespace App\Http\Requests\MasterData;
use App\Models\Customer;
class CustomerRequest extends MasterRequest {
 public function authorize(): bool { $record=$this->route('customer'); return $record ? $this->user()->can('update',$record) : $this->user()->can('create',Customer::class); }
 public function rules(): array { return ['name'=>['required','string','max:255'],'phone'=>['required','string','max:32','regex:/^(?=(?:\D*\d){5})[0-9+() .-]{5,32}$/'],'address'=>['nullable','string','max:2000'],'user_id'=>['missing']]; }
}
