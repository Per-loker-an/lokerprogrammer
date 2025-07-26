<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|in:full_time,part_time,contract,internship,freelance',
            'salary_range' => 'nullable|string|max:255',
        ]);

        $data = JobPosting::with(['company:id,company_name'])
            ->where('status', 'open')
            ->orderBy('created_at', 'desc')
            ->select(['id', 'title', 'company_profile_id', 'salary_range', 'location', 'job_type'])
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
            ->paginate(10);

        return response()->json($data);
    }

    public function details(Request $request, int $id): JsonResponse
    {
        $details = JobPosting::with(['company:id,company_name'])
            ->where('status', 'open')
            ->findOrFail($id);

        return response()->json($details);
    }
}
