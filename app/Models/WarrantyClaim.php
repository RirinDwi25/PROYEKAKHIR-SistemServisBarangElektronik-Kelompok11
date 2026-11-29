<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class WarrantyClaim extends Model
{
    use HasFactory;
    protected $table = 'warranty_claims';
    protected $fillable = ['claim_code', 'complaint', 'inspection_result', 'customer_resolution', 'claim_date', 'notes'];
    protected function casts(): array { return ['claim_date' => 'datetime', 'received_at' => 'datetime']; }
    public function warranty(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Warranty::class, 'warranty_id'); }
    public function repairOrder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(WorkOrder::class, 'repair_order_id'); }
    public function technician(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'technician_id'); }
    public function processor(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'processed_by'); }

}
