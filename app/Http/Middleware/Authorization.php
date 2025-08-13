<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Authorization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = $request->user();
            if (!Auth::check()) {
                return response()->json(['message' => 'Unauthenticated', 'user' => $user], 401);
            }
            if ($user->role !== 'company') {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            return $next($request);
        } catch (\Exception $e) {
            Log::error('Authorization error: ', [$e->getMessage()]);
            return $next($request);
        }
    }
}
