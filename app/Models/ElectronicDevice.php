<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ElectronicDevice extends Model {
 use HasFactory;
 protected $table = 'electronic_devices';
 protected $fillable = ['customer_id', 'category_id', 'brand', 'model', 'serial_number'];

 protected function casts(): array { return []; }
 public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Customer::class,'customer_id'); }
 public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ElectronicCategory::class,'category_id'); }
 public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceOrder::class,'device_id'); }


 public function scopeVisibleTo(Builder $query, User $user): Builder {
  if (!$user->mayUseServiceHub() || !$user->can('devices.view')) return $query->whereRaw('1 = 0');
  if ($user->hasRole('customer')) return $query->whereHas('customer',fn(Builder $q)=>$q->where('user_id',$user->id));
  return $user->hasAnyRole(['admin','staff']) ? $query : $query->whereRaw('1 = 0');
 }
 public function scopeSearch(Builder $query, string $term): Builder {
  $pattern='%'.$term.'%';
  return $query->where(fn(Builder $q)=>$q->whereLike('brand',$pattern)->orWhereLike('model',$pattern)->orWhereLike('serial_number',$pattern)
   ->orWhereHas('category',fn(Builder $c)=>$c->whereLike('name',$pattern)));
 }
}
