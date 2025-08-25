<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAddressComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isAddressComplete()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Address information is required',
                    'address_completed' => false,
                    'redirect' => '/profile'
                ], 422);
            }

            return redirect('/profile')->with('warning', 'Please complete your address information to continue.');
        }

        return $next($request);
    }
}
