<?php

namespace App\Http\Middleware;

use Closure;

class ForcePasswordChange
{
    public function handle($request, Closure $next)
    {
        if (
            auth()->check() &&
            auth()->user()->must_change_password &&
            !$request->is('change-password') &&
            !$request->is('logout')
        ) {
            return redirect('/change-password');
        }

        return $next($request);
    }
    
}