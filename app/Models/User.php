<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
 use HasFactory, Notifiable, \Laravel\Sanctum\HasApiTokens, \Spatie\Permission\Traits\HasRoles;
 protected $guard_name = 'web';
 protected $table = 'users';
 protected $fillable = ['name', 'email', 'email_verified_at', 'password', 'is_active'];
 protected $hidden = ['password','remember_token'];
 protected function casts(): array { return ['email_verified_at'=>'datetime', 'is_active'=>'boolean', 'password'=>'hashed']; }
 public const DEMO_EMAILS=['admin@servicehub.test','staff@servicehub.test','technician@servicehub.test','customer@servicehub.test'];
 public function hasValidServiceHubRole(): bool {
  $roles=$this->getRoleNames(); return $roles->count()===1 && in_array($roles->first(),['admin','staff','technician','customer'],true);
 }
 public function isProductionDemo(): bool { return !in_array(config('app.env'),['local','testing'],true) && in_array(strtolower($this->email),self::DEMO_EMAILS,true); }
 public function mayUseServiceHub(): bool { return $this->is_active && $this->hasValidServiceHubRole() && !$this->isProductionDemo(); }
 public function customer(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Customer::class,'user_id'); }
 public function assignedOrders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceOrder::class,'technician_id'); }
 public function receivedOrders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceOrder::class,'received_by'); }
 public function scopeActive(Builder $query): Builder { return $query->where('is_active',true); }
}
