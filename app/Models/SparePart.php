<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class SparePart extends Model {
 use HasFactory;
 protected $table = 'spare_parts';
 protected $fillable = ['code', 'name', 'purchase_price', 'selling_price', 'stock', 'minimum_stock', 'is_active'];

 protected function casts(): array { return ['purchase_price'=>'decimal:2', 'selling_price'=>'decimal:2', 'stock'=>'integer', 'minimum_stock'=>'integer', 'is_active'=>'boolean']; }
 public function movements(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(StockMovement::class,'spare_part_id'); }
 public function usages(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceSparePart::class,'spare_part_id'); }
 public function estimateItems(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceEstimateItem::class,'spare_part_id'); }
 public function orders(): \Illuminate\Database\Eloquent\Relations\BelongsToMany { return $this->belongsToMany(ServiceOrder::class,'service_spare_parts','spare_part_id','service_order_id')->withPivot(['id','quantity','unit_price','recorded_by','usage_reference'])->withTimestamps(); }
 public function scopeSearch(Builder $query,string $term): Builder { return $query->where(fn(Builder $q)=>$q->whereLike('code','%'.$term.'%')->orWhereLike('name','%'.$term.'%')); }
 public function scopeLowStock(Builder $query): Builder { return $query->whereColumn('stock','<=','minimum_stock'); }
}
