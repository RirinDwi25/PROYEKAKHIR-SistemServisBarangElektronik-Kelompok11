<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceOrder extends Model {
    use HasFactory;
    protected $table = 'service_orders';
    protected $fillable = ['ticket_number', 'customer_id', 'device_id', 'technician_id', 'received_by', 'complaint', 'status', 'received_at', 'completed_at', 'delivered_at'];
    protected $hidden = ['tracking_token_hash'];
    protected function casts(): array { return ['received_at'=>'datetime', 'completed_at'=>'datetime', 'delivered_at'=>'datetime']; }
    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Customer::class,'customer_id'); }
    public function device(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ElectronicDevice::class,'device_id'); }
    public function technician(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'technician_id'); }
    public function receiver(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'received_by'); }
    public function diagnostics(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceDiagnostic::class,'service_order_id'); }
    public function estimates(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceEstimate::class,'service_order_id'); }
    public function statusHistories(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceStatusHistory::class,'service_order_id'); }
    public function usages(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceSparePart::class,'service_order_id'); }
    public function netUsages(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->usages()->whereNull('returned_at'); }
    public function payment(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Payment::class,'service_order_id'); }
    public function spareParts(): \Illuminate\Database\Eloquent\Relations\BelongsToMany { return $this->belongsToMany(SparePart::class,'service_spare_parts','service_order_id','spare_part_id')->withPivot(['id','quantity','unit_price','recorded_by','usage_reference'])->withTimestamps(); }
    public function scopeActive(Builder $query): Builder { return $query->whereIn('status',['pending','received','diagnosing','awaiting_approval','approved','in_progress','completed']); }
    public function scopeWithDetails(Builder $query): Builder { return $query->with(['customer','device.category','technician','payment']); }
    public function scopeForTechnician(Builder $query, int $userId): Builder { return $query->where('technician_id',$userId); }
    public function scopeVisibleTo(Builder $query, User $user): Builder {
        if (!$user->mayUseServiceHub() || !$user->can('orders.view')) return $query->whereRaw('1 = 0');
        if ($user->hasAnyRole(['admin','staff'])) return $query;
        if ($user->hasRole('technician')) return $query->forTechnician($user->id);
        if ($user->hasRole('customer')) return $query->whereHas('customer',fn(Builder $q)=>$q->where('user_id',$user->id));
        return $query->whereRaw('1 = 0');
    }
    public function scopeSearch(Builder $query,string $term): Builder {
        $pattern = '%'.$term.'%';
        $numericId = (int) preg_replace('/\D+/', '', $term);
        return $query->where(function (Builder $q) use ($pattern, $numericId) {
            if ($numericId > 0) $q->orWhere('id', $numericId);
            $q->orWhereLike('ticket_number', $pattern)
              ->orWhereHas('device', fn(Builder $d) => $d->whereLike('brand', $pattern)->orWhereLike('model', $pattern));
        });
    }
    public function latestEstimate(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(ServiceEstimate::class,'service_order_id')->ofMany('version','max'); }
    public function hasStartedWork(): bool { return $this->statusHistories()->where('new_status','in_progress')->exists() || $this->usages()->exists(); }
}