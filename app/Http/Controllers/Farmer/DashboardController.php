<?php
namespace App\Http\Controllers\Farmer;
use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $farmerId  = Auth::id();
        $cropCount = Crop::where('farmer_id', $farmerId)->count();

        $orderStats = OrderItem::whereHas('crop', fn($q) => $q->where('farmer_id', $farmerId))
            ->selectRaw('COUNT(DISTINCT order_id) as total, SUM(price*quantity) as revenue')
            ->first();

        $recentCrops = Crop::where('farmer_id', $farmerId)
            ->with('zone')->latest()->take(4)->get();

        $recentOrders = Order::whereHas('items.crop', fn($q) => $q->where('farmer_id', $farmerId))
            ->with(['buyer','items.crop'])->latest()->take(6)->get();

        return view('farmer.dashboard', compact(
            'cropCount','orderStats','recentCrops','recentOrders'
        ));
    }
}