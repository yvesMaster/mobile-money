<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }
    
    public function changePin(Request $request)
    {
        $user = User::where('phone', $request->phone)->first();
        
        if (!$user || !Hash::check($request->old_pin, $user->pin_code)) {
            return response()->json(['error' => 'Ancien PIN incorrect'], 401);
        }
        
        $user->pin_code = Hash::make($request->new_pin);
        $user->save();
        
        return response()->json(['success' => true]);
    }
}