<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function crops() {
        return $this->hasMany(Crop::class, 'farmer_id');
    }
    public function orders() {
        return $this->hasMany(Order::class, 'buyer_id');
    }
    public function cartItems() {
        return $this->hasMany(Cart::class, 'buyer_id');
    }
   
}
