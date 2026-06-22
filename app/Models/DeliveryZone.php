<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    protected $fillable = ['name', 'city'];

    public function crops() {
        return $this->hasMany(Crop::class, 'zone_id');
    }
    public function orders() {
        return $this->hasMany(Order::class, 'zone_id');
    }
}
