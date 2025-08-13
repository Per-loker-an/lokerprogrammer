<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\Authorization;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function () {

    Route::middleware('throttle:60,1')->controller(HomePageController::class)->group(function () {
        Route::get('/homepage', 'index')->name('home.index');
        Route::get('/homepage/{id}', 'details')->name('home.details');
        Route::get('/companies', 'companies')->name('company.list');
        Route::get('/jobs/count-per-category', 'jobsCountPerCategory')->name('job.countPerCategory');
    });

    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/company/{id}', [CompanyProfileController::class, 'update'])->name('company.update');

        Route::controller(JobPostingController::class)
            ->middleware(Authorization::class)
            ->prefix('jobs')
            ->name('job.')
            ->group(function () {
                Route::get('/', 'getJobPostings')->name('get');
                Route::post('/', 'postJob')->name('post');
                Route::put('/{id}', 'updateJobPosting')->name('update');
                Route::put('/close/{id}', 'closeJobPosting')->name('close');
                Route::delete('/{id}', 'deleteJobPosting')->name('delete');
            });

        Route::get('/dashboard-data', [ProfileController::class, 'dashboard'])->name('dashboard.data');
    });

    Route::middleware(['auth:sanctum', AdminMiddleware::class])->prefix('admin')->name('admin.api.')->group(function () {
        Route::get('/stats', [AdminController::class, 'getDashboardStats'])->name('stats');
        Route::get('/activities', [AdminController::class, 'getRecentActivities'])->name('activities');

        Route::get('/users', [AdminController::class, 'getUsers'])->name('users.index');
        Route::get('/users/{id}', [AdminController::class, 'getUserDetails'])->name('users.show');
        Route::patch('/users/{id}/toggle-suspension', [AdminController::class, 'toggleUserSuspension'])->name('users.toggle-suspension');
        Route::post('/users/bulk-action', [AdminController::class, 'bulkUserAction'])->name('users.bulk-action');

        Route::get('/jobs', [AdminController::class, 'getJobPostings'])->name('jobs.index');
        Route::get('/jobs/{id}', [AdminController::class, 'getJobDetails'])->name('jobs.show');
        Route::patch('/jobs/{id}/toggle-flag', [AdminController::class, 'toggleJobFlag'])->name('jobs.toggle-flag');
        Route::patch('/jobs/{id}/force-close', [AdminController::class, 'forceCloseJob'])->name('jobs.force-close');
        Route::delete('/jobs/{id}', [AdminController::class, 'deleteJob'])->name('jobs.delete');
        Route::post('/jobs/bulk-action', [AdminController::class, 'bulkJobAction'])->name('jobs.bulk-action');
    });

});

require __DIR__ . "/auth.php";
