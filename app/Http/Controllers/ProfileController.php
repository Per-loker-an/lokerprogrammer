<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user()->load(['companyProfile']);

        // Add additional info for different roles
        if ($user->role === 'company' && $user->companyProfile) {
            $user->companyProfile->job_stats = [
                'total_jobs' => $user->companyProfile->jobs()->count(),
                'active_jobs' => $user->companyProfile->jobs()->where('status', 'open')->count(),
                'flagged_jobs' => $user->companyProfile->jobs()->where('is_flagged', true)->count(),
            ];
        }

        return response()->json($user);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        $validate = $request->validate([
            'name' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:10280',
        ]);

        try {
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar)) {
                    Storage::disk('public')->delete('avatars/' . $user->avatar);
                }

                $file = $request->file('avatar');
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->storeAs('avatars', $filename, 'public');
                $validate['avatar'] = $filename;
            } else {
                unset($validate['avatar']);
            }

            $user->fill($validate);
            $user->save();

            Log::info('Profile updated successfully', ['user_id' => $user->id]);
        } catch (\Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Profile update failed',
            ], 500);
        }

        return response()->json([
            'message' => 'Profile updated successfully',
        ], 200);
    }

    public function dashboard(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $data = [];

            if ($user->role === 'company') {
                $companyProfile = $user->companyProfile;
                if ($companyProfile) {
                    $data = [
                        'total_jobs' => $companyProfile->jobs()->count(),
                        'active_jobs' => $companyProfile->jobs()->where('status', 'open')->count(),
                        'closed_jobs' => $companyProfile->jobs()->where('status', 'closed')->count(),
                        'flagged_jobs' => $companyProfile->jobs()->where('is_flagged', true)->count(),
                        'jobs_this_month' => $companyProfile->jobs()
                            ->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count(),
                        'recent_jobs' => $companyProfile->jobs()
                            ->latest()
                            ->limit(5)
                            ->get(['id', 'title', 'status', 'is_flagged', 'created_at'])
                    ];
                }
            } elseif ($user->role === 'employee') {
                // Add programmer-specific dashboard data here
                $data = [
                    'saved_jobs' => 0, // Implement saved jobs feature
                    'applications' => 0, // Implement applications tracking
                    'profile_views' => 0, // Implement profile views tracking
                ];
            }

            return response()->json([
                'user' => $user->load(['companyProfile']),
                'dashboard_data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Dashboard data fetch failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to load dashboard data',
            ], 500);
        }
    }

}
