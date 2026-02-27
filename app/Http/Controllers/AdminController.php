<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Colocation;

class AdminController extends Controller
{
    
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }
    
    public function togleUser(Request $request)
    {
        $user = User::find($request->user_id);
        if ($user) {
            $currentStatus = strtolower((string) ($user->status ?? 'active'));
            $user->status = $currentStatus === 'active' ? 'Banned' : 'Active';
            $user->save();
        }
        return redirect()->back();
    }
    
    public function colocations()
    {
        $colocations = Colocation::all();
        return view('admin.colocations', compact('colocations'));
    }
}
