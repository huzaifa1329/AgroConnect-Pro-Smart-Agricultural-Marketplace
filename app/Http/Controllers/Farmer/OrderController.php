<?php
namespace App\Http\Controllers\Farmer;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::whereHas('items.crop', fn($q) => $q->where('farmer_id', Auth::id()))
            ->with(['buyer','zone','items.crop'])
            ->latest()->get();
        return view('farmer.my_orders', compact('orders'));
    }
}