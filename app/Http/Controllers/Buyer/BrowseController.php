<?php
namespace App\Http\Controllers\Buyer;
use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;

class BrowseController extends Controller
{
    public function index() {
        $zones = DeliveryZone::all();
        return view('buyer.browse', compact('zones'));
    }

    public function search(Request $request) {
        $query  = Crop::where('quantity', '>', 0)->with(['farmer','zone']);

        if ($request->search) {
            $query->where(fn($q) =>
                $q->where('name','like','%'.$request->search.'%')
                  ->orWhere('description','like','%'.$request->search.'%')
            );
        }
        if ($request->zone) {
            $query->where('zone_id', $request->zone);
        }
        match($request->sort) {
            'price_low'  => $query->orderBy('price','asc'),
            'price_high' => $query->orderBy('price','desc'),
            default      => $query->latest(),
        };

        return response()->json($query->get());
    }
}