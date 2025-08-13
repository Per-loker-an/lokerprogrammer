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
        if (!$request->user()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please login first.'
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to access admin panel.');
        }

        if ($request->user()->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }
            return redirect('/')->with('error', 'You do not have admin privileges.');
        }

        // Check if admin account is suspended
        if ($request->user()->is_suspended) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Account suspended. Contact system administrator.'
                ], 403);
            }
            return redirect('/')->with('error', 'Your admin account has been suspended.');
        }

        return $next($request);
    }
}
