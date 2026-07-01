<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $user = \App\Models\User::find($_SESSION['user_id']);
        
        if (!$user || !$user->is_admin) {
            return redirect('/dashboard')->with('error', 'Accès réservé aux administrateurs');
        }

        return $next($request);
    }
}