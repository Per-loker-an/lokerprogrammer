<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminMiddleware;
use App\Models\User;
use App\Models\JobPosting;
use App\Models\CompanyProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard page
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Dashboard stats API
    public function getDashboardStats(): JsonResponse
    {
        try {
            $cacheKey = 'admin.dashboard.stats';
            $cacheDuration = 300; // 5 minutes

            $stats = Cache::remember($cacheKey, $cacheDuration, function () {
                return [
                    'total_users' => User::count(),
                    'total_programmers' => User::where('role', 'employee')->count(),
                    'total_companies' => User::where('role', 'company')->count(),
                    'total_jobs' => JobPosting::count(),
                    'active_jobs' => JobPosting::where('status', 'open')->count(),
                    'suspicious_jobs' => JobPosting::where('is_flagged', true)->count(),
                    'jobs_this_month' => JobPosting::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count(),
                    'users_this_month' => User::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count(),
                ];
            });

            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Admin dashboard stats failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load dashboard stats'], 500);
        }
    }

    // Get all users with pagination and filtering
    public function getUsers(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'search' => 'nullable|string|max:255',
                'role' => 'nullable|string|in:employee,company,admin',
                'status' => 'nullable|string|in:active,suspended',
                'sort_by' => 'nullable|string|in:name,email,created_at,role',
                'sort_order' => 'nullable|string|in:asc,desc',
            ]);

            $query = User::with(['companyProfile'])
                ->select(['id', 'name', 'email', 'role', 'email_verified_at', 'created_at', 'is_suspended']);

            // Apply filters
            if (isset($validated['search'])) {
                $search = $validated['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', '%' . $search . '%')
                      ->orWhere('email', 'ilike', '%' . $search . '%');
                });
            }

            if (isset($validated['role'])) {
                $query->where('role', $validated['role']);
            }

            if (isset($validated['status'])) {
                if ($validated['status'] === 'suspended') {
                    $query->where('is_suspended', true);
                } else {
                    $query->where('is_suspended', false);
                }
            }

            // Apply sorting
            $sortBy = $validated['sort_by'] ?? 'created_at';
            $sortOrder = $validated['sort_order'] ?? 'desc';
            $query->orderBy($sortBy, $sortOrder);

            $users = $query->paginate(15);

            return response()->json($users);
        } catch (\Exception $e) {
            Log::error('Admin get users failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load users'], 500);
        }
    }

    // Get all job postings with pagination and filtering
    public function getJobPostings(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'search' => 'nullable|string|max:255',
                'status' => 'nullable|string|in:open,closed,flagged',
                'category' => 'nullable|string|in:frontend,backend,fullstack,mobile,devops',
                'sort_by' => 'nullable|string|in:title,created_at,status,category',
                'sort_order' => 'nullable|string|in:asc,desc',
            ]);

            $query = JobPosting::with(['company:id,company_name,user_id'])
                ->select(['id', 'title', 'company_profile_id', 'location', 'job_type', 'category', 'status', 'is_flagged', 'created_at']);

            // Apply filters
            if (isset($validated['search'])) {
                $search = $validated['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ilike', '%' . $search . '%')
                      ->orWhereHas('company', function ($q2) use ($search) {
                          $q2->where('company_name', 'ilike', '%' . $search . '%');
                      });
                });
            }

            if (isset($validated['status'])) {
                if ($validated['status'] === 'flagged') {
                    $query->where('is_flagged', true);
                } else {
                    $query->where('status', $validated['status']);
                }
            }

            if (isset($validated['category'])) {
                $query->where('category', $validated['category']);
            }

            // Apply sorting
            $sortBy = $validated['sort_by'] ?? 'created_at';
            $sortOrder = $validated['sort_order'] ?? 'desc';
            $query->orderBy($sortBy, $sortOrder);

            $jobs = $query->paginate(15);

            return response()->json($jobs);
        } catch (\Exception $e) {
            Log::error('Admin get job postings failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load job postings'], 500);
        }
    }

    // Toggle user suspension
    public function toggleUserSuspension(Request $request, int $userId): JsonResponse
    {
        try {
            $user = User::findOrFail($userId);

            // Prevent admin from suspending themselves
            if ($user->id === $request->user()->id) {
                return response()->json(['message' => 'Cannot suspend your own account'], 400);
            }

            // Prevent suspending other admins
            if ($user->role === 'admin') {
                return response()->json(['message' => 'Cannot suspend admin accounts'], 400);
            }

            $user->is_suspended = !$user->is_suspended;
            $user->save();

            // Clear cache
            Cache::forget('admin.dashboard.stats');

            $action = $user->is_suspended ? 'suspended' : 'reactivated';

            Log::info("Admin {$request->user()->id} {$action} user {$userId}");

            return response()->json([
                'message' => "User {$action} successfully",
                'is_suspended' => $user->is_suspended
            ]);
        } catch (\Exception $e) {
            Log::error('Admin toggle user suspension failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update user status'], 500);
        }
    }

    // Flag/unflag suspicious job
    public function toggleJobFlag(Request $request, int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::findOrFail($jobId);

            $job->is_flagged = !$job->is_flagged;
            $job->save();

            // Clear related caches
            Cache::forget('admin.dashboard.stats');
            Cache::tags(['jobs-list'])->flush();

            $action = $job->is_flagged ? 'flagged as suspicious' : 'unflagged';

            Log::info("Admin {$request->user()->id} {$action} job {$jobId}");

            return response()->json([
                'message' => "Job {$action} successfully",
                'is_flagged' => $job->is_flagged
            ]);
        } catch (\Exception $e) {
            Log::error('Admin toggle job flag failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update job status'], 500);
        }
    }

    // Force close job posting
    public function forceCloseJob(Request $request, int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::findOrFail($jobId);

            $job->status = 'closed';
            $job->is_flagged = true;
            $job->admin_notes = $request->input('reason', 'Closed by admin');
            $job->save();

            // Clear related caches
            Cache::forget('admin.dashboard.stats');
            Cache::tags(['jobs-list'])->flush();

            Log::info("Admin {$request->user()->id} force closed job {$jobId}");

            return response()->json(['message' => 'Job closed successfully']);
        } catch (\Exception $e) {
            Log::error('Admin force close job failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to close job'], 500);
        }
    }

    // Delete job posting (soft delete)
    public function deleteJob(Request $request, int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::findOrFail($jobId);
            $job->delete();

            // Clear related caches
            Cache::forget('admin.dashboard.stats');
            Cache::tags(['jobs-list'])->flush();

            Log::info("Admin {$request->user()->id} deleted job {$jobId}");

            return response()->json(['message' => 'Job deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Admin delete job failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete job'], 500);
        }
    }

    // Get user details
    public function getUserDetails(int $userId): JsonResponse
    {
        try {
            $user = User::with(['companyProfile'])
                ->findOrFail($userId);

            // Get additional stats for this user
            if ($user->role === 'company') {
                $user->job_stats = [
                    'total_jobs' => JobPosting::whereHas('company', function($q) use ($userId) {
                        $q->where('user_id', $userId);
                    })->count(),
                    'active_jobs' => JobPosting::whereHas('company', function($q) use ($userId) {
                        $q->where('user_id', $userId);
                    })->where('status', 'open')->count(),
                    'flagged_jobs' => JobPosting::whereHas('company', function($q) use ($userId) {
                        $q->where('user_id', $userId);
                    })->where('is_flagged', true)->count(),
                ];
            }

            return response()->json($user);
        } catch (\Exception $e) {
            Log::error('Admin get user details failed: ' . $e->getMessage());
            return response()->json(['message' => 'User not found'], 404);
        }
    }

    // Get job details
    public function getJobDetails(int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::with(['company.user'])
                ->findOrFail($jobId);

            return response()->json($job);
        } catch (\Exception $e) {
            Log::error('Admin get job details failed: ' . $e->getMessage());
            return response()->json(['message' => 'Job not found'], 404);
        }
    }

    // Get recent activities
    public function getRecentActivities(): JsonResponse
    {
        try {
            $cacheKey = 'admin.recent.activities';
            $cacheDuration = 180; // 3 minutes

            $activities = Cache::remember($cacheKey, $cacheDuration, function () {
                $recentUsers = User::select(['id', 'name', 'email', 'role', 'created_at'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function ($user) {
                        return [
                            'type' => 'user_registered',
                            'data' => $user,
                            'created_at' => $user->created_at
                        ];
                    });

                $recentJobs = JobPosting::with(['company:id,company_name'])
                    ->select(['id', 'title', 'company_profile_id', 'status', 'created_at'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function ($job) {
                        return [
                            'type' => 'job_posted',
                            'data' => $job,
                            'created_at' => $job->created_at
                        ];
                    });

                return $recentUsers->concat($recentJobs)
                    ->sortByDesc('created_at')
                    ->take(10)
                    ->values();
            });

            return response()->json($activities);
        } catch (\Exception $e) {
            Log::error('Admin get recent activities failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load recent activities'], 500);
        }
    }

    // Bulk actions for users
    public function bulkUserAction(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'user_ids' => 'required|array|min:1',
                'user_ids.*' => 'integer|exists:users,id',
                'action' => 'required|string|in:suspend,reactivate',
            ]);

            $userIds = $validated['user_ids'];
            $action = $validated['action'];

            // Prevent admin from affecting themselves or other admins
            $users = User::whereIn('id', $userIds)
                ->where('id', '!=', $request->user()->id)
                ->where('role', '!=', 'admin')
                ->get();

            if ($users->isEmpty()) {
                return response()->json(['message' => 'No valid users selected'], 400);
            }

            $isSuspended = $action === 'suspend';

            foreach ($users as $user) {
                $user->is_suspended = $isSuspended;
                $user->save();
            }

            // Clear cache
            Cache::forget('admin.dashboard.stats');

            Log::info("Admin {$request->user()->id} bulk {$action} users: " . implode(',', $userIds));

            return response()->json([
                'message' => "Successfully {$action}ed {$users->count()} users",
                'affected_count' => $users->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Admin bulk user action failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to perform bulk action'], 500);
        }
    }

    // Bulk actions for jobs
    public function bulkJobAction(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'job_ids' => 'required|array|min:1',
                'job_ids.*' => 'integer|exists:job_postings,id',
                'action' => 'required|string|in:flag,unflag,close,delete',
                'reason' => 'nullable|string|max:500',
            ]);

            $jobIds = $validated['job_ids'];
            $action = $validated['action'];
            $reason = $validated['reason'] ?? 'Bulk action by admin';

            $jobs = JobPosting::whereIn('id', $jobIds)->get();

            if ($jobs->isEmpty()) {
                return response()->json(['message' => 'No valid jobs selected'], 400);
            }

            foreach ($jobs as $job) {
                switch ($action) {
                    case 'flag':
                        $job->is_flagged = true;
                        break;
                    case 'unflag':
                        $job->is_flagged = false;
                        break;
                    case 'close':
                        $job->status = 'closed';
                        $job->is_flagged = true;
                        $job->admin_notes = $reason;
                        break;
                    case 'delete':
                        $job->delete();
                        continue 2; // Skip save() for deleted jobs
                }
                $job->save();
            }

            // Clear related caches
            Cache::forget('admin.dashboard.stats');
            Cache::tags(['jobs-list'])->flush();

            Log::info("Admin {$request->user()->id} bulk {$action} jobs: " . implode(',', $jobIds));

            return response()->json([
                'message' => "Successfully {$action}ed {$jobs->count()} jobs",
                'affected_count' => $jobs->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Admin bulk job action failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to perform bulk action'], 500);
        }
    }
}
