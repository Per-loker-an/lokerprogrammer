<?php

use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\Authorization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/v1/profile', [ProfileController::class, 'profile'])->name('profile.show');
    Route::put('/v1/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/v1/company/{id}', [CompanyProfileController::class, 'update'])->name('company.update');

    Route::middleware(['auth:sanctum', Authorization::class])->group(function () {
        Route::get('/v1/jobs', [JobPostingController::class, 'getJobPostings'])->name('job.get');
        Route::post('/v1/jobs', [JobPostingController::class, 'postJob'])->name('job.post');
        Route::put('/v1/jobs/{id}', [JobPostingController::class, 'updateJobPosting'])->name('job.update');
        Route::put('/v1/jobs/close/{id}', [JobPostingController::class, 'closeJobPosting'])->name('job.close');
        Route::delete('/v1/jobs/{id}', [JobPostingController::class, 'deleteJobPosting'])->name('job.delete');
    });
});
Route::get('/v1/homepage', [HomePageController::class, 'index'])->name('home.index');
Route::get('/v1/homepage/{id}', [HomePageController::class, 'details'])->name('home.details');
Route::get('/v1/companies', [HomePageController::class, 'companies'])->name('company.list');


require __DIR__ . "/auth.php";
