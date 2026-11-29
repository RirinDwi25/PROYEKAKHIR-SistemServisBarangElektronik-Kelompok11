<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $table = 'invoices';
    protected $fillable = ['invoice_number', 'issued_at'];
    protected function casts(): array { return ['issued_at' => 'datetime', 'labor_amount' => 'integer', 'parts_amount' => 'integer', 'total_amount' => 'integer', 'finalized_at' => 'datetime']; }
    public function workOrder(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(WorkOrder::class, 'work_order_id'); }
    public function payments(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Payment::class, 'invoice_id'); }

}
