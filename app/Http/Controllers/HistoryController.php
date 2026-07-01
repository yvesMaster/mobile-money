<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }
        return view('history.index');
    }
}