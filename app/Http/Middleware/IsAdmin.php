<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user has 'admin' role
        // Adjust this based on your user role implementation
        // Option 1: If you have 'role' column in users table
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin access only.');
        }

        // Option 2: If using relationships (e.g., roles table)
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized. Admin access only.');
        // }

        return $next($request);
    }
}
