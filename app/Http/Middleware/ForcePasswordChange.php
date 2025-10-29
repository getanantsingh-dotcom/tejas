<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // agar user logged in hai aur abhi tak password change nahi kiya
        if (Auth::check() && Auth::user()->force_password_change) {
            // exclude the password change page itself
            if (!$request->routeIs('password.first-change') && !$request->routeIs('password.first-change.update')) {
                return redirect()->route('password.first-change');
            }
        }

        return $next($request);
    }
}
