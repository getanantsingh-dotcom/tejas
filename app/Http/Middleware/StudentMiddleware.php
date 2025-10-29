<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Please login first.');
        }

        if (Auth::user()->role !== 'student') {
            abort(403, 'Unauthorized. Students only.');
        }

        return $next($request);
    }
}
