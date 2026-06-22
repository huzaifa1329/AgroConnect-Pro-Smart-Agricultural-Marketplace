<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Crop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CropController extends Controller
{
    public function index(Request $request) {
        $query = Crop::with(['farmer','zone']);
        if ($request->search) {
            $query->where(fn($q) =>
                $q->where('name','like','%'.$request->search.'%')
                  ->orWhereHas('farmer', fn($q2) =>
                    $q2->where('name','like','%'.$request->search.'%'))
            );
        }
        $crops = $query->latest()->get();
        return view('admin.manage_crops', compact('crops'));
    }

    public function destroy(Crop $crop) {
        if ($crop->image) Storage::disk('public')->delete($crop->image);
        $crop->delete();
        return back()->with('success', 'Crop deleted.');
    }
}