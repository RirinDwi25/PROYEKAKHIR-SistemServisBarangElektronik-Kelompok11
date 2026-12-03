<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ServiceType extends Model {
 use HasFactory;
 protected $table = 'service_types';
 protected $fillable = ['name', 'price', 'is_active'];

 protected function casts(): array { return ['price'=>'decimal:2', 'is_active'=>'boolean']; }
 public function estimateItems(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceEstimateItem::class,'service_type_id'); }
 public function scopeActive(Builder $query): Builder { return $query->where('is_active',true); }

 public function scopeSearch(Builder $query, string $term): Builder { return $query->whereLike('name','%'.$term.'%'); }
}
