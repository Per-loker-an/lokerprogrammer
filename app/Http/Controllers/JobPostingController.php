<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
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
                'category' => 'required|string|max:255'
            ]);

            $companyProfileId = $request->user()->companyProfile->id ?? null;
            $validated['company_profile_id'] = $companyProfileId;
            JobPosting::create($validated);

            Cache::tags(['jobs-list'])->flush();
            $this->clearCompanyCache();

            return response()->json(['message' => 'Successfully posted'], 201);
        } catch (\Exception $e) {
            Log::error('Job posting creation failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to post job'], 500);
        }
    }

    public function getJobPostings(Request $request): JsonResponse
    {
        $jobPostings = JobPosting::whereHas('company', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->paginate(10);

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
                'category' => 'sometimes|string|max:255'
            ]);

            $jobPosting = JobPosting::findOrFail($id);
            $jobPosting->fill($validated);
            $jobPosting->save();

            Cache::tags(['jobs-list'])->flush();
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

            Cache::tags(['jobs-list'])->flush();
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

            Cache::tags(['jobs-list'])->flush();
            $this->clearJobDetailCache($id);
            $this->clearCompanyCache();

            return response()->json(['message' => 'Job posting deleted successfully'], 200);
        } catch (\Exception $e) {
            Log::error('Job posting deletion failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to delete job posting'], 500);
        }
    }

    private function clearJobDetailCache(int $id): void
    {
        Cache::forget('job.details.' . $id . '.guest');
        Cache::forget('job.details.' . $id . '.auth');
    }

    private function clearCompanyCache(): void
    {
        $keys = Cache::getRedis()->keys('companies.page.*');
        if ($keys) {
            Cache::getRedis()->del($keys);
        }
    }
}
