<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class OrderResource extends JsonResource {
 public function toArray(Request $request): array { return ['id'=>$this->id,'can_work'=>$request->user()?->can('work',$this->resource) ?? false,'ticket_number'=>$this->ticket_number,'status'=>$this->status,'complaint'=>$this->complaint,'device'=>$this->whenLoaded('device',fn()=>['id'=>$this->device->id,'brand'=>$this->device->brand,'model'=>$this->device->model]),'technician'=>$this->whenLoaded('technician',fn()=>$this->technician?->name),'created_at'=>$this->created_at?->toIso8601String(),'completed_at'=>$this->completed_at?->toIso8601String(),'timeline'=>$this->whenLoaded('statusHistories',fn()=>$this->statusHistories->map(fn($h)=>['status'=>$h->new_status,'previous_status'=>$h->old_status,'notes'=>$h->notes,'at'=>$h->created_at?->toIso8601String()]))]; }
}
