<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }

        .search-box {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .job-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            background: white;
        }

        .job-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .company-logo {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #6c757d;
        }

        .job-type-badge {
            font-size: 12px;
            padding: 4px 8px;
        }

        .salary-text {
            color: #28a745;
            font-weight: 600;
        }

        .filter-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }

        /* New styles for job details */
        .job-detail-section {
            margin-bottom: 1.5rem;
        }

        .job-detail-label {
            font-weight: 600;
            color: #495057;
        }

        .detail-icon {
            width: 24px;
            text-align: center;
            margin-right: 8px;
            color: #6c757d;
        }

        .btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .profile-img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }

        .dropdown-toggle::after {
            display: none;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="fas fa-briefcase me-2"></i>{{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Perusahaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Gaji</a>
                    </li>
                </ul>
                <ul class="navbar-nav" id="authNav">
                    <!-- Auth links will be populated by JavaScript -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-4">Temukan Pekerjaan Impian Anda</h1>
                    <p class="lead mb-5">Ribuan lowongan kerja dari perusahaan terpercaya menunggu Anda</p>

                    <!-- Search Form -->
                    <div class="search-box">
                        <form id="jobSearchForm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" class="form-control" name="search"
                                            placeholder="Posisi atau perusahaan" id="searchInput">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control" name="location" placeholder="Lokasi"
                                            id="locationInput">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="job_type" id="jobTypeSelect">
                                        <option value="">Semua Jenis</option>
                                        <option value="full_time">Full Time</option>
                                        <option value="part_time">Part Time</option>
                                        <option value="contract">Kontrak</option>
                                        <option value="internship">Magang</option>
                                        <option value="freelance">Freelance</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Cari
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Filters Sidebar -->
                <div class="col-lg-3">
                    <div class="filter-section">
                        <h5 class="mb-3">Filter Pencarian</h5>

                        <div class="mb-3">
                            <label class="form-label">Rentang Gaji</label>
                            <input type="text" class="form-control" name="salary_range"
                                placeholder="Contoh: 5-10 juta" id="salaryInput">
                        </div>

                        <button type="button" class="btn btn-outline-primary w-100" id="applyFilters">
                            Terapkan Filter
                        </button>

                        <button type="button" class="btn btn-outline-secondary w-100 mt-2" id="clearFilters">
                            Hapus Filter
                        </button>
                    </div>
                </div>

                <!-- Job Listings -->
                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 id="resultsCount">Memuat lowongan kerja...</h4>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown">
                                Urutkan
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" data-sort="newest">Terbaru</a></li>
                                <li><a class="dropdown-item" href="#" data-sort="oldest">Terlama</a></li>
                                <li><a class="dropdown-item" href="#" data-sort="salary">Gaji</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Loading Spinner -->
                    <div class="loading-spinner" id="loadingSpinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Memuat...</span>
                        </div>
                        <p class="mt-2">Sedang memuat lowongan kerja...</p>
                    </div>

                    <!-- Job Results -->
                    <div id="jobResults">
                        <!-- Job cards will be populated here via JavaScript -->
                    </div>

                    <!-- No Results -->
                    <div class="no-results d-none" id="noResults">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h5>Tidak ada lowongan yang ditemukan</h5>
                        <p>Coba ubah kata kunci pencarian atau filter Anda</p>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Job pagination" id="paginationContainer">
                        <!-- Pagination will be populated here -->
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Detail Modal -->
    <div class="modal fade" id="jobDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jobDetailTitle">Detail Pekerjaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="jobDetailContent">
                    <!-- Job details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        class JobPortal {
            constructor() {
                this.currentPage = 1;
                this.currentFilters = {};
                this.isAuthenticated = this.checkAuthStatus();
                if (this.isAuthenticated) {
                    this.userProfile = this.getUserProfile();
                }
                this.init();
            }

            async init() {
                if (this.isAuthenticated && this.userProfile) {
                    this.userProfile = await  this.userProfile
                }
                this.renderAuthNav(); // Render auth navigation
                this.loadJobs();
                this.bindEvents();
            }

            checkAuthStatus() {
                const token = localStorage.getItem('auth_token')
                return !!token;
            }

            async getUserProfile() {
                try {
                    const response = await fetch('/api/v1/profile', {
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json'
                        }
                    });
                    const profile = await response.json();
                    return profile;
                } catch (error) {
                    console.error('Profile API error', error);
                    return null
                }
            }

            renderAuthNav() {
                const authNav = document.getElementById('authNav');

                if (this.isAuthenticated) {
                    authNav.innerHTML = `
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                ${this.userProfile?.avatar
                                    ? `<img src="${this.userProfile.avatar}" class="profile-img" alt="Profile">`
                                    : `<i class="fas fa-user-circle me-1"></i>`}
                                ${this.userProfile?.name || 'Profile'}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/dashboard"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" id="logoutBtn"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                    `;

                    // Add logout functionality
                    document.getElementById('logoutBtn').addEventListener('click', (e) => {
                        e.preventDefault();
                        this.logout();
                    });
                } else {
                    authNav.innerHTML = `
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                        </li>
                    `;
                }
            }

            // Logout function
            async logout() {
                try {
                    await fetch('/api/v1/logout', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    localStorage.removeItem('auth_token');
                    window.location.href = '/login';
                } catch (e) {
                    console.error('Logout API error', e);
                }
            }

            bindEvents() {
                // Search form submission
                document.getElementById('jobSearchForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.performSearch();
                });

                // Apply filters
                document.getElementById('applyFilters').addEventListener('click', () => {
                    this.performSearch();
                });

                // Clear filters
                document.getElementById('clearFilters').addEventListener('click', () => {
                    this.clearAllFilters();
                });

                // Sort dropdown
                document.querySelectorAll('[data-sort]').forEach(item => {
                    item.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.sortJobs(e.target.dataset.sort);
                    });
                });
            }

            async loadJobs(page = 1) {
                this.showLoading(true);

                try {
                    const params = new URLSearchParams({
                        page: page,
                        ...this.currentFilters
                    });

                    const response = await fetch(`/api/v1/homepage?${params}`);
                    const data = await response.json();

                    this.renderJobs(data.data);
                    this.renderPagination(data);
                    this.updateResultsCount(data.total);

                } catch (error) {
                    console.error('Error loading jobs:', error);
                    this.showError('Gagal memuat lowongan kerja');
                } finally {
                    this.showLoading(false);
                }
            }

            performSearch() {
                const formData = new FormData(document.getElementById('jobSearchForm'));
                const salaryRange = document.getElementById('salaryInput').value;

                this.currentFilters = {};

                for (let [key, value] of formData.entries()) {
                    if (value.trim()) {
                        this.currentFilters[key] = value.trim();
                    }
                }

                if (salaryRange.trim()) {
                    this.currentFilters.salary_range = salaryRange.trim();
                }

                this.currentPage = 1;
                this.loadJobs(1);
            }

            clearAllFilters() {
                document.getElementById('jobSearchForm').reset();
                document.getElementById('salaryInput').value = '';
                this.currentFilters = {};
                this.currentPage = 1;
                this.loadJobs(1);
            }

            renderJobs(jobs) {
                const container = document.getElementById('jobResults');
                const noResults = document.getElementById('noResults');

                if (!jobs || jobs.length === 0) {
                    container.innerHTML = '';
                    noResults.classList.remove('d-none');
                    return;
                }

                noResults.classList.add('d-none');

                container.innerHTML = jobs.map(job => `
                    <div class="job-card" data-job-id="${job.id}">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="company-logo">
                                    ${job.company ? job.company.company_name.charAt(0).toUpperCase() : 'C'}
                                </div>
                            </div>
                            <div class="col">
                                <h5 class="mb-1">
                                    <a href="#" class="text-decoration-none job-title-link" data-job-id="${job.id}">
                                        ${job.title}
                                    </a>
                                </h5>
                                <p class="text-muted mb-1">
                                    ${job.company ? job.company.company_name : 'Perusahaan'}
                                </p>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i> ${job.location || 'Lokasi tidak tersedia'}
                                    </small>
                                    ${job.job_type ? `<span class="badge bg-light text-dark job-type-badge">${this.formatJobType(job.job_type)}</span>` : ''}
                                </div>
                                ${job.salary_range ? `<div class="salary-text">${job.salary_range}</div>` : ''}
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-outline-primary view-details" data-job-id="${job.id}">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');

                // Bind click events for job details
                container.querySelectorAll('.view-details, .job-title-link').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.showJobDetails(e.target.closest('[data-job-id]').dataset.jobId);
                    });
                });
            }

            renderPagination(data) {
                const container = document.getElementById('paginationContainer');

                if (data.last_page <= 1) {
                    container.innerHTML = '';
                    return;
                }

                let paginationHTML = '<ul class="pagination justify-content-center">';

                // Previous button
                if (data.current_page > 1) {
                    paginationHTML += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${data.current_page - 1}">Sebelumnya</a>
                    </li>`;
                }

                // Page numbers
                for (let i = Math.max(1, data.current_page - 2); i <= Math.min(data.last_page, data.current_page +
                    2); i++) {
                    paginationHTML += `<li class="page-item ${i === data.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
                }

                // Next button
                if (data.current_page < data.last_page) {
                    paginationHTML += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${data.current_page + 1}">Selanjutnya</a>
                    </li>`;
                }

                paginationHTML += '</ul>';
                container.innerHTML = paginationHTML;

                // Bind pagination events
                container.querySelectorAll('[data-page]').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        const page = parseInt(e.target.dataset.page);
                        this.currentPage = page;
                        this.loadJobs(page);
                    });
                });
            }

            checkAuthStatus() {
                const token = localStorage.getItem('auth_token')
                return !!token; // Return true jika token ada
            }

            async showJobDetails(id) {
                try {
                    const response = await fetch(`/api/v1/homepage/${id}`);
                    if (!response.ok) {
                        throw new Error('Job not found');
                    }
                    const job = await response.json();

                    document.getElementById('jobDetailTitle').textContent = job.title;

                    // Format job details
                    const jobDetailsHTML = `
                        <div class="job-detail-section">
                            <h4>${job.title}</h4>
                            <p class="text-muted">${job.company ? job.company.company_name : 'Perusahaan Tidak Diketahui'}</p>
                        </div>

                        <div class="job-detail-section">
                            <div class="d-flex flex-wrap gap-4 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt detail-icon"></i>
                                    <div>
                                        <div class="job-detail-label">Lokasi</div>
                                        <div>${job.location || 'Tidak tersedia'}</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <i class="fas fa-briefcase detail-icon"></i>
                                    <div>
                                        <div class="job-detail-label">Tipe Pekerjaan</div>
                                        <div>${this.formatJobType(job.job_type)}</div>
                                    </div>
                                </div>

                                ${job.salary_range ? `
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-money-bill-wave detail-icon"></i>
                                        <div>
                                            <div class="job-detail-label">Gaji</div>
                                            <div class="salary-text">${job.salary_range}</div>
                                        </div>
                                    </div>
                                    ` : ''}
                            </div>
                        </div>

                        <div class="job-detail-section">
                            <h5>Deskripsi Pekerjaan</h5>
                            <p>${job.description || 'Deskripsi tidak tersedia'}</p>
                        </div>

                        ${job.requirements ? `
                            <div class="job-detail-section">
                                <h5>Persyaratan</h5>
                                ${this.formatRequirements(job.requirements)}
                            </div>
                            ` : ''}

                        <div class="job-detail-section">
                            <h5>Kontak</h5>
                            ${this.isAuthenticated ? `
                                <div class="d-flex flex-wrap gap-4">
                                    ${job.contact_whatsapp ? `
                                <div class="d-flex align-items-center">
                                    <i class="fab fa-whatsapp detail-icon"></i>
                                    <div>
                                        <div class="job-detail-label">WhatsApp</div>
                                        <a href="https://wa.me/${this.formatWhatsAppNumber(job.contact_whatsapp)}"
                                        class="text-decoration-none"
                                        target="_blank">
                                            ${job.contact_whatsapp}
                                        </a>
                                    </div>
                                </div>
                                ` : ''}

                                    ${job.contact_email ? `
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope detail-icon"></i>
                                    <div>
                                        <div class="job-detail-label">Email</div>
                                        <a href="mailto:${job.contact_email}"
                                        class="text-decoration-none">
                                            ${job.contact_email}
                                        </a>
                                    </div>
                                </div>
                                ` : ''}
                                </div>
                                ` : `
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Silakan <a href="/login" class="alert-link">login</a> untuk melihat informasi kontak perusahaan
                                </div>
                                `}
                        </div>

                        ${job.application_link ? `
                            <div class="job-detail-section">
                                ${this.isAuthenticated ? `
                            <a href="${job.application_link}" class="btn btn-primary" target="_blank">
                                Lamar Sekarang <i class="fas fa-external-link-alt ms-2"></i>
                            </a>
                            ` : `
                            <button class="btn btn-primary" disabled>
                                Lamar Sekarang <i class="fas fa-external-link-alt ms-2"></i>
                            </button>
                            <p class="text-muted small mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Silakan <a href="/login">login</a> untuk mengakses link lamaran
                            </p>
                            `}
                            </div>
                            ` : ''}
                    `;

                    document.getElementById('jobDetailContent').innerHTML = jobDetailsHTML;

                    const modal = new bootstrap.Modal(document.getElementById('jobDetailModal'));
                    modal.show();

                } catch (error) {
                    console.error('Error loading job details:', error);
                    document.getElementById('jobDetailContent').innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            Gagal memuat detail pekerjaan: ${error.message || 'Silakan coba lagi nanti'}
                        </div>
                    `;
                    const modal = new bootstrap.Modal(document.getElementById('jobDetailModal'));
                    modal.show();
                }
            }

            formatRequirements(requirementsText) {
                if (!requirementsText) {
                    return '<p>Tidak tersedia</p>';
                }

                // Split requirements by new lines or periods
                const items = requirementsText.split(/[\n.]/).filter(item => item.trim() !== '');

                if (items.length > 0) {
                    return `<ul class="list-disc pl-4">${items.map(item => `<li>${item.trim()}</li>`).join('')}</ul>`;
                }
                return '<p>Tidak tersedia</p>';
            }

            formatWhatsAppNumber(number) {
                // Hapus semua karakter non-digit
                const cleaned = number.replace(/\D/g, '');

                // Jika nomor sudah diawali dengan kode negara (62 untuk Indonesia), return langsung
                if (cleaned.startsWith('62')) {
                    return cleaned;
                }

                // Jika nomor diawali dengan 0, ganti dengan 62
                if (cleaned.startsWith('0')) {
                    return '62' + cleaned.substring(1);
                }

                // Default return nomor yang sudah dibersihkan
                return cleaned;
            }

            formatJobType(jobType) {
                const types = {
                    'full_time': 'Full Time',
                    'part_time': 'Part Time',
                    'contract': 'Kontrak',
                    'internship': 'Magang',
                    'freelance': 'Freelance'
                };
                return types[jobType] || jobType;
            }

            updateResultsCount(total) {
                document.getElementById('resultsCount').textContent =
                    `${total} lowongan kerja ditemukan`;
            }

            showLoading(show) {
                const spinner = document.getElementById('loadingSpinner');
                const results = document.getElementById('jobResults');

                if (show) {
                    spinner.style.display = 'block';
                    results.style.opacity = '0.5';
                } else {
                    spinner.style.display = 'none';
                    results.style.opacity = '1';
                }
            }

            showError(message) {
                const container = document.getElementById('jobResults');
                container.innerHTML = `
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> ${message}
                    </div>
                `;
            }

            sortJobs(sortType) {
                // In a real implementation, you would send this to the server
                console.log('Sorting by:', sortType);
                // For now, just reload with current filters
                this.loadJobs(this.currentPage);
            }
        }

        // Initialize the job portal when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            new JobPortal();
        });
    </script>
</body>

</html>
