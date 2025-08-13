<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Company Dashboard - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.0/cdn.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #FFFFFF 0%, #f8f9fa 50%, #ff6600 100%);
        }

        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(255, 102, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            background-color: #FFFFFF;
            color: #1A1A1A;
        }

        .bg-custom-card {
            background-color: #FFFFFF;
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
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
        }

        .btn-orange {
            background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
            border: none;
            color: white;
        }

        .btn-orange:hover {
            background: linear-gradient(135deg, #e55a00 0%, #ff6600 100%);
            color: white;
        }

        .bg-gray-900 {
            background-color: #FFFFFF !important;
        }

        .bg-gray-800 {
            background-color: #f8f9fa !important;
        }

        .bg-gray-700 {
            background-color: #e5e7eb !important;
        }

        .text-white {
            color: #1A1A1A !important;
        }

        .divide-gray-700 > * + * {
            border-color: #e5e7eb !important;
        }

        .navbar .text-white {
            color: #FFFFFF !important;
        }

        .navbar h1 {
            color: #FFFFFF !important;
        }

        .navbar span {
            color: #FFFFFF !important;
        }

        .navbar button {
            color: #FFFFFF !important;
        }

        .modal-content {
            background-color: #FFFFFF;
            border: 1px solid #e5e7eb;
            color: #1A1A1A;
        }
    </style>
</head>

<body class="bg-gray-900 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-briefcase text-white text-2xl mr-3"></i>
                    <h1 class="text-white text-xl font-bold">{{ config('app.name') }}</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span id="userName" class="text-white">Welcome, Company</span>
                    <button id="logoutBtn"
                        class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-lg hover:bg-opacity-30 transition duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="dashboard()">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-black mb-2">Job Management Dashboard</h2>
            <p class="text-custom-muted">Manage your job postings and track applications</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-custom-card p-6 rounded-xl card-shadow">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-briefcase text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Total Jobs</p>
                        <p class="text-2xl font-bold text-black" x-text="jobs.length"></p>
                    </div>
                </div>
            </div>
            <div class="bg-custom-card p-6 rounded-xl card-shadow">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Active Jobs</p>
                        <p class="text-2xl font-bold text-black"
                            x-text="jobs.filter(job => job.status === 'open').length"></p>
                    </div>
                </div>
            </div>
            <div class="bg-custom-card p-6 rounded-xl card-shadow">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Closed Jobs</p>
                        <p class="text-2xl font-bold text-black"
                            x-text="jobs.filter(job => job.status === 'closed').length"></p>
                    </div>
                </div>
            </div>
            <div class="bg-custom-card p-6 rounded-xl card-shadow">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-users text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-custom-secondary text-sm">Applications</p>
                        <p class="text-2xl font-bold text-black">--</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 mb-8">
            <button @click="showCreateModal = true"
                class="btn-orange px-6 py-3 rounded-lg hover:from-orange-700 hover:to-orange-600 transition duration-300 flex items-center justify-center">
                <i class="fas fa-plus mr-2"></i>Post New Job
            </button>
            <button @click="refreshJobs()"
                class="bg-white text-black border border-custom px-6 py-3 rounded-lg hover:bg-gray-50 transition duration-300 flex items-center justify-center">
                <i class="fas fa-refresh mr-2"></i>Refresh
            </button>
        </div>

        <!-- Jobs Table -->
        <div class="bg-custom-card rounded-xl card-shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-custom">
                <h3 class="text-lg font-semibold text-black">Your Job Postings</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Job Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Salary</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-custom-secondary uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-custom-card divide-y divide-gray-700">
                        <template x-for="job in jobs" :key="job.id">
                            <tr class="hover-custom transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-black" x-text="job.title"></div>
                                    <div class="text-sm text-custom-secondary"
                                        x-text="new Date(job.created_at).toLocaleDateString()"></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize"
                                        x-text="job.category ? job.category.replace('_', ' ') : 'N/A'"></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 capitalize"
                                        x-text="job.job_type.replace('_', ' ')"></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-black capitalize"
                                    x-text="job.location"></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-black capitalize"
                                    x-text="job.salary_range"></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="job.status === 'open' ? 'bg-green-100 text-green-800' :
                                            'bg-red-100 text-red-800'"
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize"
                                        x-text="job.status"></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button @click="editJob(job)"
                                            class="text-orange-600 hover:text-orange-500 transition duration-200">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button @click="toggleJobStatus(job)"
                                            :class="job.status === 'open' ? 'text-yellow-600 hover:text-yellow-500' :
                                                'text-green-600 hover:text-green-500'"
                                            class="transition duration-200">
                                            <i :class="job.status === 'open' ? 'fas fa-pause' : 'fas fa-play'"></i>
                                        </button>
                                        <button @click="deleteJob(job.id)"
                                            class="text-red-600 hover:text-red-500 transition duration-200">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <!-- Empty State -->
                <div x-show="jobs.length === 0" class="text-center py-12">
                    <i class="fas fa-briefcase text-custom-secondary text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-black mb-2">No job postings yet</h3>
                    <p class="text-custom-secondary mb-4">Get started by posting your first job opening.</p>
                    <button @click="showCreateModal = true"
                        class="btn-orange px-6 py-2 rounded-lg hover:bg-orange-700 transition duration-300">
                        <i class="fas fa-plus mr-2"></i>Post Your First Job
                    </button>
                </div>
            </div>
        </div>

        <!-- Create/Edit Job Modal -->
        <div x-show="showCreateModal || editingJob" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            class="fixed inset-0 bg-black bg-opacity-70 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border border-custom w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-black"
                            x-text="editingJob ? 'Edit Job Posting' : 'Create New Job Posting'"></h3>
                        <button @click="closeModal()" class="text-custom-secondary hover:text-black">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <form @submit.prevent="submitJob()" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-black mb-2">Job Title *</label>
                                <input type="text" x-model="jobForm.title" required
                                    class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black mb-2">Category *</label>
                                <select x-model="jobForm.category" required
                                    class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom">
                                    <option value="">Select Category</option>
                                    <option value="backend">Backend</option>
                                    <option value="frontend">Frontend</option>
                                    <option value="fullstack">Fullstack</option>
                                    <option value="mobile">Mobile</option>
                                    <option value="devops">DevOps</option>
                                    <option value="other">Lain-lain</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-black mb-2">Job Type *</label>
                                <select x-model="jobForm.job_type" required
                                    class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom">
                                    <option value="">Select Job Type</option>
                                    <option value="full_time">Full Time</option>
                                    <option value="part_time">Part Time</option>
                                    <option value="contract">Contract</option>
                                    <option value="internship">Internship</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black mb-2">Location *</label>
                                <input type="text" x-model="jobForm.location" required
                                    class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-black mb-2">Salary Range *</label>
                            <input type="text" x-model="jobForm.salary_range" required
                                class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom"
                                placeholder="e.g., $50,000 - $70,000 or Negotiable">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-black mb-2">Requirements *</label>
                            <textarea x-model="jobForm.requirements" required rows="4"
                                class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom"
                                placeholder="Describe job requirements, qualifications, and responsibilities..."></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-black mb-2">WhatsApp Contact *</label>
                                <input type="text" x-model="jobForm.contact_whatsapp" required
                                    class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom"
                                    placeholder="e.g., +62812345678">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black mb-2">Email Contact *</label>
                                <input type="email" x-model="jobForm.contact_email" required
                                    class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-black mb-2">Application Link
                                (Optional)</label>
                            <input type="url" x-model="jobForm.application_link"
                                class="w-full px-3 py-2 border border-custom rounded-md bg-white text-black focus-custom"
                                placeholder="https://...">
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-4">
                            <button type="button" @click="closeModal()"
                                class="px-4 py-2 text-sm font-medium text-black bg-gray-100 border border-custom rounded-md hover:bg-gray-200 transition duration-300">
                                Cancel
                            </button>
                            <button type="submit" :disabled="isSubmitting"
                                class="btn-orange px-4 py-2 text-sm font-medium text-white rounded-md hover:bg-orange-700 disabled:opacity-50 transition duration-300">
                                <span x-show="!isSubmitting" x-text="editingJob ? 'Update Job' : 'Post Job'"></span>
                                <span x-show="isSubmitting">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>Processing...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <div x-show="message" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0" class="fixed top-4 right-4 z-50">
            <div :class="messageType === 'success' ? 'bg-green-500' : 'bg-red-500'"
                class="text-white px-6 py-3 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <i :class="messageType === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"
                        class="mr-2"></i>
                    <span x-text="message"></span>
                    <button @click="message = ''" class="ml-4 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mengganti nama fungsi menjadi dashboard()
        function dashboard() {
            return {
                user: null,
                jobs: [],
                showCreateModal: false,
                editingJob: null,
                isSubmitting: false,
                message: '',
                messageType: 'success',
                jobForm: {
                    title: '',
                    category: '',
                    job_type: '',
                    location: '',
                    salary_range: '',
                    requirements: '',
                    contact_whatsapp: '',
                    contact_email: '',
                    application_link: ''
                },

                init() {
                    this.loadUser();
                    this.loadJobs();
                },

                // Fungsi baru untuk memuat data user
                async loadUser() {
                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch('/api/v1/profile', {
                            headers: {
                                'Authorization': 'Bearer ' + token,
                                'Accept': 'application/json'
                            }
                        });

                        if (!response.ok) {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error('Failed to load user profile');
                        }

                        const data = await response.json();
                        this.user = data;
                        document.getElementById('userName').textContent = 'Welcome, ' + data.name;
                    } catch (error) {
                        console.error('Error loading user:', error);
                        this.showMessage('Failed to load user profile', 'error');
                        localStorage.removeItem('auth_token');
                        window.location.href = '/';
                    }
                },

                async loadJobs() {
                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch('/api/v1/jobs', {
                            headers: {
                                'Authorization': 'Bearer ' + token,
                                'Accept': 'application/json'
                            }
                        });

                        if (!response.ok) {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error('Failed to load jobs');
                        }

                        const data = await response.json();
                        this.jobs = data.data || [];
                    } catch (error) {
                        console.error('Error loading jobs:', error);
                        this.showMessage('Failed to load jobs', 'error');
                    }
                },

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
                                'Authorization': 'Bearer ' + token,
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.jobForm)
                        });

                        const data = await response.json();

                        if (response.ok) {
                            this.showMessage(data.message || (this.editingJob ? 'Job updated successfully' :
                                'Job posted successfully'), 'success');
                            this.closeModal();
                            this.loadJobs();
                        } else {
                            if (response.status === 401 || response.status === 403) {
                                window.location.href = '/';
                                return;
                            }
                            throw new Error(data.message || 'Failed to save job');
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
                    this.jobForm = {
                        ...job
                    };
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
                                'Authorization': 'Bearer ' + token,
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (response.ok) {
                            this.showMessage(job.status === 'open' ? 'Job closed successfully' :
                                'Job reopened successfully', 'success');
                            this.loadJobs();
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
                    if (!confirm('Are you sure you want to delete this job posting?')) return;

                    try {
                        const token = localStorage.getItem('auth_token');
                        if (!token) {
                            window.location.href = '/';
                            return;
                        }

                        const response = await fetch(`/api/v1/jobs/${jobId}`, {
                            method: 'DELETE',
                            headers: {
                                'Authorization': 'Bearer ' + token,
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (response.ok) {
                            this.showMessage('Job deleted successfully', 'success');
                            this.loadJobs();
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

                closeModal() {
                    this.showCreateModal = false;
                    this.editingJob = null;
                    this.jobForm = {
                        title: '',
                        category: '',
                        job_type: '',
                        location: '',
                        salary_range: '',
                        requirements: '',
                        contact_whatsapp: '',
                        contact_email: '',
                        application_link: ''
                    };
                },

                refreshJobs() {
                    this.loadJobs();
                    this.showMessage('Jobs refreshed', 'success');
                },

                showMessage(msg, type = 'success') {
                    this.message = msg;
                    this.messageType = type;
                    setTimeout(() => {
                        this.message = '';
                    }, 5000);
                }
            }
        }

        async function logout() {
            try {
                const response = await fetch('/api/v1/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                if (response.ok) {
                    localStorage.removeItem('token');
                    window.location.href = '/';
                } else {
                    console.warn('Logout API returned non-OK status:', response.status);
                }
            } catch (e) {
                console.error('Logout API error', e);
            }
        }

        document.getElementById('logoutBtn').addEventListener('click', function() {
            logout()
        });
    </script>
</body>

</html>
