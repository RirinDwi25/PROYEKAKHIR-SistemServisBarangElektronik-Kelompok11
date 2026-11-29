<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SparePartUsage extends Model
{
    use HasFactory;
    protected $table = 'spare_part_usages';
    protected $fillable = [];
    protected function casts(): array { return ['quantity' => 'integer', 'unit_cost' => 'integer', 'unit_price' => 'integer', 'is_warranty_covered' => 'boolean']; }
    public function workOrder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(WorkOrder::class, 'work_order_id'); }
    public function sparePart(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(SparePart::class, 'spare_part_id'); }
    public function stockMovement(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(StockMovement::class, 'stock_movement_id'); }

}
