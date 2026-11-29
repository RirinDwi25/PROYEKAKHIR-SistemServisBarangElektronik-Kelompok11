<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $table = 'customers';
    protected $fillable = ['name', 'phone', 'email', 'address'];
    protected function casts(): array { return []; }
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function devices(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Device::class, 'customer_id'); }
    public function bookings(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Booking::class, 'customer_id'); }
    public function queues(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Queue::class, 'customer_id'); }

}
