<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:60,1'])->group(function () {
    Route::post('/v1/login', [LoginController::class, 'login'])->name('api.login');
    Route::post('/v1/register', [RegisterController::class, 'employeeRegister'])->name('register.employee');
    Route::post('/v1/register-company', [RegisterController::class, 'companyRegister'])->name('register.company');
    Route::post('/v1/verify-otp', [EmailVerificationController::class, 'verify'])->name('verify-otp');
    Route::post('/v1/resend-otp', [EmailVerificationController::class, 'resendOtp'])->name('resend-otp');
    Route::post('/v1/logout', [LoginController::class, 'logout'])->middleware(['auth:sanctum'])->name('logout');
});

Route::prefix('auth')->group(function () {
    Route::post('/admin-login', [LoginController::class, 'adminLogin'])->name('admin.login');
});
