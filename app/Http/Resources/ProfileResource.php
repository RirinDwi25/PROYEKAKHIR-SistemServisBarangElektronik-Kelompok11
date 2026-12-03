<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ProfileResource extends JsonResource {
 public function toArray(Request $request): array { return ['id'=>$this->id,'name'=>$this->name,'email'=>$this->email,'roles'=>$this->getRoleNames()->values()->all(),'is_active'=>$this->is_active,'customer'=>$this->hasRole('customer')?$this->customer?->only(['id','phone','address']):null]; }
}
