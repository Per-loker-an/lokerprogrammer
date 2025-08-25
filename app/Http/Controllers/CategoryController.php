<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Public API - Get categories for dropdowns/filters
    public function index(Request $request): JsonResponse
    {
        try {
            $cacheKey = 'categories.public.list';
            $categories = Cache::remember($cacheKey, 3600, function () {
                return Category::select(['id', 'name', 'logo_path', 'created_at'])
                    ->withCount('jobPostings')
                    ->orderBy('name')
                    ->get()
                    ->map(function ($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                            'logo_url' => $category->logo_url,
                            'jobs_count' => $category->job_postings_count,
                            'created_at' => $category->created_at,
                        ];
                    });
            });

            return response()->json($categories);
        } catch (\Exception $e) {
            Log::error('Get categories failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load categories'], 500);
        }
    }

    // Public API - Get jobs by category
    public function getJobsByCategory(Request $request, int $categoryId): JsonResponse
    {
        try {
            $validated = $request->validate([
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            $category = Category::findOrFail($categoryId);

            $jobs = $category->jobPostings()
                ->with(['company'])
                ->open()
                ->where('is_flagged', false)
                ->orderBy('created_at', 'desc')
                ->paginate($validated['per_page'] ?? 12);

            return response()->json([
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'logo_url' => $category->logo_url,
                ],
                'jobs' => $jobs
            ]);
        } catch (\Exception $e) {
            Log::error('Get jobs by category failed: ' . $e->getMessage());
            return response()->json(['message' => 'Category not found'], 404);
        }
    }

    // Admin API - Get all categories with pagination
    public function adminIndex(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'search' => 'nullable|string|max:255',
                'sort_by' => 'nullable|string|in:name,created_at,jobs_count',
                'sort_order' => 'nullable|string|in:asc,desc',
            ]);

            $query = Category::withCount('jobPostings');

            // Search filter
            if (isset($validated['search'])) {
                $query->where('name', 'ilike', '%' . $validated['search'] . '%');
            }

            // Sorting
            $sortBy = $validated['sort_by'] ?? 'name';
            $sortOrder = $validated['sort_order'] ?? 'asc';

            if ($sortBy === 'jobs_count') {
                $query->orderBy('job_postings_count', $sortOrder);
            } else {
                $query->orderBy($sortBy, $sortOrder);
            }

            $categories = $query->paginate(15);

            // Add logo URLs and additional info
            $categories->getCollection()->transform(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'logo_url' => $category->logo_url,
                    'logo_path' => $category->logo_path,
                    'jobs_count' => $category->job_postings_count,
                    'can_be_deleted' => $category->canBeDeleted(),
                    'created_at' => $category->created_at,
                    'updated_at' => $category->updated_at,
                ];
            });

            return response()->json($categories);
        } catch (\Exception $e) {
            Log::error('Admin get categories failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load categories'], 500);
        }
    }

    // Admin API - Create category
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('categories', 'public');
            }

            $category = Category::create([
                'name' => $validated['name'],
                'logo_path' => $logoPath,
            ]);

            // Clear cache
            Cache::forget('categories.public.list');

            Log::info("Admin {$request->user()->id} created category {$category->id}");

            return response()->json([
                'message' => 'Category created successfully',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'logo_url' => $category->logo_url,
                    'jobs_count' => 0,
                    'can_be_deleted' => true,
                    'created_at' => $category->created_at,
                ]
            ], 201);
        } catch (\Exception $e) {
            Log::error('Category creation failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create category'], 500);
        }
    }

    // Admin API - Update category
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $category = Category::findOrFail($id);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($category->id)],
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'remove_logo' => 'nullable|boolean',
            ]);

            // Handle logo removal
            if ($validated['remove_logo'] ?? false) {
                if ($category->logo_path) {
                    Storage::disk('public')->delete($category->logo_path);
                }
                $category->logo_path = null;
            }

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo
                if ($category->logo_path) {
                    Storage::disk('public')->delete($category->logo_path);
                }

                $category->logo_path = $request->file('logo')->store('categories', 'public');
            }

            $category->name = $validated['name'];
            $category->save();

            // Clear cache
            Cache::forget('categories.public.list');

            Log::info("Admin {$request->user()->id} updated category {$category->id}");

            return response()->json([
                'message' => 'Category updated successfully',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'logo_url' => $category->logo_url,
                    'logo_path' => $category->logo_path,
                    'jobs_count' => $category->jobPostings()->count(),
                    'can_be_deleted' => $category->canBeDeleted(),
                    'updated_at' => $category->updated_at,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Category update failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update category'], 500);
        }
    }

    // Admin API - Delete category
    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $category = Category::findOrFail($id);

            // Check if category has jobs
            if (!$category->canBeDeleted()) {
                return response()->json([
                    'message' => 'Cannot delete category that has job postings',
                    'jobs_count' => $category->jobPostings()->count()
                ], 400);
            }

            // Delete logo file
            if ($category->logo_path) {
                Storage::disk('public')->delete($category->logo_path);
            }

            $category->delete();

            // Clear cache
            Cache::forget('categories.public.list');

            Log::info("Admin {$request->user()->id} deleted category {$id}");

            return response()->json(['message' => 'Category deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Category deletion failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete category'], 500);
        }
    }

    // Admin API - Get category details
    public function show(int $id): JsonResponse
    {
        try {
            $category = Category::withCount('jobPostings')->findOrFail($id);

            return response()->json([
                'id' => $category->id,
                'name' => $category->name,
                'logo_url' => $category->logo_url,
                'logo_path' => $category->logo_path,
                'jobs_count' => $category->job_postings_count,
                'can_be_deleted' => $category->canBeDeleted(),
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at,
            ]);
        } catch (\Exception $e) {
            Log::error('Get category details failed: ' . $e->getMessage());
            return response()->json(['message' => 'Category not found'], 404);
        }
    }

    // Admin API - Bulk delete categories
    public function bulkDelete(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'category_ids' => 'required|array|min:1',
                'category_ids.*' => 'integer|exists:categories,id',
            ]);

            $categoryIds = $validated['category_ids'];
            $categories = Category::whereIn('id', $categoryIds)->get();

            if ($categories->isEmpty()) {
                return response()->json(['message' => 'No valid categories selected'], 400);
            }

            // Check if any category has jobs
            $categoriesWithJobs = $categories->filter(function ($category) {
                return !$category->canBeDeleted();
            });

            if ($categoriesWithJobs->isNotEmpty()) {
                return response()->json([
                    'message' => 'Some categories cannot be deleted because they have job postings',
                    'categories_with_jobs' => $categoriesWithJobs->pluck('name')
                ], 400);
            }

            // Delete logo files
            foreach ($categories as $category) {
                if ($category->logo_path) {
                    Storage::disk('public')->delete($category->logo_path);
                }
            }

            // Delete categories
            Category::whereIn('id', $categoryIds)->delete();

            // Clear cache
            Cache::forget('categories.public.list');

            Log::info("Admin {$request->user()->id} bulk deleted categories: " . implode(',', $categoryIds));

            return response()->json([
                'message' => "Successfully deleted {$categories->count()} categories",
                'deleted_count' => $categories->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Bulk category deletion failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete categories'], 500);
        }
    }
}
