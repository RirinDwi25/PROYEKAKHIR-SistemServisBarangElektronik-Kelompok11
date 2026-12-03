<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PaymentProof extends Model {
 public $incrementing=false;
 protected $keyType='string';
 protected $fillable=['id','payment_id','uploaded_by','mime','size','sha256','content_base64'];
 protected $hidden=['content_base64','sha256'];
 protected function casts(): array {return ['size'=>'integer'];}
 public function payment(): \Illuminate\Database\Eloquent\Relations\BelongsTo {return $this->belongsTo(Payment::class);}
}
