<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class StockMovement extends Model {
 protected $table = 'stock_movements';
 protected $fillable = ['spare_part_id', 'service_spare_part_id', 'type', 'quantity', 'stock_before', 'stock_after', 'created_by', 'notes', 'request_reference'];

 protected function casts(): array { return ['quantity'=>'integer', 'stock_before'=>'integer', 'stock_after'=>'integer']; }
 public function sparePart(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(SparePart::class,'spare_part_id'); }
 public function usage(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceSparePart::class,'service_spare_part_id'); }
 public function actor(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'created_by'); }

}
