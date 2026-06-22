<?php
namespace App\Http\Controllers\Buyer;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Crop;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $buyerId    = Auth::id();
        $cartCount  = Cart::where('buyer_id',$buyerId)->sum('quantity');
        $orderCount = Order::where('buyer_id',$buyerId)->count();
        $totalSpent = Order::where('buyer_id',$buyerId)->where('status','!=','cancelled')->sum('total_amount');
        $recentOrders = Order::where('buyer_id',$buyerId)->with('items')->latest()->take(5)->get();
        $featured   = Crop::where('quantity','>',0)->with(['farmer','zone'])->latest()->take(4)->get();

        return view('buyer.dashboard', compact(
            'cartCount','orderCount','totalSpent','recentOrders','featured'
        ));
    }
}