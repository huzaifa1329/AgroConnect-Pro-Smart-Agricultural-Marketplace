<?php
namespace App\Http\Controllers\Buyer;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::where('buyer_id', Auth::id())
            ->with(['zone','items'])->latest()->get();
        return view('buyer.my_orders', compact('orders'));
    }

    public function show(Order $order) {
        if ($order->buyer_id !== Auth::id()) abort(403);
        $order->load(['zone','items.crop.farmer']);
        return view('buyer.order_detail', compact('order'));
    }

    public function confirm($id) {
        $order = Order::where('id',$id)
            ->where('buyer_id', Auth::id())
            ->with(['zone','items.crop.farmer'])->firstOrFail();
        return view('buyer.order_confirm', compact('order'));
    }
}