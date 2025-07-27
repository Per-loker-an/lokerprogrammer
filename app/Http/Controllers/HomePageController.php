<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HomePageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|in:full_time,part_time,contract,internship,freelance',
            'category' => 'nullable|string|in:frontend,backend,fullstack,mobile,devops',
            'company_id' => 'nullable|integer',
            'salary_range' => 'nullable|string|max:255',
        ]);

        $data = JobPosting::with(['company:id,company_name'])
            ->where('status', 'open')
            ->orderBy('created_at', 'desc')
            ->select(['id', 'title', 'company_profile_id', 'salary_range', 'location', 'job_type', 'category'])
            ->when(isset($validated['search']), function ($query) use ($validated) {
                $query->where('title', 'like', '%' . $validated['search'] . '%')
                    ->orWhereHas('company', function ($q) use ($validated) {
                        $q->where('company_name', 'like', '%' . $validated['search'] . '%');
                    });
            })
            ->when(isset($validated['location']), function ($query) use ($validated) {
                $query->where('location', 'like', '%' . $validated['location'] . '%');
            })
            ->when(isset($validated['job_type']), function ($query) use ($validated) {
                $query->where('job_type', $validated['job_type']);
            })
            ->when(isset($validated['salary_range']), function ($query) use ($validated) {
                $query->where('salary_range', 'like', '%' . $validated['salary_range'] . '%');
            })
            ->when(isset($validated['category']), function ($query) use ($validated) {
                $query->where('category', $validated['category']);
            })
            ->when(isset($validated['company_id']), function ($query) use ($validated) {
                $query->where('company_profile_id', $validated['company_id']);
            })
            ->paginate(10);

        return response()->json($data, 200);
        } catch (\Exception $e) {
            Log::error('error fetching job postings', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function companies(Request $request): JsonResponse
    {
        $companies = CompanyProfile::with(['jobs'])
            ->withCount('jobs')
            ->paginate(10);

        return response()->json($companies);
    }

    public function details(Request $request, int $id): JsonResponse
    {
        try {
            $details = JobPosting::with(['company:id,company_name'])
                ->where('status', 'open')
                ->findOrFail($id);

            if ($request->user = null) {
                unset($details->application_link);
                unset($details->contact_email);
                unset($details->contact_whatsapp);
            }

            return response()->json($details);
        } catch (\Exception $e) {
            Log::error('Error fetching job posting details', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 200);
        }
    }
}
