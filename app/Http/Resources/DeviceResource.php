<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class DeviceResource extends JsonResource {
 public function toArray(Request $request): array { return ['id'=>$this->id,'category_id'=>$this->category_id,'customer_id'=>$this->customer_id,'brand'=>$this->brand,'model'=>$this->model,'serial_number'=>$this->serial_number,'category'=>$this->whenLoaded('category',fn()=>['id'=>$this->category->id,'name'=>$this->category->name]),'customer'=>$this->whenLoaded('customer',fn()=>['id'=>$this->customer->id,'name'=>$this->customer->name]),'orders_count'=>$this->whenCounted('orders'),'can_update'=>$request->user()->can('update',$this->resource),'can_delete'=>$request->user()->can('delete',$this->resource)&&(int)$this->orders_count===0]; }
}
