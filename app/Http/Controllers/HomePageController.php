<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\JobPosting;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
                'category' => 'nullable|string|max:100', // Support category slug/name
                'category_id' => 'nullable|integer|exists:categories,id',
                'company_id' => 'nullable|integer',
                'salary_search' => 'nullable|string|max:255', // Text-based salary filtering
                'sort_by' => 'nullable|string|in:newest,oldest,title_asc,title_desc,company_asc,company_desc,location_asc,location_desc,relevance',
                'remote' => 'nullable|boolean', // Remote work filter
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            // Build cache key with all filters
            $cacheKey = 'jobs.homepage.' . md5(http_build_query($validated)) . '.page.' . ($validated['page'] ?? 1);
            $cacheDuration = 300; // 5 minutes for dynamic content

            $data = Cache::remember($cacheKey, $cacheDuration, function () use ($validated) {
                $query = JobPosting::with(['company:id,company_name', 'category:id,name'])
                    ->where('status', 'open')
                    ->where('is_flagged', false);

                // Apply search filter
                if (!empty($validated['search'])) {
                    $searchTerm = $validated['search'];
                    $query->where(function ($q) use ($searchTerm) {
                        $q->where('title', 'ilike', "%{$searchTerm}%")
                          ->orWhere('description', 'ilike', "%{$searchTerm}%")
                          ->orWhere('requirements', 'ilike', "%{$searchTerm}%")
                          ->orWhereHas('company', function ($companyQuery) use ($searchTerm) {
                              $companyQuery->where('company_name', 'ilike', "%{$searchTerm}%");
                          });
                    });
                }

                // Apply location filter
                if (!empty($validated['location'])) {
                    $query->where('location', 'ilike', "%{$validated['location']}%");
                }

                // Apply job type filter
                if (!empty($validated['job_type'])) {
                    $query->where('job_type', $validated['job_type']);
                }

                // Apply category filter (support both category name and ID)
                if (!empty($validated['category'])) {
                    $query->whereHas('category', function ($categoryQuery) use ($validated) {
                        $categoryQuery->where('name', 'ilike', "%{$validated['category']}%");
                    });
                }
                
                if (!empty($validated['category_id'])) {
                    $query->where('category_id', $validated['category_id']);
                }

                // Apply company filter
                if (!empty($validated['company_id'])) {
                    $query->where('company_profile_id', $validated['company_id']);
                }

                // Apply salary text search
                if (!empty($validated['salary_search'])) {
                    $query->where('salary_range', 'ilike', "%{$validated['salary_search']}%");
                }

                // Apply remote work filter
                if (isset($validated['remote']) && $validated['remote']) {
                    $query->where(function ($q) {
                        $q->where('location', 'ilike', '%remote%')
                          ->orWhere('description', 'ilike', '%remote%')
                          ->orWhere('requirements', 'ilike', '%remote%');
                    });
                }

                // Apply sorting
                $sortBy = $validated['sort_by'] ?? 'newest';
                switch ($sortBy) {
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'title_asc':
                        $query->orderBy('title', 'asc');
                        break;
                    case 'title_desc':
                        $query->orderBy('title', 'desc');
                        break;
                    case 'company_asc':
                        $query->join('company_profiles', 'job_postings.company_profile_id', '=', 'company_profiles.id')
                              ->orderBy('company_profiles.company_name', 'asc')
                              ->select('job_postings.*');
                        break;
                    case 'company_desc':
                        $query->join('company_profiles', 'job_postings.company_profile_id', '=', 'company_profiles.id')
                              ->orderBy('company_profiles.company_name', 'desc')
                              ->select('job_postings.*');
                        break;
                    case 'location_asc':
                        $query->orderBy('location', 'asc');
                        break;
                    case 'location_desc':
                        $query->orderBy('location', 'desc');
                        break;
                    case 'relevance':
                        if (!empty($validated['search'])) {
                            // Simple relevance scoring based on title match
                            $searchTerm = $validated['search'];
                            $query->orderByRaw("
                                CASE 
                                    WHEN title ILIKE '%{$searchTerm}%' THEN 1
                                    WHEN description ILIKE '%{$searchTerm}%' THEN 2
                                    ELSE 3
                                END, created_at DESC
                            ");
                        } else {
                            $query->orderBy('created_at', 'desc');
                        }
                        break;
                    default: // newest
                        $query->orderBy('created_at', 'desc');
                        break;
                }

                $perPage = $validated['per_page'] ?? 12;
                $jobs = $query->paginate($perPage);

                // Transform job data to include additional info
                $jobs->getCollection()->transform(function ($job) {
                    return [
                        'id' => $job->id,
                        'title' => $job->title,
                        'description' => $job->description,
                        'requirements' => $job->requirements,
                        'salary_range' => $job->salary_range,
                        'location' => $job->location,
                        'job_type' => $job->job_type,
                        'contact_email' => $job->contact_email,
                        'contact_whatsapp' => $job->contact_whatsapp,
                        'application_link' => $job->application_link,
                        'created_at' => $job->created_at,
                        'updated_at' => $job->updated_at,
                        'company' => $job->company,
                        'category' => $job->category,
                        'skills' => $this->extractSkills($job->requirements), // Extract skills from requirements
                        'remote' => $this->isRemoteJob($job), // Check if job is remote
                    ];
                });

                return $jobs;
            });

            return response()->json($data, 200);

        } catch (\Exception $e) {
            Log::error('Error fetching job postings', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function jobsCountPerCategory(): JsonResponse
    {
        try {
            $cacheKey = 'categories.job.counts';
            $cacheDuration = 300; // 5 minutes

            $data = Cache::remember($cacheKey, $cacheDuration, function () {
                // Get all categories with job counts
                $categoriesWithCounts = Category::withCount([
                    'jobPostings' => function ($query) {
                        $query->where('status', 'open')->where('is_flagged', false);
                    }
                ])->get();

                // Transform to expected format
                $result = $categoriesWithCounts->map(function ($category) {
                    return [
                        'category' => strtolower($category->name), // Normalize category name
                        'category_id' => $category->id,
                        'category_name' => $category->name,
                        'job_count' => $category->job_postings_count,
                        'logo_url' => $category->logo_url,
                    ];
                });

                return $result;
            });

            return response()->json($data, 200);

        } catch (\Exception $e) {
            Log::error('Error fetching jobs count per category', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function companies(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'search' => 'nullable|string|max:255',
                'has_jobs' => 'nullable|boolean',
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            $page = $validated['page'] ?? 1;
            $perPage = $validated['per_page'] ?? 10;
            
            $cacheKey = 'companies.list.' . md5(http_build_query($validated)) . '.page.' . $page;
            $cacheDuration = 600; // 10 minutes

            $companies = Cache::remember($cacheKey, $cacheDuration, function () use ($validated, $perPage) {
                $query = CompanyProfile::with(['user:id,name,email']);

                // Apply search filter
                if (!empty($validated['search'])) {
                    $query->where('company_name', 'ilike', "%{$validated['search']}%");
                }

                // Filter companies with active jobs
                if ($validated['has_jobs'] ?? true) {
                    $query->whereHas('jobs', function ($jobQuery) {
                        $jobQuery->where('status', 'open')->where('is_flagged', false);
                    });
                }

                $query->withCount([
                    'jobs' => function ($jobQuery) {
                        $jobQuery->where('status', 'open')->where('is_flagged', false);
                    }
                ]);

                return $query->orderBy('jobs_count', 'desc')->paginate($perPage);
            });

            // Transform company data
            $companies->getCollection()->transform(function ($company) {
                return [
                    'id' => $company->id,
                    'company_name' => $company->company_name,
                    'description' => $company->description,
                    'website' => $company->website,
                    'jobs_count' => $company->jobs_count,
                    'verified' => $company->user->email_verified_at !== null,
                    'created_at' => $company->created_at,
                ];
            });

            return response()->json($companies);

        } catch (\Exception $e) {
            Log::error('Error fetching companies', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    public function details(Request $request, int $id): JsonResponse
    {
        try {
            $user = $request->user();
            $userIdentifier = $user ? 'auth' : 'guest';
            $cacheKey = 'job.details.' . $id . '.' . $userIdentifier;
            $cacheDuration = 1800; // 30 minutes

            $details = Cache::remember($cacheKey, $cacheDuration, function () use ($id, $request) {
                $jobDetails = JobPosting::with(['company:id,company_name', 'category:id,name'])
                    ->where('status', 'open')
                    ->where('is_flagged', false)
                    ->findOrFail($id);

                // Hide sensitive information for guests
                if (!$request->user()) {
                    unset($jobDetails->application_link);
                    unset($jobDetails->contact_email);
                    unset($jobDetails->contact_whatsapp);
                }

                return $jobDetails;
            });

            $addressComplete = true;
            if ($user && $user->role === 'employee') {
                $addressComplete = $this->isAddressComplete($user);
            }

            return response()->json([
                'job' => $details,
                'address_completed' => $addressComplete,
                'user' => $user
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching job posting details for ID: ' . $id, [$e->getMessage()]);
            
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['message' => 'Job posting not found'], 404);
            }
            
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    /**
     * Get filter options for the homepage
     */
    public function getFilterOptions(): JsonResponse
    {
        try {
            $cacheKey = 'homepage.filter.options';
            $cacheDuration = 1800; // 30 minutes

            $options = Cache::remember($cacheKey, $cacheDuration, function () {
                return [
                    'job_types' => [
                        ['value' => 'full_time', 'label' => 'Full Time'],
                        ['value' => 'part_time', 'label' => 'Part Time'],
                        ['value' => 'contract', 'label' => 'Contract'],
                        ['value' => 'internship', 'label' => 'Internship'],
                        ['value' => 'freelance', 'label' => 'Freelance'],
                    ],
                    'salary_presets' => [
                        '1-3 juta',
                        '3-5 juta',
                        '5-10 juta',
                        '10-15 juta',
                        '15+ juta',
                        'Negotiable',
                        'Competitive',
                    ],
                    'sort_options' => [
                        ['value' => 'newest', 'label' => 'Newest First'],
                        ['value' => 'oldest', 'label' => 'Oldest First'],
                        ['value' => 'title_asc', 'label' => 'Title A-Z'],
                        ['value' => 'title_desc', 'label' => 'Title Z-A'],
                        ['value' => 'company_asc', 'label' => 'Company A-Z'],
                        ['value' => 'company_desc', 'label' => 'Company Z-A'],
                        ['value' => 'location_asc', 'label' => 'Location A-Z'],
                        ['value' => 'location_desc', 'label' => 'Location Z-A'],
                        ['value' => 'relevance', 'label' => 'Most Relevant'],
                    ],
                    'popular_locations' => JobPosting::select('location')
                        ->where('status', 'open')
                        ->where('is_flagged', false)
                        ->whereNotNull('location')
                        ->groupBy('location')
                        ->orderByRaw('COUNT(*) DESC')
                        ->limit(10)
                        ->pluck('location'),
                ];
            });

            return response()->json($options);

        } catch (\Exception $e) {
            Log::error('Error fetching filter options', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    /**
     * Get search suggestions based on current input
     */
    public function getSearchSuggestions(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'query' => 'required|string|min:2|max:255',
                'type' => 'nullable|string|in:title,company,location,all'
            ]);

            $query = $validated['query'];
            $type = $validated['type'] ?? 'all';

            $cacheKey = "search.suggestions.{$type}." . md5($query);
            $cacheDuration = 300; // 5 minutes

            $suggestions = Cache::remember($cacheKey, $cacheDuration, function () use ($query, $type) {
                $suggestions = [];

                if ($type === 'all' || $type === 'title') {
                    $titleSuggestions = JobPosting::select('title')
                        ->where('status', 'open')
                        ->where('is_flagged', false)
                        ->where('title', 'ilike', "%{$query}%")
                        ->distinct()
                        ->limit(5)
                        ->pluck('title');
                    
                    $suggestions['titles'] = $titleSuggestions;
                }

                if ($type === 'all' || $type === 'company') {
                    $companySuggestions = CompanyProfile::select('company_name')
                        ->whereHas('jobs', function ($jobQuery) {
                            $jobQuery->where('status', 'open')->where('is_flagged', false);
                        })
                        ->where('company_name', 'ilike', "%{$query}%")
                        ->distinct()
                        ->limit(5)
                        ->pluck('company_name');
                    
                    $suggestions['companies'] = $companySuggestions;
                }

                if ($type === 'all' || $type === 'location') {
                    $locationSuggestions = JobPosting::select('location')
                        ->where('status', 'open')
                        ->where('is_flagged', false)
                        ->where('location', 'ilike', "%{$query}%")
                        ->distinct()
                        ->limit(5)
                        ->pluck('location');
                    
                    $suggestions['locations'] = $locationSuggestions;
                }

                return $suggestions;
            });

            return response()->json($suggestions);

        } catch (\Exception $e) {
            Log::error('Error fetching search suggestions', [$e->getMessage()]);
            return response()->json(['message' => 'Something went wrong'], 500);
        }
    }

    /**
     * Extract skills from job requirements text
     */
    private function extractSkills(string $requirements = null): string
    {
        if (empty($requirements)) {
            return '';
        }

        // Common programming languages and technologies
        $commonSkills = [
            'PHP', 'Laravel', 'JavaScript', 'React', 'Vue', 'Angular', 'Node.js',
            'Python', 'Django', 'Java', 'Spring', 'C#', '.NET', 'Go', 'Rust',
            'MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Docker', 'Kubernetes',
            'AWS', 'GCP', 'Azure', 'Git', 'REST API', 'GraphQL', 'HTML', 'CSS'
        ];

        $foundSkills = [];
        foreach ($commonSkills as $skill) {
            if (stripos($requirements, $skill) !== false) {
                $foundSkills[] = $skill;
            }
        }

        return implode(', ', array_slice($foundSkills, 0, 6)); // Limit to 6 skills
    }

    /**
     * Check if job is remote-friendly
     */
    private function isRemoteJob($job): bool
    {
        $remoteKeywords = ['remote', 'work from home', 'wfh', 'telecommute', 'anywhere'];
        
        $searchText = strtolower($job->location . ' ' . $job->description . ' ' . $job->requirements);
        
        foreach ($remoteKeywords as $keyword) {
            if (strpos($searchText, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Check if user address is complete (only province and kabupaten required)
     */
    private function isAddressComplete($user): bool
    {
        return !empty($user->provinsi) && !empty($user->kabupaten);
    }
}