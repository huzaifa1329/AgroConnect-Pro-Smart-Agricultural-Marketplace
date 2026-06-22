<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table  = 'cart';
    protected $fillable = ['buyer_id','crop_id','quantity'];

    public function crop() {
        return $this->belongsTo(Crop::class);
    }
    public function buyer() {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}