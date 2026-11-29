<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;
    protected $table = 'queues';
    protected $fillable = ['queue_date', 'source'];
    protected function casts(): array { return ['queue_number' => 'integer', 'queue_date' => 'date', 'checked_in_at' => 'datetime', 'called_at' => 'datetime', 'serving_at' => 'datetime', 'completed_at' => 'datetime']; }
    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Customer::class, 'customer_id'); }
    public function booking(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Booking::class, 'booking_id'); }
    public function server(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'served_by'); }
    public function workOrder(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(WorkOrder::class, 'queue_id'); }

}
