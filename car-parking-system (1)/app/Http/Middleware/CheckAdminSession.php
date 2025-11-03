<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ Check if admin session exists
        if (!session()->has('admin')) {
            // Redirect to login if admin session not found
            return redirect()
                ->route('login')
                ->with('error', 'Please log in to access the admin panel.');
        }

        // ✅ Continue to next request
        return $next($request);
    }
}
