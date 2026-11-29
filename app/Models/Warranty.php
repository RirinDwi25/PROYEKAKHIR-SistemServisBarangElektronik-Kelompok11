<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    use HasFactory;
    protected $table = 'warranties';
    protected $fillable = ['warranty_code', 'duration_days', 'start_date', 'end_date', 'terms'];
    protected function casts(): array { return ['duration_days' => 'integer', 'start_date' => 'date', 'end_date' => 'date', 'is_cancelled' => 'boolean']; }
    public function workOrder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(WorkOrder::class, 'work_order_id'); }
    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function warrantyClaims(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(WarrantyClaim::class, 'warranty_id'); }

}
