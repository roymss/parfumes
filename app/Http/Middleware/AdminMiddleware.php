<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in AND is the designated admin
        if (Auth::check() && Auth::user()->email === 'admin@essence.com') {
            return $next($request);
        }

        // If not admin, redirect to profile with unauthorized message
        return redirect()->route('profile')->with('toast', 'UNAUTHORIZED ACCESS: ADMIN ONLY');
    }
}
