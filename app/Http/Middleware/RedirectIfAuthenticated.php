<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next, ...$guards)
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Direct ke dashboard atau path lain sesuai kebutuhanmu
                return redirect('/dashboard');
                // Atau jika kamu punya route bernama:
                // return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
