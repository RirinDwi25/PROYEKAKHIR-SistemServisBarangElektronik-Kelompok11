<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Customer extends Model {
 use HasFactory;
 protected $table = 'customers';
 protected $fillable = ['user_id', 'name', 'phone', 'address'];

 protected function casts(): array { return []; }
 public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'user_id'); }
 public function devices(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ElectronicDevice::class,'customer_id'); }
 public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceOrder::class,'customer_id'); }


 public function scopeSearch(Builder $query, string $term): Builder {
  $pattern='%'.$term.'%';
  return $query->where(fn(Builder $q)=>$q->whereLike('name',$pattern)->orWhereLike('phone',$pattern)->orWhereLike('address',$pattern));
 }
}
