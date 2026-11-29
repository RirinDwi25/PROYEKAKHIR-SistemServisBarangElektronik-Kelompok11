<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DeviceCategory extends Model
{
    use HasFactory;
    protected $table = 'device_categories';
    protected $fillable = ['name', 'description'];
    protected function casts(): array { return []; }
    public function devices(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Device::class, 'device_category_id'); }

}
