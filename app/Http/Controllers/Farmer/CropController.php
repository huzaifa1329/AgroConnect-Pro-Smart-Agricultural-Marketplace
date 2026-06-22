<?php
namespace App\Http\Controllers\Farmer;
use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CropController extends Controller
{
    public function index() {
        $crops = Crop::where('farmer_id', Auth::id())->with('zone')->latest()->get();
        return view('farmer.my_crops', compact('crops'));
    }

    public function create() {
        $zones = DeliveryZone::all();
        return view('farmer.add_crop', compact('zones'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:100',
            'price'    => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:1',
            'image'    => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('crops', 'public');
        }

        Crop::create([
            'farmer_id'    => Auth::id(),
            'zone_id'      => $request->zone_id,
            'name'         => $request->name,
            'description'  => $request->description,
            'price'        => $request->price,
            'quantity'     => $request->quantity,
            'harvest_date' => $request->harvest_date,
            'image'        => $imagePath,
        ]);

        return redirect()->route('farmer.crops')
               ->with('success', 'Crop added successfully!');
    }

    public function edit(Crop $crop) {
        if ($crop->farmer_id !== Auth::id()) abort(403);
        $zones = DeliveryZone::all();
        return view('farmer.edit_crop', compact('crop','zones'));
    }

    public function update(Request $request, Crop $crop) {
        if ($crop->farmer_id !== Auth::id()) abort(403);
        $request->validate([
            'name'     => 'required|string|max:100',
            'price'    => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:1',
            'image'    => 'nullable|image|max:2048',
        ]);

        $imagePath = $crop->image;
        if ($request->hasFile('image')) {
            if ($crop->image) Storage::disk('public')->delete($crop->image);
            $imagePath = $request->file('image')->store('crops', 'public');
        }

        $crop->update([
            'zone_id'      => $request->zone_id,
            'name'         => $request->name,
            'description'  => $request->description,
            'price'        => $request->price,
            'quantity'     => $request->quantity,
            'harvest_date' => $request->harvest_date,
            'image'        => $imagePath,
        ]);

        return redirect()->route('farmer.crops')
               ->with('success', 'Crop updated!');
    }

    public function destroy(Crop $crop) {
        if ($crop->farmer_id !== Auth::id()) abort(403);
        if ($crop->image) Storage::disk('public')->delete($crop->image);
        $crop->delete();
        return redirect()->route('farmer.crops')
               ->with('success', 'Crop deleted!');
    }
}