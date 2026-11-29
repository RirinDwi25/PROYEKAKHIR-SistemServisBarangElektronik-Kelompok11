<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServiceHistory extends Model
{
    use HasFactory;
    protected $table = 'service_histories';
    protected $fillable = ['old_status', 'new_status', 'notes'];
    protected $hidden = ['notes', 'user_id'];
    protected function casts(): array { return []; }
    public function workOrder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(WorkOrder::class, 'work_order_id'); }
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'user_id'); }

}
