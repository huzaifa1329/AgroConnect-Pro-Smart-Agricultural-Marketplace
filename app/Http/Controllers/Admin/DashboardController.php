<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Crop;
use App\Models\Order;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index() {
        $totalFarmers  = User::where('role','farmer')->count();
        $totalBuyers   = User::where('role','buyer')->count();
        $totalOrders   = Order::count();
        $totalCrops    = Crop::count();
        $totalRevenue  = Order::where('status','!=','cancelled')->sum('total_amount');
        $pendingOrders = Order::where('status','pending')->count();

        $chartData = Order::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_amount) as revenue')
            ->where('created_at','>=',now()->subDays(7))
            ->groupBy('date')->orderBy('date')->get();

        $topCrops = OrderItem::with('crop')
            ->selectRaw('crop_id, SUM(quantity) as total_sold')
            ->groupBy('crop_id')->orderByDesc('total_sold')->take(5)->get();

        $recentOrders = Order::with(['buyer','items'])
            ->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'totalFarmers','totalBuyers','totalOrders','totalCrops',
            'totalRevenue','pendingOrders','chartData','topCrops','recentOrders'
        ));
    }
}