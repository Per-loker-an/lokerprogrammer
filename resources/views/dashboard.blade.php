<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width,initial-scale=1" name="viewport">
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>Company Dashboard - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.0/cdn.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #fff 0, #f8f9fa 50%, #f60 100%);
        }
        
        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(255, 102, 0, .1), 0 4px 6px -2px rgba(0, 0, 0, .05);
        }
        
        .animate-fade-in {
            animation: fadeIn .5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        body {
            background-color: #fff;
            color: #1a1a1a;
        }
        
        .bg-custom-card {
            background-color: #fff;
            border: 1px solid #e5e7eb;
        }
        
        .text-custom-muted {
            color: #6b7280;
        }
        
        .text-custom-secondary {
            color: #9ca3af;
        }
        
        .border-custom {
            border-color: #e5e7eb;
        }
        
        .hover-custom:hover {
            background-color: #f9fafb;
        }
        
        .focus-custom:focus {
            border-color: #f60;
            box-shadow: 0 0 0 .2rem rgba(255, 102, 0, .25);
        }
        
        .btn-orange {
            background: linear-gradient(135deg, #f60 0, #ff8533 100%);
            border: none;
            color: #fff;
        }
        
        .btn-orange:hover {
            background: linear-gradient(135deg, #e55a00 0, #f60 100%);
            color: #fff;
        }
        
        .bg-gray-900 {
            background-color: #fff !important;
        }
        
        .bg-gray-800 {
            background-color: #f8f9fa !important;
        }
        
        .bg-gray-700 {
            background-color: #e5e7eb !important;
        }
        
        .text-white {
            color: #1a1a1a !important;
        }
        
        .divide-gray-700 > * + * {
            border-color: #e5e7eb !important;
        }
        
        .navbar .text-white {
            color: #fff !important;
        }
        
        .navbar h1 {
            color: #fff !important;
        }
        
        .navbar span {
            color: #fff !important;
        }
        
        .navbar button {
            color: #fff !important;
        }
        
        .modal-content {
            background-color: #fff;
            border: 1px solid #e5e7eb;
            color: #1a1a1a;
        }

        /* Enhanced category select styles */
        .category-select-wrapper {
            position: relative;
        }

        .category-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .category-option {
            display: flex;
            align-items: center;
            padding: 8px 12px;
        }

        .category-loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .job-category-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .category-stats {
            background: linear-gradient(135deg, rgba(255, 102, 0, 0.05), rgba(255, 133, 51, 0.05));
            border: 1px solid rgba(255, 102, 0, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #ff6600;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .success-message {
            background-color: #d1edff;
            border: 1px solid #4ade80;
            color: #166534;
        }

        .error-message {
            background-color: #fef2f2;
            border: 1px solid #ef4444;
            color: #dc2626;
        }
    </style>
</head>

<body class="bg-gray-900 min-h-screen">
    <!-- Navigation -->
    <nav class="z-50 gradient-bg shadow-lg sticky top-0">
        <div class="mx-auto lg:px-8 max-w-7xl px-4 sm:px-6">
            <div class="items-center flex justify-between h-16">
                <div class="items-center flex">
                    <i class="fas fa-briefcase mr-3 text-2xl text-white"></i>
                    <h1 class="text-white font-bold text-xl">{{ config('app.name') }}</h1>
                </div>
                <div class="items-center flex space-x-4">
                    <span class="text-white" id="userName">Welcome, Company</span>
                    <button class="transition duration-300 py-2 px-4 text-white bg-opacity-20 bg-white hover:bg-opacity-30 rounded-lg" id="logoutBtn">
                        <i class="fas mr-2 fa-sign-out-alt"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Dashboard -->
    <div class="mx-auto lg:px-8 max-w-7xl px-4 sm:px-6 py-8" x-data="enhancedDashboard()">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-black font-bold mb-2 text-3xl">Job Management Dashboard</h2>
            <p class="text-custom-muted">Manage your job postings and track applications</p>
        </div>

        <!-- Category Statistics -->
        <div class="category-stats" x-show="categories.length > 0" x-transition>
            <h3 class="text-lg font-semibold text-black mb-4">
                <i class="fas fa-chart-bar mr-2 text-orange-600"></i>
                Category Statistics
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <template x-for="stat in categoryStats" :key="stat.category_id">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-600" x-text="stat.job_count"></div>
                        <div class="text-sm text-custom-muted" x-text="stat.category_name"></div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-4">
            <div class="bg-custom-card card-shadow rounded-xl p-6">
                <div class="items-center flex">
                    <div class="rounded-full p-3 bg-orange-100">
                        <i class="fas text-xl text-orange-600 fa-briefcase"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Total Jobs</p>
                        <p class="text-black font-bold text-2xl" x-text="jobs.length"></p>
                    </div>
                </div>
            </div>

            <div class="bg-custom-card card-shadow rounded-xl p-6">
                <div class="items-center flex">
                    <div class="rounded-full p-3 bg-green-100">
                        <i class="fas text-xl fa-check-circle text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Active Jobs</p>
                        <p class="text-black font-bold text-2xl" x-text="jobs.filter(job => job.status === 'open').length"></p>
                    </div>
                </div>
            </div>

            <div class="bg-custom-card card-shadow rounded-xl p-6">
                <div class="items-center flex">
                    <div class="rounded-full p-3 bg-yellow-100">
                        <i class="fas text-xl fa-clock text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Closed Jobs</p>
                        <p class="text-black font-bold text-2xl" x-text="jobs.filter(job => job.status === 'closed').length"></p>
                    </div>
                </div>
            </div>

            <div class="bg-custom-card card-shadow rounded-xl p-6">
                <div class="items-center flex">
                    <div class="rounded-full p-3 bg-blue-100">
                        <i class="fas text-xl text-blue-600 fa-tags"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Categories Used</p>
                        <p class="text-black font-bold text-2xl" x-text="getUniqueCategoriesCount()"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="gap-4 flex flex-col mb-8 sm:flex-row">
            <button class="px-6 py-3 rounded-lg duration-300 flex items-center justify-center transition btn-orange hover:from-orange-700 hover:to-orange-600" @click="showCreateModal = true">
                <i class="fas mr-2 fa-plus"></i>Post New Job
            </button>
            <button class="text-black border border-custom bg-white duration-300 flex hover:bg-gray-50 items-center justify-center px-6 py-3 rounded-lg transition" @click="refreshJobs()">
                <i class="fas mr-2 fa-refresh"></i>Refresh
            </button>
            <button class="text-black border border-custom bg-white duration-300 flex hover:bg-gray-50 items-center justify-center px-6 py-3 rounded-lg transition" @click="refreshCategories()">
                <i class="fas mr-2 fa-sync-alt"></i>Sync Categories
            </button>
        </div>

        <!-- Job Listings Table -->
        <div class="bg-custom-card card-shadow rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-custom flex justify-between items-center">
                <h3 class="text-black text-lg font-semibold">Your Job Postings</h3>
                <div class="flex items-center gap-4">
                    <!-- Category Filter -->
                    <div class="category-select-wrapper">
                        <select class="category-select border border-custom bg-white focus-custom px-3 py-2 rounded-md text-sm" x-model="filterByCategory" @change="filterJobs()">
                            <option value="">All Categories</option>
                            <template x-for="category in categories" :key="category.id">
                                <option :value="category.id" x-text="category.name"></option>
                            </template>
                        </select>
                    </div>
                    <!-- Status Filter -->
                    <select class="border border-custom bg-white focus-custom px-3 py-2 rounded-md text-sm" x-model="filterByStatus" @change="filterJobs()">
                        <option value="">All Status</option>
                        <option value="open">Active</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Job Title</th>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Category</th>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Type</th>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Location</th>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Salary</th>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Status</th>
                            <th class="font-medium text-xs px-6 py-3 text-custom-secondary text-left tracking-wider uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-custom-card divide-gray-700 divide-y">
                        <template x-for="job in filteredJobs" :key="job.id">
                            <tr class="transition duration-200 hover-custom">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-black font-medium text-sm" x-text="job.title"></div>
                                    <div class="text-sm text-custom-secondary" x-text="formatDate(job.created_at)"></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="job-category-badge bg-blue-100 text-blue-800">
                                        <i class="fas fa-tag"></i>
                                        <span x-text="getCategoryName(job.category_id) || 'No Category'"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span x-text="formatJobType(job.job_type)" class="font-medium text-xs capitalize inline-flex items-center px-2.5 py-0.5 rounded-full bg-orange-100 text-orange-800"></span>
                                </td>
                                <td class="text-black text-sm capitalize px-6 py-4 whitespace-nowrap" x-text="job.location"></td>
                                <td class="text-black text-sm px-6 py-4 whitespace-nowrap" x-text="job.salary_range"></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span x-text="job.status" class="font-medium text-xs capitalize inline-flex items-center px-2.5 py-0.5 rounded-full" :class="job.status === 'open' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"></span>
                                </td>
                                <td class="font-medium text-sm px-6 py-4 whitespace-nowrap">
                                    <div class="space-x-2 flex">
                                        <button class="transition duration-200 hover:text-orange-500 text-orange-600" @click="editJob(job)" title="Edit Job">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="transition duration-200" @click="toggleJobStatus(job)" :class="job.status === 'open' ? 'text-yellow-600 hover:text-yellow-500' : 'text-green-600 hover:text-green-500'" :title="job.status === 'open' ? 'Close Job' : 'Reopen Job'">
                                            <i :class="job.status === 'open' ? 'fas fa-pause' : 'fas fa-play'"></i>
                                        </button>
                                        <button class="transition duration-200 hover:text-red-500 text-red-600" @click="deleteJob(job.id)" title="Delete Job">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <!-- Empty State -->
                <div class="py-12 text-center" x-show="filteredJobs.length === 0 && !isLoadingJobs">
                    <div x-show="jobs.length === 0">
                        <i class="fas fa-briefcase mb-4 text-4xl text-custom-secondary"></i>
                        <h3 class="text-black font-medium mb-2 text-lg">No job postings yet</h3>
                        <p class="mb-4 text-custom-secondary">Get started by posting your first job opening.</p>
                        <button class="px-6 rounded-lg duration-300 transition btn-orange hover:bg-orange-700 py-2" @click="showCreateModal = true">
                            <i class="fas mr-2 fa-plus"></i>Post Your First Job
                        </button>
                    </div>
                    <div x-show="jobs.length > 0 && filteredJobs.length === 0">
                        <i class="fas fa-filter mb-4 text-4xl text-custom-secondary"></i>
                        <h3 class="text-black font-medium mb-2 text-lg">No jobs match your filters</h3>
                        <p class="mb-4 text-custom-secondary">Try adjusting your category or status filters.</p>
                        <button class="px-4 py-2 text-orange-600 bg-orange-50 rounded-lg hover:bg-orange-100 transition duration-200" @click="clearFilters()">
                            <i class="fas mr-2 fa-times"></i>Clear Filters
                        </button>
                    </div>
                </div>

                <!-- Loading State -->
                <div class="py-12 text-center" x-show="isLoadingJobs">
                    <div class="loading-spinner mx-auto mb-4"></div>
                    <p class="text-custom-secondary">Loading your job postings...</p>
                </div>
            </div>
        </div>

        <!-- Job Create/Edit Modal -->
        <div class="w-full bg-black bg-opacity-70 fixed h-full inset-0 overflow-y-auto z-50" x-show="showCreateModal || editingJob" x-transition:enter="transition ease-out duration-300" x-transition:enter-end="opacity-100" x-transition:enter-start="opacity-0">
            <div class="mx-auto bg-white border border-custom lg:w-1/2 md:w-3/4 p-5 relative rounded-md shadow-lg top-20 w-11/12">
                <div class="mt-3">
                    <div class="items-center flex justify-between mb-4">
                        <h3 class="text-black font-medium text-lg" x-text="editingJob ? 'Edit Job Posting' : 'Create New Job Posting'"></h3>
                        <button class="hover:text-black text-custom-secondary" @click="closeModal()">
                            <i class="fas text-xl fa-times"></i>
                        </button>
                    </div>

                    <form @submit.prevent="submitJob()" class="space-y-4">
                        <div class="gap-4 grid grid-cols-1 md:grid-cols-2">
                            <div>
                                <label class="text-black font-medium text-sm block mb-2">Job Title *</label>
                                <input class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" x-model="jobForm.title" required>
                            </div>
                            
                            <div>
                                <label class="text-black font-medium text-sm block mb-2">
                                    Category *
                                    <span x-show="isLoadingCategories" class="ml-2">
                                        <span class="loading-spinner"></span>
                                    </span>
                                </label>
                                <div class="category-select-wrapper">
                                    <select class="category-select text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" required x-model="jobForm.category_id" :disabled="isLoadingCategories">
                                        <option value="">Select Category</option>
                                        <template x-for="category in categories" :key="category.id">
                                            <option :value="category.id" x-text="category.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <div x-show="categories.length === 0 && !isLoadingCategories" class="mt-2 text-sm text-custom-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    No categories available. Please contact admin to add categories.
                                </div>
                            </div>
                        </div>

                        <div class="gap-4 grid grid-cols-1 md:grid-cols-2">
                            <div>
                                <label class="text-black font-medium text-sm block mb-2">Job Type *</label>
                                <select class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" required x-model="jobForm.job_type">
                                    <option value="">Select Job Type</option>
                                    <option value="full_time">Full Time</option>
                                    <option value="part_time">Part Time</option>
                                    <option value="contract">Contract</option>
                                    <option value="internship">Internship</option>
                                    <option value="freelance">Freelance</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="text-black font-medium text-sm block mb-2">Location *</label>
                                <input class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" x-model="jobForm.location" required>
                            </div>
                        </div>

                        <div>
                            <label class="text-black font-medium text-sm block mb-2">Salary Range *</label>
                            <input class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" x-model="jobForm.salary_range" required placeholder="e.g., Rp 5,000,000 - Rp 10,000,000 or Negotiable">
                        </div>

                        <div>
                            <label class="text-black font-medium text-sm block mb-2">Job Description *</label>
                            <textarea class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" placeholder="Describe the job position, responsibilities, and what the candidate will do..." required rows="4" x-model="jobForm.description"></textarea>
                        </div>

                        <div>
                            <label class="text-black font-medium text-sm block mb-2">Requirements *</label>
                            <textarea class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" placeholder="List the required skills, experience, qualifications, and education..." required rows="4" x-model="jobForm.requirements"></textarea>
                        </div>

                        <div class="gap-4 grid grid-cols-1 md:grid-cols-2">
                            <div>
                                <label class="text-black font-medium text-sm block mb-2">WhatsApp Contact *</label>
                                <input class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" x-model="jobForm.contact_whatsapp" required placeholder="e.g., +62812345678">
                            </div>
                            
                            <div>
                                <label class="text-black font-medium text-sm block mb-2">Email Contact *</label>
                                <input class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" x-model="jobForm.contact_email" required type="email">
                            </div>
                        </div>

                        <div>
                            <label class="text-black font-medium text-sm block mb-2">Application Link (Optional)</label>
                            <input class="text-black border border-custom bg-white focus-custom px-3 py-2 rounded-md w-full" x-model="jobForm.application_link" placeholder="https://..." type="url">
                        </div>

                        <div class="items-center flex justify-end pt-4 space-x-3">
                            <button class="text-black font-medium text-sm bg-gray-100 border border-custom duration-300 hover:bg-gray-200 px-4 py-2 rounded-md transition" @click="closeModal()" type="button">
                                Cancel
                            </button>
                            <button class="font-medium text-sm duration-300 px-4 py-2 rounded-md transition btn-orange disabled:opacity-50 hover:bg-orange-700 text-white" type="submit" :disabled="isSubmitting || isLoadingCategories">
                                <span x-text="editingJob ? 'Update Job' : 'Post Job'" x-show="!isSubmitting"></span>
                                <span x-show="isSubmitting">
                                    <i class="fas mr-2 fa-spin fa-spinner"></i>Processing...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Toast Notification -->
        <div class="z-50 fixed right-4 top-4" x-show="message" x-transition:enter="transition ease-out duration-300" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:enter-start="opacity-0 transform translate-y-2">
            <div class="px-6 py-3 rounded-lg shadow-lg text-white" :class="messageType === 'success' ? 'bg-green-500' : 'bg-red-500'">
                <div class="items-center flex">
                    <i class="mr-2" :class="messageType === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
                    <span x-text="message"></span>
                    <button class="text-white hover:text-gray-200 ml-4" @click="message = ''">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function enhancedDashboard() {
            return {
                // Data
                user: null,
                jobs: [],
                filteredJobs: [],
                categories: [],
                categoryStats: [],
                
                // UI State
                showCreateModal: false,
                editingJob: null,
                isSubmitting: false,
                isLoadingJobs: false,
                isLoadingCategories: false,
                message: '',
                messageType: 'success',
                
                // Filters
                filterByCategory: '',
                filterByStatus: '',
                
                // Form
                jobForm: {
                    title: '',
                    category_id: '',
                    job_type: '',
                    location: '',
                    salary_range: '',
                    description: '',
                    requirements: '',
                    contact_whatsapp: '',
                    contact_email: '',
                    application_link: ''
                },

                // Initialization
                async init() {
                    await this.loadUser();
                    await this.loadCategories();
                    await this.loadJobs();
                },

                // User Management
                async loadUser() {
                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch('/api/v1/profile', {
                            headers: {
                                Authorization: 'Bearer ' + token,
                                Accept: 'application/json'
                            }
                        });

                        if (!response.ok) {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error('Failed to load user profile');
                        }

                        const userData = await response.json();
                        this.user = userData;
                        document.getElementById('userName').textContent = 'Welcome, ' + userData.name;

                    } catch (error) {
                        console.error('Error loading user:', error);
                        this.showMessage('Failed to load user profile', 'error');
                        localStorage.removeItem('auth_token');
                        window.location.href = '/';
                    }
                },

                // Categories Management
                async loadCategories() {
                    this.isLoadingCategories = true;
                    
                    try {
                        const response = await fetch('/api/v1/categories', {
                            headers: {
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (!response.ok) {
                            throw new Error('Failed to load categories');
                        }

                        const categoriesData = await response.json();
                        this.categories = categoriesData;
                        this.calculateCategoryStats();
                        
                        console.log('Categories loaded:', this.categories);

                    } catch (error) {
                        console.error('Error loading categories:', error);
                        this.showMessage('Failed to load categories', 'error');
                        this.categories = [];
                    } finally {
                        this.isLoadingCategories = false;
                    }
                },

                async refreshCategories() {
                    this.showMessage('Syncing categories...', 'success');
                    await this.loadCategories();
                    this.showMessage('Categories synchronized', 'success');
                },

                getCategoryName(categoryId) {
                    if (!categoryId) return 'No Category';
                    const category = this.categories.find(cat => cat.id == categoryId);
                    return category ? category.name : 'Unknown Category';
                },

                calculateCategoryStats() {
                    const stats = {};
                    
                    // Initialize stats for all categories
                    this.categories.forEach(category => {
                        stats[category.id] = {
                            category_id: category.id,
                            category_name: category.name,
                            job_count: 0
                        };
                    });

                    // Count jobs per category
                    this.jobs.forEach(job => {
                        if (job.category_id && stats[job.category_id]) {
                            stats[job.category_id].job_count++;
                        }
                    });

                    // Convert to array and filter out categories with 0 jobs
                    this.categoryStats = Object.values(stats)
                        .filter(stat => stat.job_count > 0)
                        .sort((a, b) => b.job_count - a.job_count);
                },

                getUniqueCategoriesCount() {
                    const uniqueCategories = new Set(
                        this.jobs
                            .filter(job => job.category_id)
                            .map(job => job.category_id)
                    );
                    return uniqueCategories.size;
                },

                // Jobs Management
                async loadJobs() {
                    this.isLoadingJobs = true;
                    
                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch('/api/v1/jobs', {
                            headers: {
                                Authorization: 'Bearer ' + token,
                                Accept: 'application/json'
                            }
                        });

                        if (!response.ok) {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error('Failed to load jobs');
                        }

                        const jobsData = await response.json();
                        this.jobs = jobsData.data || [];
                        this.filterJobs();
                        this.calculateCategoryStats();

                    } catch (error) {
                        console.error('Error loading jobs:', error);
                        this.showMessage('Failed to load jobs', 'error');
                    } finally {
                        this.isLoadingJobs = false;
                    }
                },

                filterJobs() {
                    let filtered = [...this.jobs];

                    if (this.filterByCategory) {
                        filtered = filtered.filter(job => job.category_id == this.filterByCategory);
                    }

                    if (this.filterByStatus) {
                        filtered = filtered.filter(job => job.status === this.filterByStatus);
                    }

                    this.filteredJobs = filtered;
                },

                clearFilters() {
                    this.filterByCategory = '';
                    this.filterByStatus = '';
                    this.filterJobs();
                },

                async refreshJobs() {
                    this.showMessage('Refreshing jobs...', 'success');
                    await this.loadJobs();
                    this.showMessage('Jobs refreshed', 'success');
                },

                // Job CRUD Operations
                async submitJob() {
                    this.isSubmitting = true;
                    
                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const url = this.editingJob ? `/api/v1/jobs/${this.editingJob.id}` : '/api/v1/jobs';
                        const method = this.editingJob ? 'PUT' : 'POST';

                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                Authorization: 'Bearer ' + token,
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.jobForm)
                        });

                        const responseData = await response.json();

                        if (response.ok) {
                            this.showMessage(
                                responseData.message || (this.editingJob ? 'Job updated successfully' : 'Job posted successfully'), 
                                'success'
                            );
                            this.closeModal();
                            await this.loadJobs();
                        } else {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error(responseData.message || 'Failed to save job');
                        }

                    } catch (error) {
                        console.error('Error submitting job:', error);
                        this.showMessage(error.message || 'Failed to save job', 'error');
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                editJob(job) {
                    this.editingJob = job;
                    this.jobForm = { ...job };
                    // Ensure category_id is properly set
                    if (!this.jobForm.category_id) {
                        this.jobForm.category_id = '';
                    }
                    this.showCreateModal = true;
                },

                async toggleJobStatus(job) {
                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch(`/api/v1/jobs/close/${job.id}`, {
                            method: 'PUT',
                            headers: {
                                Authorization: 'Bearer ' + token,
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (response.ok) {
                            this.showMessage(
                                job.status === 'open' ? 'Job closed successfully' : 'Job reopened successfully',
                                'success'
                            );
                            await this.loadJobs();
                        } else {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error('Failed to update job status');
                        }

                    } catch (error) {
                        console.error('Error toggling job status:', error);
                        this.showMessage('Failed to update job status', 'error');
                    }
                },

                async deleteJob(jobId) {
                    if (!confirm('Are you sure you want to delete this job posting?')) {
                        return;
                    }

                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch(`/api/v1/jobs/${jobId}`, {
                            method: 'DELETE',
                            headers: {
                                Authorization: 'Bearer ' + token,
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (response.ok) {
                            this.showMessage('Job deleted successfully', 'success');
                            await this.loadJobs();
                        } else {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error('Failed to delete job');
                        }

                    } catch (error) {
                        console.error('Error deleting job:', error);
                        this.showMessage('Failed to delete job', 'error');
                    }
                },

                // Modal Management
                closeModal() {
                    this.showCreateModal = false;
                    this.editingJob = null;
                    this.jobForm = {
                        title: '',
                        category_id: '',
                        job_type: '',
                        location: '',
                        salary_range: '',
                        description: '',
                        requirements: '',
                        contact_whatsapp: '',
                        contact_email: '',
                        application_link: ''
                    };
                },

                // Utility Functions
                formatDate(dateString) {
                    return new Date(dateString).toLocaleDateString('id-ID');
                },

                formatJobType(jobType) {
                    const types = {
                        full_time: 'Full Time',
                        part_time: 'Part Time',
                        contract: 'Contract',
                        internship: 'Internship',
                        freelance: 'Freelance'
                    };
                    return types[jobType] || jobType;
                },

                showMessage(message, type = 'success') {
                    this.message = message;
                    this.messageType = type;
                    setTimeout(() => {
                        this.message = '';
                    }, 5000);
                }
            }
        }

        // Logout functionality
        async function logout() {
            try {
                const response = await fetch('/api/v1/logout', {
                    method: 'POST',
                    headers: {
                        Authorization: 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (response.ok) {
                    localStorage.removeItem('auth_token');
                    window.location.href = '/';
                } else {
                    console.warn('Logout API returned non-OK status:', response.status);
                    localStorage.removeItem('auth_token');
                    window.location.href = '/';
                }
            } catch (error) {
                console.error('Logout API error', error);
                localStorage.removeItem('auth_token');
                window.location.href = '/';
            }
        }

        // Initialize logout button
        document.getElementById('logoutBtn').addEventListener('click', function() {
            logout();
        });
    </script>
</body>
</html>