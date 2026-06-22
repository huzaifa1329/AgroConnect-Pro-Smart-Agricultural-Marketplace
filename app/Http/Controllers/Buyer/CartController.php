<?php
namespace App\Http\Controllers\Buyer;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Crop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index() {
        $cartItems = Cart::where('buyer_id', Auth::id())
            ->with(['crop.zone','crop.farmer'])->get();
        $total = $cartItems->sum(fn($i) => $i->crop->price * $i->quantity);
        return view('buyer.cart', compact('cartItems','total'));
    }

    public function add(Request $request) {
        $crop = Crop::findOrFail($request->crop_id);
        $qty  = max(1, intval($request->quantity));

        if ($crop->quantity < $qty) {
            return response()->json(['success'=>false,'message'=>'Not enough stock']);
        }

        $item = Cart::where('buyer_id', Auth::id())
                    ->where('crop_id', $request->crop_id)->first();

        if ($item) {
            $item->increment('quantity', $qty);
        } else {
            Cart::create(['buyer_id'=>Auth::id(),'crop_id'=>$request->crop_id,'quantity'=>$qty]);
        }

        $cartCount = Cart::where('buyer_id', Auth::id())->sum('quantity');
        return response()->json(['success'=>true,'cart_count'=>$cartCount]);
    }

    public function update(Request $request) {
        $item = Cart::where('id', $request->cart_id)
                    ->where('buyer_id', Auth::id())->firstOrFail();
        $item->update(['quantity' => max(1, intval($request->quantity))]);
        $cartCount = Cart::where('buyer_id', Auth::id())->sum('quantity');
        return response()->json(['success'=>true,'cart_count'=>$cartCount]);
    }

    public function remove(Request $request) {
        Cart::where('id', $request->cart_id)
            ->where('buyer_id', Auth::id())->delete();
        $cartCount = Cart::where('buyer_id', Auth::id())->sum('quantity');
        return response()->json(['success'=>true,'cart_count'=>$cartCount]);
    }
}