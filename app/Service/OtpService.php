<?php

namespace App\Service;

use App\Mail\OtpEmail;
use App\Models\OTP;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function sendOtp(string $type, User $user): bool
    {
        try {
            switch ($type) {
                case 'email':
                    $otpType = 'email';
                    break;
                case 'phone_verification':
                    $otpType = 'phone_verification';
                    break;
                case 'reset_password':
                    $otpType = 'reset_password';
                    break;

                default:
                    throw new \Exception('Invalid OTP type');
            }

            $code = rand(100000, 999999);
            OTP::create([
                'user_id' => $user->id,
                'otp_code' => Hash::make($code),
                'expires_at' => now()->addMinutes(10),
                'otp_type' => $otpType
            ]);

            Mail::to($user->email)->send(new OtpEmail($code));

            return true;
        } catch (\Exception $e) {
            Log::error('OTP Sending Failed: ' . $e->getMessage());
            return false;
        }
    }
}
