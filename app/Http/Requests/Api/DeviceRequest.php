<?php
namespace App\Http\Requests\Api;
class DeviceRequest extends \App\Http\Requests\MasterData\DeviceRequest {
 public function rules(): array {
  $rules=parent::rules();
  if($this->isMethod('PATCH')) foreach(['category_id','brand','model','serial_number'] as $field) array_unshift($rules[$field],'sometimes');
  return $rules;
 }
}
