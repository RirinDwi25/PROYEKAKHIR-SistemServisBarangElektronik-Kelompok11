<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    use HasFactory;
    protected $table = 'spare_parts';
    protected $fillable = ['code', 'name', 'description', 'minimum_stock'];
    protected function casts(): array { return ['purchase_price' => 'integer', 'selling_price' => 'integer', 'stock' => 'integer', 'minimum_stock' => 'integer']; }
    public function stockMovements(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(StockMovement::class, 'spare_part_id'); }
    public function sparePartUsages(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(SparePartUsage::class, 'spare_part_id'); }
    public function scopeLowStock(Builder $query): Builder { return $query->whereColumn('stock', '<=', 'minimum_stock'); }
}
