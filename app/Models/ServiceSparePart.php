<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ServiceSparePart extends Model {
 protected $table = 'service_spare_parts';
 protected $fillable = ['service_order_id', 'spare_part_id', 'quantity', 'unit_price', 'recorded_by', 'usage_reference','estimate_item_id','returned_at','returned_by','return_movement_id'];

 protected function casts(): array { return ['quantity'=>'integer', 'unit_price'=>'decimal:2','returned_at'=>'datetime']; }
 public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceOrder::class,'service_order_id'); }
 public function sparePart(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(SparePart::class,'spare_part_id'); }
 public function recorder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'recorded_by'); }
 public function returnMovement(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(StockMovement::class,'return_movement_id'); }
 public function returner(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'returned_by'); }
 public function estimateItem(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceEstimateItem::class,'estimate_item_id'); }
 public function movement(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(StockMovement::class,'service_spare_part_id'); }

}
