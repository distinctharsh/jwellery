<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Simple admin authentication - you can modify this as needed
        // For now, we'll use a simple session-based check
        if (!session('admin_authenticated')) {
            return redirect()->route('admin.login')->with('error', 'Please login to access admin panel.');
        }

        return $next($request);
    }
}
