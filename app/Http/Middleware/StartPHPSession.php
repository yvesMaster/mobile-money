<?php

namespace App\Http\Middleware;

use Closure;

class StartPHPSession
{
    public function handle($request, Closure $next)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $next($request);
    }
}