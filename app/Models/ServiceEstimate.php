<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ServiceEstimate extends Model {
 protected $table = 'service_estimates';
 protected $fillable = ['service_order_id', 'version', 'total_amount', 'approval_status', 'approved_at', 'approved_by', 'approval_notes'];

 protected function casts(): array { return ['version'=>'integer', 'total_amount'=>'decimal:2', 'approved_at'=>'datetime']; }
 public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceOrder::class,'service_order_id'); }
 public function items(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceEstimateItem::class,'estimate_id'); }
 public function approver(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'approved_by'); }

}
