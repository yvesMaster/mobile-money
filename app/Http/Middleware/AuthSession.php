<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }
        return $next($request);
    }
}