<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class PaymentHistory extends Model {
 protected $table = 'payment_histories';
 protected $fillable = ['payment_id', 'old_status', 'new_status', 'reason', 'changed_by','before_data','after_data'];

 protected $hidden=['before_data','after_data'];
 protected function casts(): array { return ['before_data'=>'array','after_data'=>'array']; }
 public function payment(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Payment::class,'payment_id'); }
 public function actor(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'changed_by'); }

}
