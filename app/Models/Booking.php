<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $table = 'bookings';
    protected $fillable = ['booking_code', 'complaint', 'scheduled_at', 'notes'];
    protected function casts(): array { return ['scheduled_at' => 'datetime', 'checked_in_at' => 'datetime']; }
    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Customer::class, 'customer_id'); }
    public function device(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Device::class, 'device_id'); }
    public function confirmer(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'confirmed_by'); }
    public function queue(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Queue::class, 'booking_id'); }
    public function scopeActive(Builder $query): Builder { return $query->whereIn('status', ['pending', 'confirmed'])->where('scheduled_at', '>=', now()->subMinutes(config('servicehub.late_minutes', 15))); }
}
