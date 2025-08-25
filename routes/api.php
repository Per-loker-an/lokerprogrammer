<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\Authorization;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function () {
    // Public category routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}/jobs', [CategoryController::class, 'getJobsByCategory']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);

    // Public homepage routes with enhanced filtering and sorting
    Route::middleware('throttle:60,1')->controller(HomePageController::class)->group(function () {
        Route::get('/homepage', 'index')->name('home.index');
        Route::get('/homepage/{id}', 'details')->name('home.details')->middleware('auth:sanctum');
        Route::get('/companies', 'companies')->name('company.list');

        // Enhanced category and filtering endpoints
        Route::get('/jobs/count-per-category', 'jobsCountPerCategory')->name('job.countPerCategory');
        Route::get('/filter-options', 'getFilterOptions')->name('filter.options');
        Route::get('/search-suggestions', 'getSearchSuggestions')->name('search.suggestions');
    });

    // Authenticated routes
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        // Profile management
        Route::get('/profile', [ProfileController::class, 'profile']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::put('/profile/address', [ProfileController::class, 'updateAddress']);
        Route::get('/profile/address-check', [ProfileController::class, 'checkAddressComplete']);

        // Company profile management
        Route::put('/company/{id}', [CompanyProfileController::class, 'update'])->name('company.update');

        // Job management
        Route::get('/job-categories', [JobPostingController::class, 'getCategories']);
        Route::get('/jobs/{id}/details', [JobPostingController::class, 'getJobDetails']);
        Route::post('/jobs/search-by-category', [JobPostingController::class, 'searchJobsByCategory']);

        // Job posting CRUD with authorization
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

        // Dashboard data
        Route::get('/dashboard-data', [ProfileController::class, 'dashboard'])->name('dashboard.data');
    });

    // Admin routes
    Route::middleware(['auth:sanctum', AdminMiddleware::class])->prefix('admin')->name('admin.api.')->group(function () {
        // Dashboard stats
        Route::get('/stats', [AdminController::class, 'getDashboardStats'])->name('stats');
        Route::get('/activities', [AdminController::class, 'getRecentActivities'])->name('activities');

        // User management
        Route::get('/users', [AdminController::class, 'getUsers'])->name('users.index');
        Route::get('/users/{id}', [AdminController::class, 'getUserDetails'])->name('users.show');
        Route::patch('/users/{id}/toggle-suspension', [AdminController::class, 'toggleUserSuspension'])->name('users.toggle-suspension');
        Route::post('/users/bulk-action', [AdminController::class, 'bulkUserAction'])->name('users.bulk-action');

        // Job management
        Route::get('/jobs', [AdminController::class, 'getJobPostings'])->name('jobs.index');
        Route::get('/jobs/{id}', [AdminController::class, 'getJobDetails'])->name('jobs.show');
        Route::patch('/jobs/{id}/toggle-flag', [AdminController::class, 'toggleJobFlag'])->name('jobs.toggle-flag');
        Route::patch('/jobs/{id}/force-close', [AdminController::class, 'forceCloseJob'])->name('jobs.force-close');
        Route::delete('/jobs/{id}', [AdminController::class, 'deleteJob'])->name('jobs.delete');
        Route::post('/jobs/bulk-action', [AdminController::class, 'bulkJobAction'])->name('jobs.bulk-action');

        // Analytics
        Route::get('/category-stats', [AdminController::class, 'getCategoryStats']);
        Route::get('/jobs-by-category', [AdminController::class, 'getJobsByCategory']);

        // Category management (admin only)
        Route::get('/categories', [CategoryController::class, 'adminIndex'])->name('categories.adminIndex');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('/categories/bulk-delete', [CategoryController::class, 'bulkDelete']);
    });
});

require __DIR__ . "/auth.php";
