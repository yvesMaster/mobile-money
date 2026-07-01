<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RechargeController extends Controller
{
    public function index()
    {
        $token = request()->query('token');
        
        if (!$token) {
            return redirect('/login');
        }
        
        $data = explode('|', base64_decode($token));
        $userId = $data[0] ?? null;
        
        if (!$userId) {
            return redirect('/login');
        }
        
        return view('recharge.index');
    }
}