<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        try {
            $validate = $request->validate([
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:8',
            ]);

            if (Auth::attempt(['email' => $validate['email'], 'password' => $validate['password']])) {
                $user = Auth::user();
                $token = $user->createToken('login')->plainTextToken;
                return response()->json([
                    'message' => 'Login successful',
                    'role' => $user->role,
                    'token' => $token,
                ]);
            }
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        } catch (\Exception $e) {
            Log::error('login failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later'
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            Auth::user()->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logout successful'
            ], 200);
        } catch (\Exception $e) {
            Log::error('logout failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later'
            ], 500);
        }
    }
}
