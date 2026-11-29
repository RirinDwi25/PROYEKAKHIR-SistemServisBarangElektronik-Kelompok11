<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;
    protected $table = 'devices';
    protected $fillable = ['device_category_id', 'name', 'brand', 'model', 'serial_number'];
    protected function casts(): array { return []; }
    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Customer::class, 'customer_id'); }
    public function deviceCategory(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(DeviceCategory::class, 'device_category_id'); }
    public function bookings(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Booking::class, 'device_id'); }
    public function workOrders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(WorkOrder::class, 'device_id'); }

}
