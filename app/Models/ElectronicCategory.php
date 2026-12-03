<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ElectronicCategory extends Model {
 use HasFactory;
 protected $table = 'electronic_categories';
 protected $fillable = ['name', 'description'];

 protected function casts(): array { return []; }
 public function devices(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ElectronicDevice::class,'category_id'); }


 public function scopeSearch(Builder $query, string $term): Builder {
  return $query->where(fn(Builder $q)=>$q->whereLike('name','%'.$term.'%')->orWhereLike('description','%'.$term.'%'));
 }
}
