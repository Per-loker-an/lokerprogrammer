<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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

                // Check if user is suspended
                if ($user->is_suspended) {
                    Auth::logout();
                    return response()->json([
                        'message' => 'Account suspended. Contact administrator for assistance.',
                    ], 403);
                }

                $token = $user->createToken('login')->plainTextToken;

                $response = [
                    'user' => $user->name,
                    'role' => $user->role,
                    'token' => $token,
                ];

                // Add redirect URL for admin users
                if ($user->role === 'admin') {
                    $response['redirect'] = '/admin/dashboard';
                }

                Log::info('User logged in successfully', ['user_id' => $user->id, 'role' => $user->role]);

                return response()->json($response);
            }

            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        } catch (\Exception $e) {
            Log::error('Login failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later'
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            Log::info('User logged out', ['user_id' => $user->id]);

            $user->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logout successful'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Logout failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later'
            ], 500);
        }
    }

    // Admin login method (optional - if you want separate admin login)
    public function adminLogin(Request $request): JsonResponse
    {
        try {
            $validate = $request->validate([
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:8',
            ]);

            if (Auth::attempt(['email' => $validate['email'], 'password' => $validate['password']])) {
                $user = Auth::user();

                // Check if user is admin
                if ($user->role !== 'admin') {
                    Auth::logout();
                    return response()->json([
                        'message' => 'Admin access required.',
                    ], 403);
                }

                // Check if admin is suspended
                if ($user->is_suspended) {
                    Auth::logout();
                    return response()->json([
                        'message' => 'Admin account suspended.',
                    ], 403);
                }

                $token = $user->createToken('admin-login')->plainTextToken;

                Log::info('Admin logged in successfully', ['user_id' => $user->id]);

                return response()->json([
                    'user' => $user->name,
                    'role' => $user->role,
                    'token' => $token,
                    'redirect' => '/admin/dashboard'
                ]);
            }

            return response()->json([
                'message' => 'Invalid admin credentials',
            ], 401);
        } catch (\Exception $e) {
            Log::error('Admin login failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later'
            ], 500);
        }
    }
}
