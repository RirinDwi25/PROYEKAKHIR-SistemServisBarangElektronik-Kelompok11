<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class ServiceDiagnostic extends Model {
 protected $table = 'service_diagnostics';
 protected $fillable = ['service_order_id', 'technician_id', 'diagnosis', 'recommendation'];

 protected function casts(): array { return []; }
 public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(ServiceOrder::class,'service_order_id'); }
 public function technician(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(User::class,'technician_id'); }

}
