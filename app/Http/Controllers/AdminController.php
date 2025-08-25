<?php namespace App\Http\Controllers;

use App\Http\Middleware\AdminMiddleware;
use App\Models\User;
use App\Models\JobPosting;
use App\Models\CompanyProfile;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function getDashboardStats(): JsonResponse
    {
        try {
            $cacheKey = 'admin.dashboard.stats';
            $cacheDuration = 300;

            $stats = Cache::remember($cacheKey, $cacheDuration, function () {
                return [
                    'total_users' => User::count(),
                    'total_programmers' => User::where('role', 'employee')->count(),
                    'total_companies' => User::where('role', 'company')->count(),
                    'total_jobs' => JobPosting::count(),
                    'active_jobs' => JobPosting::where('status', 'open')->count(),
                    'suspicious_jobs' => JobPosting::where('is_flagged', true)->count(),
                    'jobs_this_month' => JobPosting::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)->count(),
                    'users_this_month' => User::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)->count(),
                    'total_categories' => Category::count(),
                    'categories_with_jobs' => Category::has('jobPostings')->count(),
                ];
            });

            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Admin dashboard stats failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load dashboard stats'], 500);
        }
    }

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

    public function getJobPostings(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'search' => 'nullable|string|max:255',
                'status' => 'nullable|string|in:open,closed,flagged',
                'category_id' => 'nullable|integer|exists:categories,id',
                'sort_by' => 'nullable|string|in:title,created_at,status,category',
                'sort_order' => 'nullable|string|in:asc,desc',
            ]);

            $query = JobPosting::with(['company:id,company_name,user_id', 'category:id,name,logo_path'])
                ->select([
                    'id', 'title', 'company_profile_id', 'location', 'job_type', 'category_id', 'status', 'is_flagged', 'created_at'
                ]);

            if (isset($validated['search'])) {
                $search = $validated['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ilike', '%' . $search . '%')
                        ->orWhereHas('company', function ($q2) use ($search) {
                            $q2->where('company_name', 'ilike', '%' . $search . '%');
                        })
                        ->orWhereHas('category', function ($q3) use ($search) {
                            $q3->where('name', 'ilike', '%' . $search . '%');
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

            // Filter by category (new dynamic categories)
            if (isset($validated['category_id'])) {
                $query->where('category_id', $validated['category_id']);
            }

            $sortBy = $validated['sort_by'] ?? 'created_at';
            $sortOrder = $validated['sort_order'] ?? 'desc';

            if ($sortBy === 'category') {
                $query->leftJoin('categories', 'job_postings.category_id', '=', 'categories.id')
                    ->orderBy('categories.name', $sortOrder)
                    ->orderBy('job_postings.category', $sortOrder);
            } else {
                $query->orderBy($sortBy, $sortOrder);
            }

            $jobs = $query->paginate(15);

            // Transform data to include category info
            $jobs->getCollection()->transform(function ($job) {
                $jobData = $job->toArray();
                $jobData['category_display'] = $job->category_name; // Uses accessor from model
                $jobData['category_logo'] = $job->category_logo; // Uses accessor from model
                return $jobData;
            });

            return response()->json($jobs);
        } catch (\Exception $e) {
            Log::error('Admin get job postings failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load job postings'], 500);
        }
    }

    public function toggleUserSuspension(Request $request, int $userId): JsonResponse
    {
        try {
            $user = User::findOrFail($userId);

            if ($user->id === $request->user()->id) {
                return response()->json(['message' => 'Cannot suspend your own account'], 400);
            }

            if ($user->role === 'admin') {
                return response()->json(['message' => 'Cannot suspend admin accounts'], 400);
            }

            $user->is_suspended = !$user->is_suspended;
            $user->save();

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

    public function toggleJobFlag(Request $request, int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::findOrFail($jobId);
            $job->is_flagged = !$job->is_flagged;
            $job->save();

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

    public function forceCloseJob(Request $request, int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::findOrFail($jobId);
            $job->status = 'closed';
            $job->is_flagged = true;
            $job->admin_notes = $request->input('reason', 'Closed by admin');
            $job->save();

            Cache::forget('admin.dashboard.stats');
            Cache::tags(['jobs-list'])->flush();

            Log::info("Admin {$request->user()->id} force closed job {$jobId}");

            return response()->json(['message' => 'Job closed successfully']);
        } catch (\Exception $e) {
            Log::error('Admin force close job failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to close job'], 500);
        }
    }

    public function deleteJob(Request $request, int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::findOrFail($jobId);
            $job->delete();

            Cache::forget('admin.dashboard.stats');
            Cache::tags(['jobs-list'])->flush();

            Log::info("Admin {$request->user()->id} deleted job {$jobId}");

            return response()->json(['message' => 'Job deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Admin delete job failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete job'], 500);
        }
    }

    public function getUserDetails(int $userId): JsonResponse
    {
        try {
            $user = User::with(['companyProfile'])->findOrFail($userId);

            if ($user->role === 'company') {
                $user->job_stats = [
                    'total_jobs' => JobPosting::whereHas('company', function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    })->count(),
                    'active_jobs' => JobPosting::whereHas('company', function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    })->where('status', 'open')->count(),
                    'flagged_jobs' => JobPosting::whereHas('company', function ($q) use ($userId) {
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

    public function getJobDetails(int $jobId): JsonResponse
    {
        try {
            $job = JobPosting::with(['company.user', 'category'])->findOrFail($jobId);

            // Add category display info
            $jobData = $job->toArray();
            $jobData['category_display'] = $job->category_name;
            $jobData['category_logo'] = $job->category_logo;

            return response()->json($jobData);
        } catch (\Exception $e) {
            Log::error('Admin get job details failed: ' . $e->getMessage());
            return response()->json(['message' => 'Job not found'], 404);
        }
    }

    public function getRecentActivities(): JsonResponse
    {
        try {
            $cacheKey = 'admin.recent.activities';
            $cacheDuration = 180;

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

                $recentJobs = JobPosting::with(['company:id,company_name', 'category:id,name'])
                    ->select(['id', 'title', 'company_profile_id', 'category_id', 'status', 'created_at'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function ($job) {
                        $jobData = $job->toArray();
                        $jobData['category_display'] = $job->category_name;
                        return [
                            'type' => 'job_posted',
                            'data' => $jobData,
                            'created_at' => $job->created_at
                        ];
                    });

                $recentCategories = Category::select(['id', 'name', 'created_at'])
                    ->orderBy('created_at', 'desc')
                    ->limit(3)
                    ->get()
                    ->map(function ($category) {
                        return [
                            'type' => 'category_created',
                            'data' => $category,
                            'created_at' => $category->created_at
                        ];
                    });

                return $recentUsers->concat($recentJobs)
                    ->concat($recentCategories)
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
                        continue 2;
                }
                $job->save();
            }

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

    // New method: Get category statistics for dashboard
    public function getCategoryStats(): JsonResponse
    {
        try {
            $categories = Category::withCount('jobPostings')
                ->orderBy('job_postings_count', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'logo_url' => $category->logo_url,
                        'jobs_count' => $category->job_postings_count
                    ];
                });

            return response()->json($categories);
        } catch (\Exception $e) {
            Log::error('Admin get category stats failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load category statistics'], 500);
        }
    }

    // New method: Get job distribution by category
    public function getJobsByCategory(): JsonResponse
    {
        try {
            $cacheKey = 'admin.jobs.by.category';
            $data = Cache::remember($cacheKey, 600, function () {
                // Dynamic categories
                $dynamicCategories = Category::withCount([
                    'jobPostings',
                    'jobPostings as active_jobs_count' => function ($query) {
                        $query->where('status', 'open')->where('is_flagged', false);
                    }
                ])->get();

                $result = [];

                // Add dynamic categories
                foreach ($dynamicCategories as $category) {
                    $result[] = [
                        'id' => $category->id,
                        'name' => $category->name,
                        'logo_url' => $category->logo_url,
                        'total_jobs' => $category->job_postings_count,
                        'active_jobs' => $category->active_jobs_count,
                        'type' => 'dynamic'
                    ];
                }

                return collect($result)->sortByDesc('total_jobs')->values();
            });

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Admin get jobs by category failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load job distribution'], 500);
        }
    }
}
