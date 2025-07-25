<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OTP;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public function verify(Request $request): JsonResponse
    {
        try {
            $validate = $request->validate([
                'email' => 'required|email',
                'otp' => 'required|integer|max_digits:6'
            ]);

            $user = User::where('email', $validate['email'])->first();

            $verify = OTP::where('user_id', $user->id)
                ->where('otp_type', 'email')
                ->where('expires_at', '>', now())
                ->first();

            if ($verify && Hash::check($validate['otp'], $verify->otp_code)) {
                $user->markEmailAsVerified();
                $token = $user->createToken('register')->plainTextToken;
                $verify->delete();
                return response()->json([
                    'message' => 'Email verified successfully',
                    'token' => $token,
                ], 200);
            }

            return response()->json([
                'message' => 'Invalid OTP or OTP expired'
            ], 400);
        } catch (\Exception $e) {
            Log::error('Email verification failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later',
            ], 500);
        }
    }
}
