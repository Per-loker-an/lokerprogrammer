<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobPortal - Temukan Pekerjaan Impian Anda</title>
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
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="fas fa-briefcase me-2"></i>JobPortal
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
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                    </li>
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
                    <button type="button" class="btn btn-primary">Lamar Sekarang</button>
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
                this.init();
            }

            init() {
                this.loadJobs();
                this.bindEvents();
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

                    console.log(data.data[0].id)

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
                console.log(jobs[0].id)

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
                        this.showJobDetails(e.target.dataset.jobId);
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

            async showJobDetails(id) {
                try {
                    const response = await fetch(`/api/v1/homepage/${id}`);
                    const job = await response.json();
                    console.log(job);

                    document.getElementById('jobDetailTitle').textContent = job.title;
                    document.getElementById('jobDetailContent').innerHTML = `
                        <div>
                            <div>
                                <div>
                                    <h2>${job.title || 'Judul Tidak Tersedia'}</h2>
                                    <p>${job.company ? job.company.company_name : 'Perusahaan Tidak Tersedia'}</p>

                                    <div>
                                        <i class="fas fa-map-marker-alt"></i>
                                        <p>${job.location || 'Lokasi Tidak Tersedia'}</p>
                                    </div>

                                    <div>
                                        <span>
                                            ${this.formatJobType(job.job_type)}
                                        </span>
                                    </div>

                                    ${job.salary_range ? `
                                    <div>
                                        <h6>Rentang Gaji</h6>
                                        <p>${job.salary_range}</p>
                                    </div>
                                    ` : ''}

                                    <div>
                                        <h6>Deskripsi</h6>
                                        <p>${job.description || 'Deskripsi tidak tersedia'}</p>
                                    </div>
                                </div>

                                <div>
                                    ${job.requirements ? `
                                    <div>
                                        <h6>Persyaratan</h6>
                                        <div>
                                            ${this.formatRequirements(job.requirements)}
                                        </div>
                                    </div>
                                    ` : ''}

                                    <div>
                                        <h6>Kontak</h6>
                                        <div>
                                            <i class="fab fa-whatsapp"></i>
                                            <p>${job.contact_whatsapp || 'Tidak tersedia'}</p>
                                        </div>
                                        <div>
                                            <i class="fas fa-envelope"></i>
                                            <p>${job.contact_email || 'Tidak tersedia'}</p>
                                        </div>
                                    </div>

                                    ${job.application_link ? `
                                    <div>
                                        <a href="${job.application_link}" target="_blank" rel="noopener noreferrer">
                                            Lamar Sekarang <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>

                            <div>
                                <p>ID Pekerjaan: <span>${job.id}</span></p>
                                <p>Dibuat: <span>${new Date(job.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}</span></p>
                                <p>Diperbarui: <span>${new Date(job.updated_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}</span></p>
                                <p>Status: <span>${job.status || 'Tidak tersedia'}</span></p>
                            </div>
                        </div>
                    `;


                    const modal = new bootstrap.Modal(document.getElementById('jobDetailModal'));
                    modal.show();

                } catch (error) {
                    console.error('Error loading job details:', error);
                    alert('Gagal memuat detail pekerjaan');
                }
            }

            formatRequirements(requirementsText) {
                if (!requirementsText) {
                    return 'Tidak tersedia';
                }
                const items = requirementsText.split(/[\n.]/).filter(item => item.trim() !== '');

                if (items.length > 0) {
                    return `<ul class="list-disc pl-5 space-y-1">${items.map(item => `<li class="text-gray-700">${item.trim()}</li>`).join('')}</ul>`;
                }
                return 'Tidak tersedia';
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
                        <i class="fas fa-exclamation-triangle"></i> ${message}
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
