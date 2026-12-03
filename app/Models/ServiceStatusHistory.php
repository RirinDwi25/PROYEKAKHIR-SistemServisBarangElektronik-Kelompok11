<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ServiceStatusHistory extends Model {
 protected $table = 'service_status_histories';
 protected $fillable = ['service_order_id', 'old_status', 'new_status', 'changed_by', 'notes'];

 protected function casts(): array { return []; }
 public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceOrder::class,'service_order_id'); }
 public function actor(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'changed_by'); }

}
