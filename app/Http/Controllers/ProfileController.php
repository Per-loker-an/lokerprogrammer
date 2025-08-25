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

        // Add address completeness status
        $user->address_completed = $this->isAddressComplete($user);

        // Format avatar URL if exists
        if ($user->avatar) {
            $user->avatar = Storage::disk('public')->url('avatars/' . $user->avatar);
        }

        return response()->json($user);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        $validate = $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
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

            // Refresh user data with address status
            $user->refresh();
            $user->address_completed = $this->isAddressComplete($user);

            // Format avatar URL if exists
            if ($user->avatar) {
                $user->avatar = Storage::disk('public')->url('avatars/' . $user->avatar);
            }

            Log::info('Profile updated successfully', ['user_id' => $user->id]);

            return response()->json([
                'message' => 'Profile updated successfully',
                'user' => $user,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Profile update failed',
            ], 500);
        }
    }

    public function updateAddress(Request $request): JsonResponse
    {
        $user = $request->user();
        $validate = $request->validate([
            'provinsi' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'postal_code' => 'nullable|string|max:10',
        ]);

        try {
            $user->fill($validate);
            $user->save();

            // Refresh user data
            $user->refresh();
            $user->address_completed = $this->isAddressComplete($user);

            // Format avatar URL if exists
            if ($user->avatar) {
                $user->avatar = Storage::disk('public')->url('avatars/' . $user->avatar);
            }

            Log::info('Address updated successfully', ['user_id' => $user->id]);

            return response()->json([
                'message' => 'Address updated successfully',
                'user' => $user,
                'address_completed' => true,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Address update failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Address update failed',
            ], 500);
        }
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
            } elseif ($user->role === 'admin') {
                // Admin dashboard data - you can customize this
                $data = [
                    'total_users' => \App\Models\User::count(),
                    'total_companies' => \App\Models\User::where('role', 'company')->count(),
                    'total_employees' => \App\Models\User::where('role', 'employee')->count(),
                    'total_jobs' => \App\Models\JobPosting::count(),
                ];
            } else {
                // For employees, redirect to profile instead of dashboard
                return response()->json([
                    'message' => 'Employees should use profile page instead of dashboard',
                    'redirect' => '/profile'
                ], 302);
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

    public function checkAddressComplete(Request $request): JsonResponse
    {
        $user = $request->user();
        $isComplete = $this->isAddressComplete($user);

        return response()->json([
            'address_completed' => $isComplete,
            'user' => $user
        ]);
    }


    // Also add the address check endpoint method to ProfileController
    public function checkAddressEndpoint(Request $request): JsonResponse
    {
        $user = $request->user();
        $isComplete = $this->isAddressComplete($user);

        return response()->json([
            'address_completed' => $isComplete,
            'message' => $isComplete ? 'Address is complete' : 'Address information is incomplete'
        ]);
    }

    /**
     * Check if user address is complete (only province and kabupaten required)
     */
    private function isAddressComplete($user): bool
    {
        return !empty($user->provinsi) && !empty($user->kabupaten);
    }
}
