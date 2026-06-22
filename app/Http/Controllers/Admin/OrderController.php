<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request) {
        $query = Order::with(['buyer','zone','items']);
        if ($request->status) $query = $query->where('status', $request->status);
        $orders = $query->latest()->get();
        $counts = Order::selectRaw('status, COUNT(*) as cnt')->groupBy('status')->pluck('cnt','status');
        return view('admin.manage_orders', compact('orders','counts'));
    }

    public function update(Request $request, Order $order) {
        $request->validate(['status'=>'required|in:pending,shipped,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated!');
    }
}
