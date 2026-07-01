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
    
    public function registerWeb(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|unique:users|regex:/^[0-9]{9}$/',
            'pin_code' => 'required|string|size:4'
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
            'phone.regex' => 'Le numéro de téléphone doit contenir 9 chiffres.',
            'pin_code.required' => 'Le code PIN est obligatoire.',
            'pin_code.string' => 'Le code PIN doit être une chaîne de caractères.',
            'pin_code.size' => 'Le code PIN doit contenir exactement 4 chiffres.',
        ]);

        $phoneWithCode = '+243' . $request->phone;

        $user = User::create([
            'name' => $request->name,
            'phone' => $phoneWithCode,
            'pin_code' => Hash::make($request->pin_code),
            'is_admin' => false
        ]);

        Wallet::create([
            'user_id' => $user->id,
            'account_number' => 'MM' . str_pad($user->id, 8, '0', STR_PAD_LEFT),
            'balance_cdf' => 0,
            'balance_usd' => 0
        ]);

        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['is_admin'] = $user->is_admin;

        return redirect('/dashboard')->with('success', 'Compte créé avec succès');
    }

    public function loginWeb(Request $request)
    {
        $request->validate([
            'phone' => 'required|regex:/^[0-9]{9}$/',
            'pin_code' => 'required|string|size:4'
        ], [
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.regex' => 'Le numéro de téléphone doit contenir 9 chiffres.',
            'pin_code.required' => 'Le code PIN est obligatoire.',
            'pin_code.string' => 'Le code PIN doit être une chaîne de caractères.',
            'pin_code.size' => 'Le code PIN doit contenir exactement 4 chiffres.',
        ]);

        $phoneWithCode = '+243' . $request->phone;
        $user = User::where('phone', $phoneWithCode)->first();

        if (!$user || !Hash::check($request->pin_code, $user->pin_code)) {
            return back()->withErrors([
                'phone' => 'Téléphone ou PIN incorrect.'
            ])->withInput();
        }

        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['is_admin'] = $user->is_admin;

        if ($user->is_admin) {
            return redirect('/admin/dashboard')->with('success', 'Bienvenue Admin');
        }

        return redirect('/dashboard')->with('success', 'Connecté avec succès');
    }

    public function logout(Request $request)
    {
        session_unset();
        session_destroy();
        
        return redirect('/login')->with('success', 'Déconnecté avec succès');
    }
}