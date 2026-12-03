<?php
namespace App\Http\Requests\MasterData;
use App\Models\ElectronicDevice;
class DeviceRequest extends MasterRequest {
 public function authorize(): bool { $device=$this->route('device'); return $device ? $this->user()->can('update',$device) : $this->user()->can('create',ElectronicDevice::class); }
 public function rules(): array {
  // Ownership is assigned server-side for customers and immutable after creation for everyone.
  $owner=$this->route('device') || $this->user()->hasRole('customer') ? ['missing'] : ['required','integer','exists:customers,id'];
  return ['customer_id'=>$owner,'category_id'=>['required','integer','exists:electronic_categories,id'],'brand'=>['required','string','max:255'],'model'=>['required','string','max:255'],'serial_number'=>['nullable','string','max:255']];
 }
}
