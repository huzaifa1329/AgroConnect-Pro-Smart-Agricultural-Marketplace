<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request) {
        $query = User::where('role','!=','admin');
        if ($request->role)   $query->where('role', $request->role);
        if ($request->search) $query->where(fn($q) =>
            $q->where('name','like','%'.$request->search.'%')
              ->orWhere('email','like','%'.$request->search.'%')
        );
        $users = $query->latest()->get();
        return view('admin.manage_users', compact('users'));
    }

    public function toggle(User $user) {
        $user->update(['status' => $user->status==='active' ? 'banned' : 'active']);
        return back()->with('success', 'User status updated.');
    }

    public function destroy(User $user) {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}