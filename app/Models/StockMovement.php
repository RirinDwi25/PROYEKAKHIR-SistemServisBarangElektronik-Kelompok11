<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;
    protected $table = 'stock_movements';
    protected $fillable = ['movement_type', 'notes'];
    protected function casts(): array { return ['quantity' => 'integer', 'stock_before' => 'integer', 'stock_after' => 'integer']; }
    public function sparePart(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(SparePart::class, 'spare_part_id'); }
    public function workOrder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(WorkOrder::class, 'work_order_id'); }
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function sparePartUsage(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(SparePartUsage::class, 'stock_movement_id'); }

}
