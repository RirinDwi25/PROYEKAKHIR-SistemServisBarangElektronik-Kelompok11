<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;
    protected $table = 'work_orders';
    protected $fillable = ['service_code', 'complaint', 'diagnosis', 'repair_summary', 'priority', 'estimated_completion_at'];
    protected $hidden = ['tracking_pin_hash', 'internal_notes'];
    protected function casts(): array { return ['received_at' => 'datetime', 'estimated_completion_at' => 'datetime', 'completed_at' => 'datetime', 'delivered_at' => 'datetime', 'estimated_cost' => 'integer', 'labor_cost' => 'integer']; }
    public function device(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Device::class, 'device_id'); }
    public function queue(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Queue::class, 'queue_id'); }
    public function technician(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'technician_id'); }
    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function serviceHistories(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceHistory::class, 'work_order_id'); }
    public function stockMovements(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(StockMovement::class, 'work_order_id'); }
    public function sparePartUsages(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(SparePartUsage::class, 'work_order_id'); }
    public function invoice(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Invoice::class, 'work_order_id'); }
    public function warranty(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Warranty::class, 'work_order_id'); }
    public function warrantyClaim(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(WarrantyClaim::class, 'repair_order_id'); }
    public function scopeActive(Builder $query): Builder { return $query->whereIn('status', ['pending', 'diagnosis', 'in_progress']); }
}
