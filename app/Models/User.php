<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles;
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean']; }
    public function customer(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Customer::class, 'user_id'); }
    public function confirmedBookings(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Booking::class, 'confirmed_by'); }
    public function servedQueues(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Queue::class, 'served_by'); }
    public function assignedWorkOrders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(WorkOrder::class, 'technician_id'); }
    public function createdWorkOrders(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(WorkOrder::class, 'created_by'); }
    public function serviceHistories(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(ServiceHistory::class, 'user_id'); }
    public function stockMovements(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(StockMovement::class, 'user_id'); }
    public function receivedPayments(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Payment::class, 'received_by'); }
    public function createdWarranties(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Warranty::class, 'created_by'); }
    public function assignedWarrantyClaims(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(WarrantyClaim::class, 'technician_id'); }
    public function processedClaims(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(WarrantyClaim::class, 'processed_by'); }

}
