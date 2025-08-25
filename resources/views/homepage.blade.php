<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width,initial-scale=1" name="viewport">
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>{{ config('app.name') }} - Platform Pekerjaan IT Terdepan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #ffffff 0%, #ff6600 100%);
            --secondary-gradient: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
            --accent-gradient: linear-gradient(135deg, #ff6600 0%, #ff9933 100%);
            --dark-gradient: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
            --light-bg: #ffffff;
            --light-secondary: #f8f9fa;
            --text-primary: #1A1A1A;
            --text-secondary: #666666;
            --border-color: #e0e0e0;
        }

        body {
            font-family: Inter, -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            background-color: #fff;
            color: #1a1a1a;
        }

        .navbar-logo {
            height: 40px;
            width: auto;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: var(--secondary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, .95) !important;
            box-shadow: 0 8px 32px rgba(255, 102, 0, .1);
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-light .navbar-nav .nav-link {
            color: #1a1a1a;
            font-weight: 500;
        }

        .navbar-light .navbar-nav .nav-link:hover {
            color: #f60;
        }

        .hero-section {
            background: linear-gradient(135deg, #fff 0, #f8f9fa 50%, rgba(255, 102, 0, .05) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: #1a1a1a;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .search-box {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(255, 102, 0, 0.1);
            padding: 2rem;
            backdrop-filter: blur(20px);
        }

        .search-input-group {
            position: relative;
        }

        .search-input-group .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            z-index: 5;
        }

        .search-input-group .form-control,
        .search-input-group .form-select {
            padding-left: 3rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            height: 50px;
            transition: all 0.3s ease;
        }

        .search-input-group .form-control:focus,
        .search-input-group .form-select:focus {
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.1);
        }

        .search-btn {
            background: linear-gradient(45deg, #ff6600, #ff8533);
            border: none;
            border-radius: 12px;
            height: 50px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 102, 0, 0.3);
            background: linear-gradient(45deg, #e55a00, #ff6600);
        }

        /* Sort and Filter Controls */
        .filter-controls {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
        }

        .filter-controls .row {
            align-items: center;
        }

        .filter-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(45deg, #ff6600, #ff8533);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.875rem;
            margin: 0.25rem;
            font-weight: 500;
        }

        .filter-badge .remove-filter {
            margin-left: 0.5rem;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .filter-badge .remove-filter:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        /* Category Cards */
        .category-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #ff6600, #ff8533);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }

        .category-card>* {
            position: relative;
            z-index: 2;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 102, 0, 0.15);
            border-color: #ff6600;
        }

        .category-card:hover::before {
            opacity: 0.05;
        }

        .category-card.active {
            border-color: #ff6600;
            background: linear-gradient(135deg, #fff5f0 0%, #ffe8d6 100%);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 102, 0, 0.2);
        }

        .category-card.active .category-icon {
            background: linear-gradient(45deg, #ff6600, #ff8533);
            color: white;
        }

        .category-icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 50%;
            margin: 0 auto 1rem;
            transition: all 0.3s ease;
        }

        .category-name {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .category-count {
            color: #666;
            font-size: 0.9rem;
        }

        /* Job Cards */
        .job-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .job-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #ff6600, #ff8533);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            border-color: rgba(255, 102, 0, 0.3);
        }

        .job-card:hover::before {
            transform: scaleY(1);
        }

        .company-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(45deg, #ff6600, #ff8533);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .job-meta-item {
            display: flex;
            align-items: center;
            color: #666;
            font-size: 0.9rem;
        }

        .job-meta-item i {
            margin-right: 0.5rem;
            color: #ff6600;
        }

        .skill-tag {
            display: inline-block;
            background: #f8f9fa;
            color: #495057;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            border: 1px solid #e9ecef;
        }

        .apply-btn {
            background: linear-gradient(45deg, #ff6600, #ff8533);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 102, 0, 0.3);
            color: white;
        }

        /* Search Suggestions */
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 5px;
        }

        .suggestion-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f8f9fa;
            transition: background-color 0.2s ease;
        }

        .suggestion-item:hover {
            background: #f8f9fa;
        }

        .suggestion-item:last-child {
            border-bottom: none;
        }

        .suggestion-type {
            font-size: 0.75rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        /* Loading and Empty States */
        .loading-spinner {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 3rem 0;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 0;
            color: #666;
        }

        .empty-state i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .category-card {
                margin-bottom: 1rem;
            }

            .filter-controls {
                padding: 1rem;
            }
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        .slide-up {
            animation: slideUp 0.8s ease-out;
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

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Notification Styles */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
        }

        .notification.success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .notification.error {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            color: white;
        }

        .notification.info {
            background: linear-gradient(135deg, #17a2b8, #6f42c1);
            color: white;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img alt="{{ config('app.name') }} Logo" class="navbar-logo" src="{{ asset('images/g36.svg') }}">
            </a>
            <button class="navbar-toggler" type="button" data-bs-target="#navbarNav" data-bs-toggle="collapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="fw-semibold nav-link" href="#jobs">Find Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="fw-semibold nav-link" href="#companies">Companies</a>
                    </li>
                    <li class="nav-item">
                        <a class="fw-semibold nav-link" href="#developers">For Developers</a>
                    </li>
                    <li class="nav-item">
                        <a class="fw-semibold nav-link" href="#employers">For Employers</a>
                    </li>
                </ul>
                <ul class="navbar-nav" id="authNav"></ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="text-center hero-content">
                <div class="fade-in">
                    <h1 class="hero-title">
                        Find Your Dream<br>
                        <span
                            style="background:linear-gradient(45deg,#f60,#f93);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Programming
                            Job</span>
                    </h1>
                    <p class="hero-subtitle">
                        Platform terpercaya yang menghubungkan developer berbakat dengan perusahaan teknologi terbaik di
                        Indonesia
                    </p>
                </div>

                <!-- Enhanced Search Box -->
                <div class="search-box slide-up">
                    <form id="jobSearchForm">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="search-input-group">
                                    <i class="fas fa-search search-icon"></i>
                                    <input class="form-control" id="searchInput" name="search"
                                        placeholder="Job title, skills, or company..." autocomplete="off">
                                    <div class="search-suggestions" id="searchSuggestions" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="search-input-group">
                                    <i class="fas search-icon fa-map-marker-alt"></i>
                                    <input class="form-control" id="locationInput" name="location"
                                        placeholder="Yogyakarta, Jakarta, Remote..." autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button class="btn w-100 search-btn" type="submit">
                                    <i class="fas me-2 fa-search"></i>Search Jobs
                                </button>
                            </div>
                        </div>

                        <!-- Advanced Filters (Initially Hidden) -->
                        <div class="row g-3 mt-2" id="advancedFilters" style="display:none">
                            <div class="col-md-3">
                                <div class="search-input-group">
                                    <i class="fas search-icon fa-briefcase"></i>
                                    <select class="form-select" id="jobTypeSelect" name="job_type">
                                        <option value="">All Job Types</option>
                                        <option value="full_time">Full Time</option>
                                        <option value="part_time">Part Time</option>
                                        <option value="contract">Contract</option>
                                        <option value="internship">Internship</option>
                                        <option value="freelance">Freelance</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="search-input-group">
                                    <i class="fas search-icon fa-dollar-sign"></i>
                                    <input class="form-control" id="salaryInput" name="salary_search"
                                        placeholder="Salary range..." list="salaryPresets">
                                    <datalist id="salaryPresets"></datalist>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check" style="padding-left: 3rem; padding-top: 0.75rem;">
                                    <input class="form-check-input" type="checkbox" id="remoteCheck" name="remote">
                                    <label class="form-check-label" for="remoteCheck">
                                        <i class="fas fa-home me-2"></i>Remote Work
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-outline-secondary w-100" type="button" id="clearFilters">
                                    <i class="fas me-2 fa-times"></i>Clear All
                                </button>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button class="btn btn-link" type="button" id="toggleAdvanced" style="color:#1a1a1a">
                                <i class="fas me-2 fa-sliders-h"></i>Advanced Filters
                                <i class="fas fa-chevron-down ms-2" id="advancedIcon"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section py-5" style="background: #f8f9fa;">
        <div class="container">
            <div class="row">
                <div class="mb-4 col-6 col-md-3">
                    <div class="fade-in stat-card text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-briefcase" style="font-size: 2rem; color: #ff6600;"></i>
                        </div>
                        <div class="stat-number h2 fw-bold" data-count="156" style="color: #1a1a1a;">0</div>
                        <div class="stat-label text-muted">Active Jobs</div>
                    </div>
                </div>
                <div class="mb-4 col-6 col-md-3">
                    <div class="fade-in stat-card text-center" style="animation-delay:.1s">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-building" style="font-size: 2rem; color: #ff6600;"></i>
                        </div>
                        <div class="stat-number h2 fw-bold" data-count="89" style="color: #1a1a1a;">0</div>
                        <div class="stat-label text-muted">Companies</div>
                    </div>
                </div>
                <div class="mb-4 col-6 col-md-3">
                    <div class="fade-in stat-card text-center" style="animation-delay:.2s">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-users" style="font-size: 2rem; color: #ff6600;"></i>
                        </div>
                        <div class="stat-number h2 fw-bold" data-count="1240" style="color: #1a1a1a;">0</div>
                        <div class="stat-label text-muted">Developers Hired</div>
                    </div>
                </div>
                <div class="mb-4 col-6 col-md-3">
                    <div class="fade-in stat-card text-center" style="animation-delay:.3s">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-star" style="font-size: 2rem; color: #ff6600;"></i>
                        </div>
                        <div class="stat-number h2 fw-bold" data-count="94" style="color: #1a1a1a;">0</div>
                        <div class="stat-label text-muted">Success Rate (%)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title h1 fw-bold" style="color: #1a1a1a;">Browse by Category</h2>
                <p class="section-subtitle text-muted">Temukan pekerjaan sesuai dengan keahlian programming Anda</p>
            </div>
            <div class="row" id="categoryGrid">
                <!-- Categories will be loaded dynamically -->
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="category-card active" data-category="">
                        <div class="category-icon">💼</div>
                        <div class="category-name">All Jobs</div>
                        <div class="category-count">Loading...</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jobs Section -->
    <section class="jobs-section py-5" id="jobs">
        <div class="container">
            <!-- Filter Controls -->
            <div class="filter-controls" id="filterControls" style="display: none;">
                <div class="row">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="me-3 fw-semibold text-muted">Active Filters:</span>
                            <div id="activeFilters"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-md-end">
                            <label for="sortSelect" class="me-2 fw-semibold text-muted">Sort by:</label>
                            <select class="form-select" id="sortSelect" style="max-width: 200px;">
                                <option value="newest">Newest First</option>
                                <option value="oldest">Oldest First</option>
                                <option value="title_asc">Title A-Z</option>
                                <option value="title_desc">Title Z-A</option>
                                <option value="company_asc">Company A-Z</option>
                                <option value="company_desc">Company Z-A</option>
                                <option value="relevance">Most Relevant</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-header mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="section-title h1 fw-bold" style="color: #1a1a1a;">Featured Jobs</h2>
                        <p class="section-subtitle text-muted">Lowongan kerja terbaru dari perusahaan teknologi
                            terpercaya</p>
                    </div>
                    <div class="col-md-4">
                        <div class="text-md-end">
                            <span class="badge bg-primary" id="jobCount"
                                style="font-size: 1rem; background: linear-gradient(45deg, #ff6600, #ff8533) !important;">
                                <i class="fas fa-briefcase me-1"></i>
                                <span id="jobCountNumber">Loading...</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner-border text-primary" role="status" style="color: #ff6600 !important;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-3">Loading job opportunities...</p>
            </div>

            <!-- Job Results -->
            <div class="row" id="jobResults"></div>

            <!-- Empty State -->
            <div class="empty-state d-none" id="noResults">
                <i class="fas fa-search fa-4x mb-4 text-muted"></i>
                <h4 class="text-muted">No jobs found</h4>
                <p class="text-muted">Try adjusting your search criteria or filters</p>
                <button class="btn btn-outline-primary" onclick="clearAllFilters()">
                    <i class="fas fa-refresh me-2"></i>Clear Filters & Search Again
                </button>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-5">
                <button class="btn btn-lg btn-outline-primary px-5 py-3" id="loadMoreBtn">
                    <i class="fas me-2 fa-plus"></i>Load More Jobs
                </button>
            </div>

            <!-- Pagination -->
            <nav class="mt-4" aria-label="Job pagination" id="paginationContainer"></nav>
        </div>
    </section>

    <!-- Companies Section -->
    <section class="companies-section py-5" id="companies" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title h1 fw-bold" style="color: #1a1a1a;">Top Hiring Companies</h2>
                <p class="section-subtitle text-muted">Perusahaan terpercaya yang aktif merekrut developer</p>
            </div>
            <div class="row" id="companiesGrid"></div>
            <div class="text-center mt-5">
                <a class="btn btn-lg btn-outline-primary px-5 py-3" href="#companies">
                    <i class="fas me-2 fa-building"></i>View All Companies
                </a>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="mb-5 col-lg-6 mb-lg-0">
                    <div class="cta-content text-lg-start">
                        <h2 class="cta-title h1 fw-bold mb-4" style="color: #1a1a1a;">Ready to Find Your Next
                            Developer Role?</h2>
                        <p class="cta-subtitle text-muted mb-4">Bergabung dengan ribuan developer yang telah menemukan
                            karir impian mereka melalui platform kami</p>
                        <div class="d-flex flex-wrap gap-3 justify-content-lg-start">
                            <a class="btn btn-lg px-4 py-3" href="{{ route('register') }}" id="createProfileBtn"
                                style="background: linear-gradient(45deg, #ff6600, #ff8533); color: white; border: none; border-radius: 25px;">
                                <i class="fas me-2 fa-user-plus"></i>Create Developer Profile
                            </a>
                            <a class="btn btn-lg btn-outline-primary px-4 py-3" href="#jobs"
                                style="border-radius: 25px;">
                                <i class="fas me-2 fa-search"></i>Browse All Jobs
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cta-content text-lg-start">
                        <h2 class="cta-title h1 fw-bold mb-4" style="color: #1a1a1a;">Hiring Developers?</h2>
                        <p class="cta-subtitle text-muted mb-4">Dapatkan akses ke talent pool developer terbaik
                            Indonesia dan temukan kandidat yang tepat untuk tim Anda</p>
                        <div class="d-flex justify-content-lg-start">
                            <a class="btn btn-lg px-4 py-3" href="{{ route('register') }}" id="postJobBtn"
                                style="background: linear-gradient(45deg, #ff6600, #ff8533); color: white; border: none; border-radius: 25px;">
                                <i class="fas me-2 fa-plus"></i>Post a Job
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-5" style="background: #1a1a1a; color: white;">
        <div class="container">
            <div class="row">
                <div class="mb-4 col-lg-4">
                    <div class="footer-brand mb-3">
                        <i class="fas me-2 fa-code"></i>{{ config('app.name') }}
                    </div>
                    <p class="footer-desc  mb-4">Platform terdepan untuk menghubungkan developer dengan
                        perusahaan teknologi di Indonesia. Temukan karir impian Anda atau kandidat terbaik untuk tim
                        Anda.</p>
                    <div class="d-flex gap-3">
                        <a class="" href="#" style="font-size: 1.5rem;"><i
                                class="fab fa-linkedin"></i></a>
                        <a class="" href="#" style="font-size: 1.5rem;"><i
                                class="fab fa-twitter"></i></a>
                        <a class="" href="#" style="font-size: 1.5rem;"><i
                                class="fab fa-instagram"></i></a>
                        <a class="" href="#" style="font-size: 1.5rem;"><i
                                class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="mb-4 col-lg-2 col-md-6">
                    <h3 class="footer-title h5 fw-bold mb-3">For Developers</h3>
                    <div class="d-flex flex-column gap-2">
                        <a class=" text-decoration-none" href="#">Browse Jobs</a>
                        <a class=" text-decoration-none" href="#">Create Profile</a>
                        <a class=" text-decoration-none" href="#">Salary Guide</a>
                        <a class=" text-decoration-none" href="#">Career Resources</a>
                        <a class=" text-decoration-none" href="#">Remote Jobs</a>
                    </div>
                </div>
                <div class="mb-4 col-lg-2 col-md-6">
                    <h3 class="footer-title h5 fw-bold mb-3">For Companies</h3>
                    <div class="d-flex flex-column gap-2">
                        <a class=" text-decoration-none" href="#">Post Jobs</a>
                        <a class=" text-decoration-none" href="#">Browse Developers</a>
                        <a class=" text-decoration-none" href="#">Pricing</a>
                        <a class=" text-decoration-none" href="#">Hiring Guide</a>
                        <a class=" text-decoration-none" href="#">Employer Branding</a>
                    </div>
                </div>
                <div class="mb-4 col-lg-2 col-md-6">
                    <h3 class="footer-title h5 fw-bold mb-3">Resources</h3>
                    <div class="d-flex flex-column gap-2">
                        <a class=" text-decoration-none" href="#">Blog</a>
                        <a class=" text-decoration-none" href="#">Help Center</a>
                        <a class=" text-decoration-none" href="#">API Documentation</a>
                        <a class=" text-decoration-none" href="#">Developer Tools</a>
                        <a class=" text-decoration-none" href="#">Tech Insights</a>
                    </div>
                </div>
                <div class="mb-4 col-lg-2 col-md-6">
                    <h3 class="footer-title h5 fw-bold mb-3">Company</h3>
                    <div class="d-flex flex-column gap-2">
                        <a class=" text-decoration-none" href="#">About Us</a>
                        <a class=" text-decoration-none" href="#">Contact</a>
                        <a class=" text-decoration-none" href="#">Privacy Policy</a>
                        <a class=" text-decoration-none" href="#">Terms of Service</a>
                        <a class=" text-decoration-none" href="#">Careers</a>
                    </div>
                </div>
            </div>
            <hr style="border-color:rgba(255,255,255,.1);margin:2rem 0">
            <div class="text-center">
                <p class="mb-0 ">© 2025 {{ config('app.name') }}. All rights reserved. Made with ❤️ for
                    Indonesian developers.</p>
            </div>
        </div>
    </footer>

    <!-- Job Detail Modal -->
    <div class="modal fade" id="jobDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius:20px; border: none;">
                <div class="modal-header" style="border: none; padding-bottom: 0;">
                    <h5 class="modal-title fw-bold" id="jobDetailTitle">Job Details</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="jobDetailContent"></div>
                <div class="modal-footer" style="border: none; padding-top: 0;">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn apply-btn" type="button" id="applyFromModal">
                        <i class="fas me-2 fa-paper-plane"></i>Apply Now
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        class EnhancedJobPortal {
            constructor() {
                this.currentPage = 1;
                this.currentFilters = {};
                this.selectedCategory = "";
                this.selectedCategoryId = null;
                this.isAuthenticated = this.checkAuthStatus();
                this.userProfile = null;
                this.searchTimeout = null;
                this.filterOptions = {};
                this.totalJobs = 0;

                this.init();
            }

            async init() {
                // Initialize authentication
                if (this.isAuthenticated) {
                    this.userProfile = await this.getUserProfile();
                }

                // Load initial data
                await this.loadFilterOptions();
                this.renderAuthNav();
                await this.loadCategories();
                await this.loadJobs();
                await this.loadCompanies();

                // Bind events
                this.bindEvents();
                this.animateStats();
                // this.initProgressiveDisclosure();
                this.initSearchSuggestions();

                // URL state management
                this.initURLState();
            }

            checkAuthStatus() {
                const token = localStorage.getItem("auth_token");
                return !!token;
            }

            async getUserProfile() {
                try {
                    const response = await fetch("/api/v1/profile", {
                        headers: {
                            "Authorization": "Bearer " + (localStorage.getItem("auth_token") || ""),
                            "Accept": "application/json"
                        }
                    });
                    if (response.ok) {
                        return await response.json();
                    }
                } catch (error) {
                    console.error("Profile API error", error);
                }
                return null;
            }

            async loadFilterOptions() {
                try {
                    const response = await fetch("/api/v1/filter-options", {
                        headers: {
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        this.filterOptions = await response.json();
                        this.populateSalaryPresets();
                    }
                } catch (error) {
                    console.error("Failed to load filter options:", error);
                }
            }

            populateSalaryPresets() {
                const datalist = document.getElementById("salaryPresets");
                if (datalist && this.filterOptions.salary_presets) {
                    datalist.innerHTML = this.filterOptions.salary_presets
                        .map(preset => `<option value="${preset}">`)
                        .join("");
                }
            }

            async loadCategories() {
                try {
                    const response = await fetch("/api/v1/categories", {
                        headers: {
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        const categories = await response.json();
                        this.renderCategories(categories);
                        await this.loadCategoryCounts();
                    }
                } catch (error) {
                    console.error("Failed to load categories:", error);
                }
            }

            renderCategories(categories) {
                const categoryGrid = document.getElementById("categoryGrid");
                const allJobsCard = categoryGrid.querySelector('.category-card[data-category=""]');

                // Keep the "All Jobs" card and add new categories
                const categoryCards = categories.map(category => `
                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <div class="category-card" data-category="${category.name.toLowerCase()}" data-category-id="${category.id}">
                            <div class="category-icon">
                                ${this.getCategoryIcon(category.name)}
                            </div>
                            <div class="category-name">${category.name}</div>
                            <div class="category-count">Loading...</div>
                        </div>
                    </div>
                `).join("");

                // Insert after the "All Jobs" card
                if (allJobsCard && allJobsCard.parentElement) {
                    allJobsCard.parentElement.insertAdjacentHTML('afterend', categoryCards);
                }

                // Bind click events
                this.bindCategoryEvents();
            }

            getCategoryIcon(categoryName) {
                const icons = {
                    'frontend': '🎨',
                    'backend': '⚙️',
                    'fullstack': '🔧',
                    'full stack': '🔧',
                    'mobile': '📱',
                    'devops': '☁️',
                    'ui/ux': '🎯',
                    'design': '🎯',
                    'data': '📊',
                    'machine learning': '🤖',
                    'ai': '🤖',
                    'qa': '🧪',
                    'testing': '🧪'
                };

                const key = categoryName.toLowerCase();
                return icons[key] || '💻';
            }

            async loadCategoryCounts() {
                try {
                    const response = await fetch("/api/v1/jobs/count-per-category", {
                        headers: {
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        const counts = await response.json();
                        this.updateCategoryCounts(counts);
                    }
                } catch (error) {
                    console.error("Failed to load category counts:", error);
                }
            }

            updateCategoryCounts(counts) {
                let totalJobs = 0;

                // Update individual category counts
                counts.forEach(categoryData => {
                    totalJobs += parseInt(categoryData.job_count);

                    const categoryCard = document.querySelector(
                        `[data-category-id="${categoryData.category_id}"]`);
                    if (categoryCard) {
                        const countElement = categoryCard.querySelector('.category-count');
                        if (countElement) {
                            const count = parseInt(categoryData.job_count);
                            countElement.textContent = `${count} job${count === 1 ? '' : 's'}`;
                        }
                    }
                });

                // Update "All Jobs" count
                const allJobsCard = document.querySelector('[data-category=""]');
                if (allJobsCard) {
                    const countElement = allJobsCard.querySelector('.category-count');
                    if (countElement) {
                        countElement.textContent = `${totalJobs} jobs`;
                    }
                }

                // Update stats
                this.updateJobCountDisplay(totalJobs);
            }

            bindCategoryEvents() {
                document.querySelectorAll('.category-card').forEach(card => {
                    card.addEventListener('click', () => {
                        // Remove active class from all cards
                        document.querySelectorAll('.category-card').forEach(c => c.classList.remove(
                            'active'));

                        // Add active class to clicked card
                        card.classList.add('active');

                        // Update selected category
                        this.selectedCategory = card.dataset.category || '';
                        this.selectedCategoryId = card.dataset.categoryId ? parseInt(card.dataset
                            .categoryId) : null;

                        // Reset page and reload jobs
                        this.currentPage = 1;
                        this.loadJobs();

                        // Update URL
                        this.updateURL();
                    });
                });
            }

            bindEvents() {
                // Search form
                document.getElementById("jobSearchForm").addEventListener("submit", (e) => {
                    e.preventDefault();
                    this.performSearch();
                });

                // Advanced filters toggle
                document.getElementById("toggleAdvanced").addEventListener("click", () => {
                    this.toggleAdvancedFilters();
                });

                // Clear filters
                document.getElementById("clearFilters").addEventListener("click", () => {
                    this.clearAllFilters();
                });

                // Sort select
                document.getElementById("sortSelect").addEventListener("change", (e) => {
                    this.currentFilters.sort_by = e.target.value;
                    this.currentPage = 1;
                    this.loadJobs();
                    this.updateURL();
                });

                // Load more button
                document.getElementById("loadMoreBtn").addEventListener("click", () => {
                    this.currentPage++;
                    this.loadJobs(true);
                });

                // Register buttons
                document.getElementById("createProfileBtn").addEventListener("click", (e) => {
                    if (!this.isAuthenticated) {
                        e.preventDefault();
                        window.location.href = "/register";
                    }
                });

                document.getElementById("postJobBtn").addEventListener("click", (e) => {
                    if (!this.isAuthenticated) {
                        e.preventDefault();
                        window.location.href = "/login";
                    }
                });
            }

            initSearchSuggestions() {
                const searchInput = document.getElementById("searchInput");
                const suggestionsContainer = document.getElementById("searchSuggestions");

                let suggestionTimeout;

                searchInput.addEventListener("input", (e) => {
                    const query = e.target.value.trim();

                    clearTimeout(suggestionTimeout);

                    if (query.length >= 2) {
                        suggestionTimeout = setTimeout(() => {
                            this.fetchSearchSuggestions(query);
                        }, 300);
                    } else {
                        this.hideSuggestions();
                    }
                });

                searchInput.addEventListener("focus", () => {
                    const query = searchInput.value.trim();
                    if (query.length >= 2) {
                        this.fetchSearchSuggestions(query);
                    }
                });

                searchInput.addEventListener("blur", () => {
                    // Delay hiding to allow click on suggestions
                    setTimeout(() => {
                        this.hideSuggestions();
                    }, 200);
                });
            }

            async fetchSearchSuggestions(query) {
                try {
                    const response = await fetch(`/api/v1/search-suggestions?query=${encodeURIComponent(query)}`, {
                        headers: {
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        const suggestions = await response.json();
                        this.renderSearchSuggestions(suggestions);
                    }
                } catch (error) {
                    console.error("Failed to fetch search suggestions:", error);
                }
            }

            renderSearchSuggestions(suggestions) {
                const container = document.getElementById("searchSuggestions");
                let html = '';

                if (suggestions.titles && suggestions.titles.length > 0) {
                    html += '<div class="suggestion-type">Job Titles</div>';
                    suggestions.titles.forEach(title => {
                        html +=
                            `<div class="suggestion-item" data-type="title" data-value="${title}">${title}</div>`;
                    });
                }

                if (suggestions.companies && suggestions.companies.length > 0) {
                    html += '<div class="suggestion-type">Companies</div>';
                    suggestions.companies.forEach(company => {
                        html +=
                            `<div class="suggestion-item" data-type="company" data-value="${company}">${company}</div>`;
                    });
                }

                if (suggestions.locations && suggestions.locations.length > 0) {
                    html += '<div class="suggestion-type">Locations</div>';
                    suggestions.locations.forEach(location => {
                        html +=
                            `<div class="suggestion-item" data-type="location" data-value="${location}">${location}</div>`;
                    });
                }

                if (html) {
                    container.innerHTML = html;
                    container.style.display = 'block';

                    // Bind click events
                    container.querySelectorAll('.suggestion-item').forEach(item => {
                        item.addEventListener('click', () => {
                            const value = item.dataset.value;
                            const type = item.dataset.type;

                            if (type === 'location') {
                                document.getElementById("locationInput").value = value;
                            } else {
                                document.getElementById("searchInput").value = value;
                            }

                            this.hideSuggestions();
                            this.performSearch();
                        });
                    });
                } else {
                    this.hideSuggestions();
                }
            }

            hideSuggestions() {
                document.getElementById("searchSuggestions").style.display = 'none';
            }

            toggleAdvancedFilters() {
                const filters = document.getElementById("advancedFilters");
                const icon = document.getElementById("advancedIcon");
                const button = document.getElementById("toggleAdvanced");

                if (filters.style.display === "none") {
                    filters.style.display = "flex";
                    icon.className = "fas fa-chevron-up ms-2";
                    button.innerHTML =
                        '<i class="fas fa-sliders-h me-2"></i>Hide Filters <i class="fas fa-chevron-up ms-2"></i>';
                } else {
                    filters.style.display = "none";
                    icon.className = "fas fa-chevron-down ms-2";
                    button.innerHTML =
                        '<i class="fas fa-sliders-h me-2"></i>Advanced Filters <i class="fas fa-chevron-down ms-2"></i>';
                }
            }

            // initProgressiveDisclosure() {
            //     // Already handled in toggleAdvancedFilters
            // }

            performSearch() {
                const formData = new FormData(document.getElementById("jobSearchForm"));
                this.currentFilters = {};

                // Get all form values
                for (let [key, value] of formData.entries()) {
                    if (value.trim()) {
                        this.currentFilters[key] = value.trim();
                    }
                }

                // Add category filter if selected
                if (this.selectedCategoryId) {
                    this.currentFilters.category_id = this.selectedCategoryId;
                } else if (this.selectedCategory) {
                    this.currentFilters.category = this.selectedCategory;
                }

                // Add sort option
                const sortSelect = document.getElementById("sortSelect");
                if (sortSelect.value) {
                    this.currentFilters.sort_by = sortSelect.value;
                }

                this.currentPage = 1;
                this.loadJobs();
                this.updateURL();
                this.updateActiveFiltersDisplay();
            }

            clearAllFilters() {
                // Clear form
                document.getElementById("jobSearchForm").reset();

                // Clear filters
                this.currentFilters = {};
                this.selectedCategory = "";
                this.selectedCategoryId = null;

                // Reset sort
                document.getElementById("sortSelect").value = "newest";

                // Reset categories
                document.querySelectorAll('.category-card').forEach(card => {
                    card.classList.remove('active');
                    if (card.dataset.category === '') {
                        card.classList.add('active');
                    }
                });

                // Reload jobs
                this.currentPage = 1;
                this.loadJobs();
                this.updateURL();
                this.updateActiveFiltersDisplay();
            }

            async loadJobs(append = false) {
                if (!append) {
                    this.showLoading(true);
                }

                try {
                    const params = new URLSearchParams({
                        page: this.currentPage,
                        per_page: 12,
                        ...this.currentFilters
                    });

                    const response = await fetch(`/api/v1/homepage?${params}`, {
                        headers: {
                            "Authorization": "Bearer " + (localStorage.getItem("auth_token") || ""),
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        this.renderJobs(data.data, append);
                        this.updatePagination(data);
                        this.updateLoadMoreBtn(data);
                        this.updateJobCountDisplay(data.total);
                    } else {
                        throw new Error('Failed to load jobs');
                    }
                } catch (error) {
                    console.error("Error loading jobs:", error);
                    this.showError("Failed to load job listings");
                } finally {
                    if (!append) {
                        this.showLoading(false);
                    }
                }
            }

            renderJobs(jobs, append = false) {
                const container = document.getElementById("jobResults");
                const noResults = document.getElementById("noResults");

                if (!jobs || jobs.length === 0) {
                    if (!append) {
                        container.innerHTML = "";
                        noResults.classList.remove("d-none");
                    }
                    return;
                }

                noResults.classList.add("d-none");

                const jobsHTML = jobs.map(job => this.renderJobCard(job)).join("");

                if (append) {
                    container.innerHTML += jobsHTML;
                } else {
                    container.innerHTML = jobsHTML;
                }

                // Bind job card events
                this.bindJobCardEvents();
            }

            renderJobCard(job) {
                const companyLetter = job.company?.company_name?.charAt(0)?.toUpperCase() || 'C';
                const skills = job.skills || '';
                const skillTags = skills ? skills.split(', ').slice(0, 4).map(skill =>
                    `<span class="skill-tag">${skill.trim()}</span>`
                ).join('') : '';

                return `
                    <div class="col-lg-6 mb-4">
                        <div class="job-card fade-in" data-job-id="${job.id}">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <div class="company-logo me-3">${companyLetter}</div>
                                    <div class="flex-grow-1">
                                        <h4 class="mb-1">
                                            <a href="#" class="text-decoration-none fw-bold job-title-link"
                                               data-job-id="${job.id}" style="color: #1A1A1A;">
                                                ${job.title}
                                            </a>
                                        </h4>
                                        <div class="d-flex align-items-center">
                                            <span class="text-muted me-2">${job.company?.company_name || 'Company'}</span>
                                            ${job.company?.verified ? '<i class="fas fa-check-circle text-success" title="Verified Company"></i>' : ''}
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-secondary bookmark-btn" data-job-id="${job.id}" title="Save Job">
                                        <i class="fas fa-bookmark"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary share-btn" data-job-id="${job.id}" title="Share Job">
                                        <i class="fas fa-share-alt"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="job-meta mb-3">
                                <div class="job-meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${job.location || 'Location not specified'}</span>
                                    ${job.remote ? '<span class="badge bg-success ms-1">Remote</span>' : ''}
                                </div>
                                <div class="job-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>${this.formatJobType(job.job_type)}</span>
                                </div>
                                ${job.salary_range ? `
                                            <div class="job-meta-item">
                                                <i class="fas fa-dollar-sign"></i>
                                                <span class="fw-semibold text-success">${job.salary_range}</span>
                                            </div>
                                        ` : ''}
                                ${job.category ? `
                                            <div class="job-meta-item">
                                                <i class="fas fa-tag"></i>
                                                <span>${job.category.name}</span>
                                            </div>
                                        ` : ''}
                            </div>

                            ${skillTags ? `
                                        <div class="job-skills mb-3">
                                            ${skillTags}
                                            ${skills.split(', ').length > 4 ? '<span class="skill-tag">+more</span>' : ''}
                                        </div>
                                    ` : ''}

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    ${job.created_at ? this.formatDate(job.created_at) : 'Recently posted'}
                                </small>
                                <button class="btn apply-btn view-details" data-job-id="${job.id}">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }

            bindJobCardEvents() {
                // View details buttons
                document.querySelectorAll('.view-details, .job-title-link').forEach(element => {
                    element.addEventListener('click', (e) => {
                        e.preventDefault();
                        const jobId = e.target.closest('[data-job-id]').dataset.jobId;
                        this.showJobDetails(jobId);
                    });
                });

                // Bookmark buttons
                document.querySelectorAll('.bookmark-btn').forEach(button => {
                    button.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.toggleBookmark(button);
                    });
                });

                // Share buttons
                document.querySelectorAll('.share-btn').forEach(button => {
                    button.addEventListener('click', (e) => {
                        e.preventDefault();
                        const jobId = button.dataset.jobId;
                        this.shareJob(jobId);
                    });
                });
            }

            async showJobDetails(jobId) {
                try {
                    if (!this.isAuthenticated) {
                        this.showLoginPrompt();
                        return;
                    }

                    const addressComplete = await this.checkAddressComplete();
                    if (!addressComplete) {
                        this.showAddressRequiredModal();
                        return;
                    }

                    const response = await fetch(`/api/v1/homepage/${jobId}`, {
                        headers: {
                            "Authorization": "Bearer " + (localStorage.getItem("auth_token") || ""),
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Job not found");
                    }

                    const data = await response.json();
                    this.renderJobModal(data.job);

                    const modal = new bootstrap.Modal(document.getElementById("jobDetailModal"));
                    modal.show();
                } catch (error) {
                    console.error("Error loading job details:", error);
                    this.showJobModalError(error.message);
                }
            }

            async checkAddressComplete() {
                try {
                    const response = await fetch("/api/v1/profile/address-check", {
                        headers: {
                            "Authorization": "Bearer " + (localStorage.getItem("auth_token") || ""),
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        return data.address_completed;
                    }
                    return false;
                } catch (error) {
                    console.error("Error checking address completion:", error);
                    return false;
                }
            }

            showLoginPrompt() {
                document.getElementById("jobDetailTitle").textContent = "Authentication Required";
                document.getElementById("jobDetailContent").innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-lock fa-4x mb-4" style="color: #ff6600;"></i>
                        <h4>Log in to view job details</h4>
                        <p class="text-muted">You must be logged in to view job details and apply for positions.</p>
                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <a href="/login" class="btn btn-primary px-4">Login</a>
                            <a href="/register" class="btn btn-outline-primary px-4">Register</a>
                        </div>
                    </div>
                `;

                const modal = new bootstrap.Modal(document.getElementById("jobDetailModal"));
                modal.show();
            }

            showAddressRequiredModal() {
                document.getElementById("jobDetailTitle").textContent = "Complete Your Profile";
                document.getElementById("jobDetailContent").innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-map-marker-alt fa-4x mb-4" style="color: #ff6600;"></i>
                        <h4>Address Information Required</h4>
                        <p class="text-muted mb-4">
                            To view job details and apply for positions, you need to complete your address information.
                            Only your <strong>Province and City/Regency</strong> are required.
                        </p>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This helps us show you relevant job opportunities in your area.
                        </div>
                        <div class="d-flex justify-content-center gap-3">
                            <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <a href="/profile" class="btn btn-primary">Complete Profile</a>
                        </div>
                    </div>
                `;

                const modal = new bootstrap.Modal(document.getElementById("jobDetailModal"));
                modal.show();
            }

            renderJobModal(job) {
                document.getElementById("jobDetailTitle").textContent = job.title;

                const modalContent = `
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="company-logo me-3">
                                        ${job.company?.company_name?.charAt(0)?.toUpperCase() || 'C'}
                                    </div>
                                    <div>
                                        <h4 class="mb-1" style="color: #1A1A1A;">${job.title}</h4>
                                        <p class="text-muted mb-0">${job.company?.company_name || 'Company'}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-3" style="color: #1A1A1A;">Job Description</h5>
                                <div class="text-muted">${job.description || 'No description available'}</div>
                            </div>

                            ${job.requirements ? `
                                        <div class="mb-4">
                                            <h5 class="fw-bold mb-3" style="color: #1A1A1A;">Requirements</h5>
                                            <div class="text-muted">${this.formatRequirements(job.requirements)}</div>
                                        </div>
                                    ` : ''}
                        </div>
                        <div class="col-md-4">
                            <div class="rounded-3 p-4" style="background-color: #f8f9fa; border: 1px solid var(--border-color);">
                                <h6 class="fw-bold mb-3" style="color: #1A1A1A;">Job Information</h6>

                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-map-marker-alt me-2" style="color: #ff6600;"></i>
                                        <strong style="color: #1A1A1A;">Location</strong>
                                    </div>
                                    <p class="mb-0 ms-4 text-muted">${job.location || 'Not specified'}</p>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-briefcase me-2" style="color: #ff6600;"></i>
                                        <strong style="color: #1A1A1A;">Job Type</strong>
                                    </div>
                                    <p class="mb-0 ms-4 text-muted">${this.formatJobType(job.job_type)}</p>
                                </div>

                                ${job.salary_range ? `
                                            <div class="mb-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-dollar-sign me-2" style="color: #ff6600;"></i>
                                                    <strong style="color: #1A1A1A;">Salary</strong>
                                                </div>
                                                <p class="mb-0 ms-4 text-success fw-semibold">${job.salary_range}</p>
                                            </div>
                                        ` : ''}

                                ${job.category ? `
                                            <div class="mb-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-tag me-2" style="color: #ff6600;"></i>
                                                    <strong style="color: #1A1A1A;">Category</strong>
                                                </div>
                                                <p class="mb-0 ms-4 text-muted">${job.category.name}</p>
                                            </div>
                                        ` : ''}

                                ${this.isAuthenticated ? `
                                            <div class="mb-3">
                                                <h6 class="fw-bold mb-3" style="color: #1A1A1A;">Contact Information</h6>
                                                ${job.contact_email ? `
                                            <div class="mb-2">
                                                <i class="fas fa-envelope me-2" style="color: #ff6600;"></i>
                                                <a href="mailto:${job.contact_email}" style="color: #ff6600;">${job.contact_email}</a>
                                            </div>
                                        ` : ''}
                                                ${job.contact_whatsapp ? `
                                            <div class="mb-2">
                                                <i class="fab fa-whatsapp text-success me-2"></i>
                                                <a href="https://wa.me/${this.formatWhatsAppNumber(job.contact_whatsapp)}"
                                                   target="_blank" class="text-success">
                                                    ${job.contact_whatsapp}
                                                </a>
                                            </div>
                                        ` : ''}
                                            </div>
                                        ` : `
                                            <div class="alert alert-info" style="background-color: rgba(255, 102, 0, 0.1); border-color: rgba(255, 102, 0, 0.2); color: #ff6600;">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <a href="/login" class="alert-link" style="color: #ff6600;">Login</a> to view contact information
                                            </div>
                                        `}
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById("jobDetailContent").innerHTML = modalContent;

                const applyBtn = document.getElementById("applyFromModal");
                if (job.application_link && this.isAuthenticated) {
                    applyBtn.onclick = () => window.open(job.application_link, "_blank");
                    applyBtn.disabled = false;
                } else {
                    applyBtn.disabled = true;
                    if (!this.isAuthenticated) {
                        applyBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Login to Apply';
                        applyBtn.onclick = () => window.location.href = "/login";
                        applyBtn.disabled = false;
                    }
                }
            }

            showJobModalError(message) {
                document.getElementById("jobDetailContent").innerHTML = `
                    <div class="alert alert-danger" style="background-color: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); color: #ef4444;">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        ${message || 'Failed to load job details'}
                    </div>
                `;

                const modal = new bootstrap.Modal(document.getElementById("jobDetailModal"));
                modal.show();
            }

            async loadCompanies() {
                try {
                    const response = await fetch("/api/v1/companies", {
                        headers: {
                            "Authorization": "Bearer " + (localStorage.getItem("auth_token") || ""),
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        this.renderCompanies(data.data);
                    }
                } catch (error) {
                    console.error("Error loading companies:", error);
                }
            }

            renderCompanies(companies) {
                const container = document.getElementById("companiesGrid");
                if (!companies || companies.length === 0) return;

                const companiesHTML = companies.slice(0, 6).map(company => `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body text-center p-4">
                                <div class="company-logo mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    ${company.company_name?.charAt(0)?.toUpperCase() || 'C'}
                                </div>
                                <h5 class="card-title mb-2" style="color: #1A1A1A;">
                                    ${company.company_name || company.name}
                                    ${company.verified ? '<i class="fas fa-check-circle text-success ms-1"></i>' : ''}
                                </h5>
                                <p class="text-muted mb-3">
                                    <i class="fas fa-briefcase me-1"></i>
                                    ${company.jobs_count || 0} open positions
                                </p>
                                <button class="btn btn-outline-primary w-100 view-jobs-btn"
                                        data-company-id="${company.id}" style="border-radius: 25px;">
                                    <i class="fas fa-eye me-2"></i>View Jobs
                                </button>
                            </div>
                        </div>
                    </div>
                `).join("");

                container.innerHTML = companiesHTML;

                // Bind company view jobs events
                container.querySelectorAll(".view-jobs-btn").forEach(button => {
                    button.addEventListener("click", (e) => {
                        const companyId = e.currentTarget.dataset.companyId;
                        this.loadCompanyJobs(companyId);
                    });
                });
            }

            loadCompanyJobs(companyId) {
                // Clear current filters
                this.currentFilters = {
                    company_id: companyId
                };
                this.selectedCategory = "";
                this.selectedCategoryId = null;

                // Reset categories to "All Jobs"
                document.querySelectorAll('.category-card').forEach(card => {
                    card.classList.remove('active');
                    if (card.dataset.category === '') {
                        card.classList.add('active');
                    }
                });

                this.currentPage = 1;
                this.loadJobs();
                this.updateURL();
                this.updateActiveFiltersDisplay();

                // Scroll to jobs section
                document.getElementById("jobs").scrollIntoView({
                    behavior: "smooth"
                });
            }

            toggleBookmark(button) {
                if (!this.isAuthenticated) {
                    this.showNotification("Please login to save jobs", "info");
                    return;
                }

                button.classList.toggle("bookmarked");
                const icon = button.querySelector("i");

                if (button.classList.contains("bookmarked")) {
                    icon.style.color = "#ff6600";
                    button.style.borderColor = "#ff6600";
                    button.style.background = "rgba(255, 102, 0, 0.1)";
                    this.showNotification("Job saved successfully!", "success");
                } else {
                    icon.style.color = "";
                    button.style.borderColor = "";
                    button.style.background = "";
                    this.showNotification("Job removed from saved", "info");
                }
            }

            shareJob(jobId) {
                const url = `${window.location.origin}/jobs/${jobId}`;

                if (navigator.share) {
                    navigator.share({
                        title: 'Check out this job opportunity',
                        url: url
                    });
                } else {
                    navigator.clipboard.writeText(url).then(() => {
                        this.showNotification("Job link copied to clipboard!", "success");
                    });
                }
            }

            updateActiveFiltersDisplay() {
                const container = document.getElementById("activeFilters");
                const controls = document.getElementById("filterControls");

                let filtersHTML = '';
                let hasFilters = false;

                // Search filter
                if (this.currentFilters.search) {
                    filtersHTML += this.createFilterBadge('Search', this.currentFilters.search, 'search');
                    hasFilters = true;
                }

                // Location filter
                if (this.currentFilters.location) {
                    filtersHTML += this.createFilterBadge('Location', this.currentFilters.location, 'location');
                    hasFilters = true;
                }

                // Job type filter
                if (this.currentFilters.job_type) {
                    filtersHTML += this.createFilterBadge('Type', this.formatJobType(this.currentFilters.job_type),
                        'job_type');
                    hasFilters = true;
                }

                // Salary filter
                if (this.currentFilters.salary_search) {
                    filtersHTML += this.createFilterBadge('Salary', this.currentFilters.salary_search, 'salary_search');
                    hasFilters = true;
                }

                // Remote filter
                if (this.currentFilters.remote) {
                    filtersHTML += this.createFilterBadge('Remote', 'Yes', 'remote');
                    hasFilters = true;
                }

                // Category filter
                if (this.selectedCategory) {
                    filtersHTML += this.createFilterBadge('Category', this.selectedCategory, 'category');
                    hasFilters = true;
                }

                container.innerHTML = filtersHTML;
                controls.style.display = hasFilters ? 'block' : 'none';

                // Bind remove filter events
                container.querySelectorAll('.remove-filter').forEach(button => {
                    button.addEventListener('click', (e) => {
                        const filterType = e.target.dataset.filter;
                        this.removeFilter(filterType);
                    });
                });
            }

            createFilterBadge(label, value, filterType) {
                return `
                    <span class="filter-badge">
                        <strong>${label}:</strong> ${value}
                        <span class="remove-filter" data-filter="${filterType}">
                            <i class="fas fa-times"></i>
                        </span>
                    </span>
                `;
            }

            removeFilter(filterType) {
                switch (filterType) {
                    case 'search':
                        document.getElementById('searchInput').value = '';
                        delete this.currentFilters.search;
                        break;
                    case 'location':
                        document.getElementById('locationInput').value = '';
                        delete this.currentFilters.location;
                        break;
                    case 'job_type':
                        document.getElementById('jobTypeSelect').value = '';
                        delete this.currentFilters.job_type;
                        break;
                    case 'salary_search':
                        document.getElementById('salaryInput').value = '';
                        delete this.currentFilters.salary_search;
                        break;
                    case 'remote':
                        document.getElementById('remoteCheck').checked = false;
                        delete this.currentFilters.remote;
                        break;
                    case 'category':
                        this.selectedCategory = '';
                        this.selectedCategoryId = null;
                        document.querySelectorAll('.category-card').forEach(card => {
                            card.classList.remove('active');
                            if (card.dataset.category === '') {
                                card.classList.add('active');
                            }
                        });
                        delete this.currentFilters.category;
                        delete this.currentFilters.category_id;
                        break;
                }

                this.currentPage = 1;
                this.loadJobs();
                this.updateURL();
                this.updateActiveFiltersDisplay();
            }

            updatePagination(data) {
                const container = document.getElementById("paginationContainer");

                if (data.last_page <= 1) {
                    container.innerHTML = "";
                    return;
                }

                let html = '<ul class="pagination justify-content-center">';

                // Previous button
                if (data.current_page > 1) {
                    html += `
                        <li class="page-item">
                            <a class="page-link" href="#" data-page="${data.current_page - 1}">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    `;
                }

                // Page numbers
                const startPage = Math.max(1, data.current_page - 2);
                const endPage = Math.min(data.last_page, data.current_page + 2);

                for (let page = startPage; page <= endPage; page++) {
                    html += `
                        <li class="page-item ${page === data.current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${page}">${page}</a>
                        </li>
                    `;
                }

                // Next button
                if (data.current_page < data.last_page) {
                    html += `
                        <li class="page-item">
                            <a class="page-link" href="#" data-page="${data.current_page + 1}">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    `;
                }

                html += '</ul>';
                container.innerHTML = html;

                // Bind pagination events
                container.querySelectorAll('[data-page]').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        const page = parseInt(e.target.dataset.page);
                        this.currentPage = page;
                        this.loadJobs();
                        document.getElementById("jobs").scrollIntoView({
                            behavior: "smooth"
                        });
                    });
                });
            }

            updateLoadMoreBtn(data) {
                const button = document.getElementById("loadMoreBtn");
                button.style.display = data.current_page >= data.last_page ? "none" : "inline-block";
            }

            updateJobCountDisplay(total) {
                const counter = document.getElementById("jobCountNumber");
                if (counter) {
                    counter.textContent = `${total} jobs found`;
                }
                this.totalJobs = total;
            }

            initURLState() {
                const urlParams = new URLSearchParams(window.location.search);

                // Apply URL parameters to filters
                urlParams.forEach((value, key) => {
                    switch (key) {
                        case 'search':
                            document.getElementById('searchInput').value = value;
                            this.currentFilters.search = value;
                            break;
                        case 'location':
                            document.getElementById('locationInput').value = value;
                            this.currentFilters.location = value;
                            break;
                        case 'job_type':
                            document.getElementById('jobTypeSelect').value = value;
                            this.currentFilters.job_type = value;
                            break;
                        case 'category_id':
                            this.selectedCategoryId = parseInt(value);
                            this.currentFilters.category_id = parseInt(value);
                            // Update category selection after categories are loaded
                            setTimeout(() => {
                                const categoryCard = document.querySelector(
                                    `[data-category-id="${value}"]`);
                                if (categoryCard) {
                                    document.querySelectorAll('.category-card').forEach(c => c.classList
                                        .remove('active'));
                                    categoryCard.classList.add('active');
                                    this.selectedCategory = categoryCard.dataset.category;
                                }
                            }, 1000);
                            break;
                        case 'sort_by':
                            document.getElementById('sortSelect').value = value;
                            this.currentFilters.sort_by = value;
                            break;
                    }
                });

                // Update active filters display
                this.updateActiveFiltersDisplay();
            }

            updateURL() {
                const params = new URLSearchParams();

                Object.entries(this.currentFilters).forEach(([key, value]) => {
                    if (value) {
                        params.set(key, value);
                    }
                });

                const newUrl = params.toString() ?
                    `${window.location.pathname}?${params.toString()}` :
                    window.location.pathname;

                window.history.replaceState({}, '', newUrl);
            }

            showLoading(show) {
                const spinner = document.getElementById("loadingSpinner");
                const results = document.getElementById("jobResults");

                if (show) {
                    spinner.style.display = "flex";
                    results.style.opacity = "0.5";
                } else {
                    spinner.style.display = "none";
                    results.style.opacity = "1";
                }
            }

            showError(message) {
                const container = document.getElementById("jobResults");
                container.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger text-center" role="alert"
                             style="background-color: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); color: #ef4444;">
                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                            <h5>${message}</h5>
                            <button class="btn btn-outline-danger mt-2" onclick="location.reload()">
                                <i class="fas fa-refresh me-2"></i>Try Again
                            </button>
                        </div>
                    </div>
                `;
            }

            showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `alert alert-dismissible fade show notification ${type}`;
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 9999;
                    min-width: 300px;
                    max-width: 400px;
                    border-radius: 10px;
                `;

                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-exclamation-circle',
                    info: 'fa-info-circle',
                    warning: 'fa-exclamation-triangle'
                };

                notification.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas ${icons[type]} me-2"></i>
                        <span>${message}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;

                document.body.appendChild(notification);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 5000);
            }

            renderAuthNav() {
                const authNav = document.getElementById("authNav");

                if (this.isAuthenticated && this.userProfile) {
                    authNav.innerHTML = `
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center fw-semibold"
                               href="#" role="button" data-bs-toggle="dropdown">
                                ${this.userProfile.avatar ?
                                    `<img src="${this.userProfile.avatar}" class="rounded-circle me-2" width="32" height="32" alt="Profile">` :
                                    `<div class="bg-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                  style="width: 32px; height: 32px; color: white; font-size: 14px; background: linear-gradient(135deg, #ff6600, #ff8533) !important;">
                                                 ${this.userProfile.name?.charAt(0) || "U"}
                                             </div>`
                                }
                                ${this.userProfile.name || "Profile"}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/dashboard"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-heart me-2"></i> Saved Jobs</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" id="logoutBtn"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                    `;

                    document.getElementById("logoutBtn").addEventListener("click", (e) => {
                        e.preventDefault();
                        this.logout();
                    });
                } else {
                    authNav.innerHTML = `
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="/login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary px-4 py-2" href="/register"
                               style="border-radius: 12px; background: linear-gradient(45deg, #ff6600, #ff8533); border: none;">
                                Sign Up
                            </a>
                        </li>
                    `;
                }
            }

            async logout() {
                try {
                    await fetch("/api/v1/logout", {
                        method: "POST",
                        headers: {
                            "Authorization": "Bearer " + (localStorage.getItem("auth_token") || ""),
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").content
                        }
                    });

                    localStorage.removeItem("auth_token");
                    window.location.reload();
                } catch (error) {
                    console.error("Logout error", error);
                    localStorage.removeItem("auth_token");
                    window.location.reload();
                }
            }

            animateStats() {
                const statNumbers = document.querySelectorAll(".stat-number");

                const animateValue = (element, start, end, duration) => {
                    let startTimestamp = null;

                    const step = (timestamp) => {
                        if (!startTimestamp) startTimestamp = timestamp;
                        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                        const current = Math.floor(progress * (end - start) + start);

                        element.textContent = end > 100 ? current + "+" : current + (element.dataset.count ===
                            "94" ? "%" : "");

                        if (progress < 1) {
                            window.requestAnimationFrame(step);
                        }
                    };

                    window.requestAnimationFrame(step);
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const target = entry.target;
                            const count = parseInt(target.dataset.count);
                            animateValue(target, 0, count, 2000);
                            observer.unobserve(target);
                        }
                    });
                });

                statNumbers.forEach((stat) => observer.observe(stat));
            }

            // Utility methods
            formatJobType(jobType) {
                const types = {
                    'full_time': 'Full Time',
                    'part_time': 'Part Time',
                    'contract': 'Contract',
                    'internship': 'Internship',
                    'freelance': 'Freelance'
                };
                return types[jobType] || jobType || 'Not specified';
            }

            formatRequirements(requirements) {
                if (!requirements) return '<p>No requirements specified</p>';

                const items = requirements.split(/[\n.]/).filter(item => item.trim() !== '');

                if (items.length > 1) {
                    return '<ul class="list-unstyled">' +
                        items.map(item =>
                            `<li class="mb-2"><i class="fas fa-check text-success me-2"></i>${item.trim()}</li>`).join(
                            '') +
                        '</ul>';
                }

                return `<p>${requirements}</p>`;
            }

            formatWhatsAppNumber(phone) {
                const cleaned = phone.replace(/\D/g, '');

                if (cleaned.startsWith('62')) {
                    return cleaned;
                } else if (cleaned.startsWith('0')) {
                    return '62' + cleaned.substring(1);
                }

                return cleaned;
            }

            formatDate(dateString) {
                const date = new Date(dateString);
                const now = new Date();
                const diffTime = Math.abs(now - date);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (diffDays === 1) return 'Yesterday';
                if (diffDays < 7) return `${diffDays} days ago`;
                if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;

                return date.toLocaleDateString('id-ID');
            }
        }

        // Initialize the enhanced job portal
        document.addEventListener("DOMContentLoaded", function() {
            window.enhancedJobPortal = new EnhancedJobPortal();

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 100) {
                    navbar.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
                    navbar.style.boxShadow = '0 8px 32px rgba(255, 102, 0, 0.1)';
                }
            });
        });

        // Global utility functions
        function clearAllFilters() {
            if (window.enhancedJobPortal) {
                window.enhancedJobPortal.clearAllFilters();
            }
        }

        function refreshCategoryCounts() {
            if (window.enhancedJobPortal) {
                window.enhancedJobPortal.loadCategoryCounts();
            }
        }
    </script>
</body>

</html>
