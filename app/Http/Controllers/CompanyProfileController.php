<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CompanyProfileController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
        ]);
        try {
            $request->user()->companyProfile()->update($validated);
        } catch (\Exception $e) {
            Log::error('Company profile update failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Company profile update failed',
            ], 500);
        }
        return response()->json([
            'message' => 'Company profile updated successfully',
        ]);
    }
}
