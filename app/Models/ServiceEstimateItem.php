<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ServiceEstimateItem extends Model {
 protected $table = 'service_estimate_items';
 protected $fillable = ['estimate_id', 'service_type_id', 'spare_part_id', 'description', 'quantity', 'unit_price', 'subtotal'];

 protected function casts(): array { return ['quantity'=>'integer', 'unit_price'=>'decimal:2', 'subtotal'=>'decimal:2']; }
 public function estimate(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceEstimate::class,'estimate_id'); }
 public function serviceType(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceType::class,'service_type_id'); }
 public function sparePart(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(SparePart::class,'spare_part_id'); }

}
