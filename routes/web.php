<?php

use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
Route::get('/verify-otp', function (Request $request) {
    $email = $request->query('email', '');
    return view('auth.verify-otp', ['email' => $email]);
})->name('verify.otp.form');

// Route::middleware(['auth:sanctum', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
// });
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
