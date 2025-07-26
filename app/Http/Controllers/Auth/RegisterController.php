<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Service\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{

    public $otpService;
    public function __construct()
    {
        $this->otpService = new OtpService();
    }
    public function employeeRegister(Request $request): JsonResponse
    {
        try {
            $validate = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:8',
                'password_confirmation' => 'required|string|min:8|same:password',
                'provinsi' => 'required|string|max:255',
                'kabupaten' => 'required|string|max:255',
                'kecamatan' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'postal_code' => 'required|string|max:20'
            ]);

            $user = User::create([
                'name' => $validate['name'],
                'email' => $validate['email'],
                'password' => Hash::make($validate['password']),
                'role' => 'employee',
                'provinsi' => $validate['provinsi'],
                'kabupaten' => $validate['kabupaten'],
                'kecamatan' => $validate['kecamatan'],
                'address' => $validate['address'],
                'postal_code' => $validate['postal_code'],
            ]);

            if ($this->otpService->sendOtp('email',$user)) {
                return response()->json([
                    'message' => 'Registration successful. Please check your email for the OTP.',
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Registration successful, but failed to send OTP. Please try again later.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Registration Failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Registration failed. Please try again later.'
            ], 500);
        }
    }

    public function companyRegister(Request $request): JsonResponse
    {
        try {
            $validate = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:8',
                'password_confirmation' => 'required|string|min:8|same:password',
                'provinsi' => 'required|string|max:255',
                'kabupaten' => 'required|string|max:255',
                'kecamatan' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'postal_code' => 'required|string|max:20',
            ]);

            $user = User::create([
                'name' => $validate['name'],
                'email' => $validate['email'],
                'password' => Hash::make($validate['password']),
                'role' => 'company',
                'provinsi' => $validate['provinsi'],
                'kabupaten' => $validate['kabupaten'],
                'kecamatan' => $validate['kecamatan'],
                'address' => $validate['address'],
                'postal_code' => $validate['postal_code'],
            ]);


            $user->companyProfile()->create([
                'company_name' => $validate['company_name'],
            ]);

            if ($this->otpService->sendOtp('email',$user)) {
                return response()->json([
                    'message' => 'Registration successful. Please check your email for the OTP.',
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Registration successful, but failed to send OTP. Please try again later.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Registration Failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Registration failed. Please try again later.'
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
