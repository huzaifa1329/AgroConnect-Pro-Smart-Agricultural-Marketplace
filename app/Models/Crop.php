<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'farmer_id','zone_id','name','description',
        'price','quantity','harvest_date','image'
    ];

    public function farmer() {
        return $this->belongsTo(User::class, 'farmer_id');
    }
    public function zone() {
        return $this->belongsTo(DeliveryZone::class);
    }
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }
    public function cartItems() {
        return $this->hasMany(Cart::class);
    }
}