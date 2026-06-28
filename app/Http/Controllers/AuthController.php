<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|unique:users|regex:/^[0-9]{9}$/',
            'pin_code' => 'required|string|size:4'
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'pin_code' => Hash::make($request->pin_code)
        ]);
        
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'account_number' => 'MM' . str_pad($user->id, 8, '0', STR_PAD_LEFT)
        ]);
        
        return response()->json(['success' => true, 'user' => $user]);
    }
    
    public function login(Request $request)
    {
        $user = User::where('phone', $request->phone)->first();
        
        if (!$user || !Hash::check($request->pin_code, $user->pin_code)) {
            return response()->json(['error' => 'Téléphone ou PIN incorrect'], 401);
        }
        
        return response()->json([
            'success' => true,
            'phone' => $user->phone,
            'name' => $user->name
        ]);
    }

    public function logout(Request $request)
    {
        return response()->json(['success' => true]);
    }
}