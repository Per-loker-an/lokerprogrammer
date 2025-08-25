<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OTP;
use App\Models\User;
use App\Service\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public $otpService;
    public function __construct()
    {
        $this->otpService = new OtpService();
    }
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
                    'role' => $user->role,
                ], 200);
            } else {   
                return response()->json([
                    'message' => 'Invalid OTP or OTP expired'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Email verification failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Something went wrong. Please try again later',
            ], 500);
        }
    }

    public function resendOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $this->otpService->sendOtp('email',$user)) {
            return response()->json([
                'message' => 'OTP resent successfully. Please check your email.'
            ], 200);
        }

        return response()->json([
            'message' => 'Failed to resend OTP. Please try again later.'
        ], 500);
    }
}
