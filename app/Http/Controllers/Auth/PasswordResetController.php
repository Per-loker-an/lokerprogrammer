<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function sendResetLinkEmail(Request $request): JsonResponse
    {
        $validate = $request->validate([
            'email' => 'required|string|email|max:255',
        ]);

        $user = User::where('email', $validate['email'])->first();

        if (!$user) {
            return response()->json([
                'message' => 'We have sent you an email with the password reset link if the email is registerd'
            ], 200);
        }

        $token = Str::random(60);
        $expiresAt = Carbon::now()->addMinutes(config('auth.passwords.users.expire'));

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => now(),
            ]
        );

        $resetUrl = config('app.frontend_url') . '/reset-password?token=' . $token . '&email=' . $request->email;

        try {
            Mail::send('emails.password-reset', ['resetUrl' => $resetUrl, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Your Password Reset Link');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'We have sent you an email with the password reset link if the email is registered'
        ], 200);
    }

    public function reset(Request $request): JsonResponse
    {
        $validate = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $passwordReset = DB::table('password_resets')
            ->where('email', $validate['email'])
            ->first();

        if (!$passwordReset || Hash::check($validate['token'], $passwordReset->token)) {
            return response()->json([
                'message' => 'Invalid token or email address'
            ], 400);
        }

        $expiresInMinutes = config('auth.passwords.users.expire');
        if (Carbon::parse($passwordReset->created_at)->addMinutes($expiresInMinutes)->isPast()) {
            DB::table('password_resets')->where('email', $validate['email'])->delete();
            return response()->json([
                'message' => 'This password reset token has expired'
            ], 400);
        }

        $user = User::where('email', $validate['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->password = Hash::make($validate['password']);
        $user->save();

        DB::table('password_resets')->where('email', $validate['email'])->delete();

        return response()->json([
            'message' => 'Your password has been successfully reset. You can now log in with your new password.'
        ], 200);
    }
}
