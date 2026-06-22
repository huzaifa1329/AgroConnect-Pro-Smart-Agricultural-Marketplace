<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['buyer_id','zone_id','total_amount','status'];

    public function buyer() {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    public function zone() {
        return $this->belongsTo(DeliveryZone::class);
    }
    public function items() {
        return $this->hasMany(OrderItem::class);
    }
}