<?php
namespace App\Http\Controllers\Buyer;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index() {
        $cartItems = Cart::where('buyer_id', Auth::id())
            ->with(['crop.zone','crop.farmer'])->get();

        if ($cartItems->isEmpty()) return redirect()->route('buyer.browse');

        $zones = DeliveryZone::all();
        $total = $cartItems->sum(fn($i) => $i->crop->price * $i->quantity);
        return view('buyer.checkout', compact('cartItems','zones','total'));
    }

    public function store(Request $request) {
        $request->validate(['zone_id' => 'required|exists:delivery_zones,id']);

        $cartItems = Cart::where('buyer_id', Auth::id())
            ->with('crop')->get();

        if ($cartItems->isEmpty()) return redirect()->route('buyer.browse');

        DB::beginTransaction();
        try {
            $total = $cartItems->sum(fn($i) => $i->crop->price * $i->quantity);

            $order = Order::create([
                'buyer_id'     => Auth::id(),
                'zone_id'      => $request->zone_id,
                'total_amount' => $total,
                'status'       => 'pending',
            ]);

            foreach ($cartItems as $item) {
                if ($item->crop->quantity < $item->quantity) {
                    throw new \Exception("'{$item->crop->name}' stock insufficient.");
                }
                OrderItem::create([
                    'order_id' => $order->id,
                    'crop_id'  => $item->crop_id,
                    'quantity' => $item->quantity,
                    'price'    => $item->crop->price,
                ]);
                $item->crop->decrement('quantity', $item->quantity);
            }

            Cart::where('buyer_id', Auth::id())->delete();
            DB::commit();

            return redirect()->route('buyer.orders.confirm', $order->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}