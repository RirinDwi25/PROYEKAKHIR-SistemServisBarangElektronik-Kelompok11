<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Payment extends Model {
 protected $table = 'payments';
 protected $fillable = ['service_order_id', 'invoice_number', 'service_fee', 'spare_part_fee', 'amount', 'method', 'proof_path', 'status', 'paid_at', 'verified_by', 'revision'];
 protected $hidden = ['proof_path'];
 protected function casts(): array { return ['service_fee'=>'decimal:2', 'spare_part_fee'=>'decimal:2', 'amount'=>'decimal:2', 'paid_at'=>'datetime','revision'=>'integer']; }
 public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceOrder::class,'service_order_id'); }
 public function verifier(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'verified_by'); }
 public function histories(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(PaymentHistory::class,'payment_id'); }
 public function proofs(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(PaymentProof::class); }
 public function scopePaid(Builder $query): Builder { return $query->where('status','paid'); }
}
