<?php namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class JobPostingController extends Controller
{
    public function postJob(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'salary_range' => 'required|string|max:100',
                'requirements' => 'required|string',
                'contact_whatsapp' => 'required|string|max:20',
                'contact_email' => 'required|email|max:255',
                'job_type' => 'required|string|max:100',
                'location' => 'required|string|max:255',
                'application_link' => 'nullable|url|max:255',
                'description' => 'sometimes|string|max:8000',
                'category_id' => 'nullable|integer|exists:categories,id',
            ]);

            $companyProfileId = $request->user()->companyProfile->id ?? null;

            $validated['company_profile_id'] = $companyProfileId;

            JobPosting::create($validated);

            // Clear relevant caches
            Cache::tags(['jobs-list'])->flush();
            Cache::forget('admin.dashboard.stats');
            Cache::forget('admin.jobs.by.category');
            $this->clearCompanyCache();

            return response()->json(['message' => 'Successfully posted'], 201);
        } catch (\Exception $e) {
            Log::error('Job posting creation failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to post job'], 500);
        }
    }

    public function getJobPostings(Request $request): JsonResponse
    {
        $jobPostings = JobPosting::with(['category'])
            ->whereHas('company', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->paginate(10);

        // Transform data to include category display info
        $jobPostings->getCollection()->transform(function ($job) {
            $jobData = $job->toArray();
            $jobData['category_display'] = $job->category_name;
            $jobData['category_logo'] = $job->category_logo;
            return $jobData;
        });

        return response()->json($jobPostings, 200);
    }

    public function updateJobPosting(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'salary_range' => 'sometimes|string|max:100',
                'requirements' => 'sometimes|string',
                'contact_whatsapp' => 'sometimes|string|max:20',
                'contact_email' => 'sometimes|email|max:255',
                'job_type' => 'sometimes|string|max:100',
                'location' => 'sometimes|string|max:255',
                'application_link' => 'sometimes|url|max:255',
                'description' => 'sometimes|string|max:8000',
                'category_id' => 'sometimes|nullable|integer|exists:categories,id',
            ]);

            $jobPosting = JobPosting::findOrFail($id);

            $jobPosting->fill($validated);
            $jobPosting->save();

            // Clear relevant caches
            Cache::tags(['jobs-list'])->flush();
            Cache::forget('admin.dashboard.stats');
            Cache::forget('admin.jobs.by.category');
            $this->clearJobDetailCache($id);

            return response()->json(['message' => 'Job posting updated successfully'], 200);
        } catch (\Exception $e) {
            Log::error('Job posting update failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to update job posting'], 500);
        }
    }

    public function closeJobPosting(int $id): JsonResponse
    {
        try {
            $jobPosting = JobPosting::findOrFail($id);
            $status = null;

            if ($jobPosting->status === 'open') {
                $jobPosting->status = 'closed';
                $status = "Closed!";
            } else if ($jobPosting->status === 'closed') {
                $jobPosting->status = 'open';
                $status = "Opened!";
            } else {
                $jobPosting->status = 'closed';
            }

            $jobPosting->save();

            // Clear relevant caches
            Cache::tags(['jobs-list'])->flush();
            Cache::forget('admin.dashboard.stats');
            Cache::forget('admin.jobs.by.category');
            $this->clearJobDetailCache($id);

            return response()->json(['message' => $status], 200);
        } catch (\Exception $e) {
            Log::error('Job posting close failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to close job posting'], 500);
        }
    }

    public function deleteJobPosting(int $id): JsonResponse
    {
        try {
            $jobPosting = JobPosting::findOrFail($id);
            $jobPosting->delete();

            // Clear relevant caches
            Cache::tags(['jobs-list'])->flush();
            Cache::forget('admin.dashboard.stats');
            Cache::forget('admin.jobs.by.category');
            $this->clearJobDetailCache($id);
            $this->clearCompanyCache();

            return response()->json(['message' => 'Job posting deleted successfully'], 200);
        } catch (\Exception $e) {
            Log::error('Job posting deletion failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to delete job posting'], 500);
        }
    }

    // New method: Get job details with category info
    public function getJobDetails(int $id): JsonResponse
    {
        try {
            $cacheKey = "job.details.{$id}";

            $job = Cache::remember($cacheKey, 1800, function () use ($id) {
                return JobPosting::with(['company', 'category'])
                    ->findOrFail($id);
            });

            $jobData = $job->toArray();
            $jobData['category_display'] = $job->category_name;
            $jobData['category_logo'] = $job->category_logo;

            return response()->json($jobData);
        } catch (\Exception $e) {
            Log::error('Get job details failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Job not found'], 404);
        }
    }

    // New method: Get available categories for job posting form
    public function getCategories(): JsonResponse
    {
        try {
            $categories = Cache::remember('categories.for.job.form', 3600, function () {
                return Category::select(['id', 'name', 'logo_path'])
                    ->orderBy('name')
                    ->get()
                    ->map(function ($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                            'logo_url' => $category->logo_url
                        ];
                    });
            });

            return response()->json($categories);
        } catch (\Exception $e) {
            Log::error('Get categories for job form failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to load categories'], 500);
        }
    }

    // New method: Search jobs by category
    public function searchJobsByCategory(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'category_id' => 'required|integer|exists:categories,id',
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:50',
                'location' => 'nullable|string|max:255',
                'job_type' => 'nullable|string|max:100',
                'search' => 'nullable|string|max:255',
            ]);

            $query = JobPosting::with(['company', 'category'])
                ->where('category_id', $validated['category_id'])
                ->where('status', 'open')
                ->where('is_flagged', false);

            // Additional filters
            if (isset($validated['location'])) {
                $query->where('location', 'ilike', '%' . $validated['location'] . '%');
            }

            if (isset($validated['job_type'])) {
                $query->where('job_type', $validated['job_type']);
            }

            if (isset($validated['search'])) {
                $search = $validated['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ilike', '%' . $search . '%')
                        ->orWhere('description', 'ilike', '%' . $search . '%')
                        ->orWhereHas('company', function ($q2) use ($search) {
                            $q2->where('company_name', 'ilike', '%' . $search . '%');
                        });
                });
            }

            $jobs = $query->orderBy('created_at', 'desc')
                ->paginate($validated['per_page'] ?? 12);

            // Transform data
            $jobs->getCollection()->transform(function ($job) {
                $jobData = $job->toArray();
                $jobData['category_display'] = $job->category_name;
                $jobData['category_logo'] = $job->category_logo;
                return $jobData;
            });

            return response()->json($jobs);
        } catch (\Exception $e) {
            Log::error('Search jobs by category failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to search jobs'], 500);
        }
    }

    private function clearJobDetailCache(int $id): void
    {
        Cache::forget('job.details.' . $id . '.guest');
        Cache::forget('job.details.' . $id . '.auth');
        Cache::forget('job.details.' . $id);
    }

    private function clearCompanyCache(): void
    {
        $keys = Cache::getRedis()->keys('companies.page.*');
        if ($keys) {
            Cache::getRedis()->del($keys);
        }
    }
}
