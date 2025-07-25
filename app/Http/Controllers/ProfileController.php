<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        return response()->json($request->user()->load(['companyProfile']));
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
                $file = $request->file('avatar');
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->storeAs('avatars', $filename, 'public');
                $validate['avatar'] = $filename;
            } else {
                unset($validate['avatar']);
            }
            $user->fill($validate);
            $user->save();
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
}
