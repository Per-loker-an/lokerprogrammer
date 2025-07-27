<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Platform Pekerjaan IT Terdepan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
        }

        /* Header dengan F-Pattern Design */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        /* Hero Section dengan Visual Hierarchy */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><pattern id="grid" width="50" height="50" patternUnits="userSpaceOnUse"><path d="M 50 0 L 0 0 0 50" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2vw, 1.4rem);
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Advanced Search Box */
        .search-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .search-input-group {
            position: relative;
            margin-bottom: 1rem;
        }

        .search-input-group input,
        .search-input-group select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem 1rem 1rem 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input-group input:focus,
        .search-input-group select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 3;
        }

        .search-btn {
            background: var(--primary-gradient);
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        /* Stats Section */
        .stats-section {
            background: white;
            padding: 4rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .stat-card {
            text-align: center;
            padding: 2rem 1rem;
            border-radius: 16px;
            transition: all 0.3s ease;
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* Job Categories - Grid System */
        .categories-section {
            background: #f8f9fa;
            padding: 5rem 0;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .category-card {
            background: white;
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            transition: all 0.3s ease;
            z-index: 1;
            opacity: 0.1;
        }

        .category-card:hover::before {
            left: 0;
        }

        .category-card:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.2);
        }

        .category-card.active {
            border-color: #667eea;
            background: linear-gradient(145deg, #667eea, #764ba2);
            color: white;
        }

        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .category-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }

        .category-count {
            color: #6c757d;
            font-size: 0.9rem;
            position: relative;
            z-index: 2;
        }

        .category-card.active .category-count {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Featured Jobs - F-Pattern Layout */
        .jobs-section {
            background: white;
            padding: 5rem 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .section-subtitle {
            color: #6c757d;
            font-size: 1.2rem;
        }

        .filter-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }

        /* Job Cards dengan Progressive Disclosure */
        .job-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e9ecef;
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
            background: var(--primary-gradient);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .job-card:hover::before {
            transform: scaleY(1);
        }

        .company-logo {
            width: 70px;
            height: 70px;
            background: var(--primary-gradient);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            font-weight: 600;
        }

        .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 1rem 0;
        }

        .job-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .job-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .skill-tag {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .job-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }

        .apply-btn {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .bookmark-btn {
            background: none;
            border: 2px solid #e9ecef;
            color: #6c757d;
            padding: 0.75rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .bookmark-btn:hover {
            border-color: #f093fb;
            color: #f093fb;
        }

        /* Companies Section */
        .companies-section {
            background: #f8f9fa;
            padding: 5rem 0;
        }

        .company-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            height: 100%;
        }

        .company-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .company-logo-big {
            width: 80px;
            height: 80px;
            background: var(--accent-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1rem;
        }

        /* CTA Section */
        .cta-section {
            background: var(--primary-gradient);
            padding: 6rem 0;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><circle cx="500" cy="500" r="300" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="500" cy="500" r="200" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="500" cy="500" r="100" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
            animation: rotate 60s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }

        .cta-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn-primary {
            background: white;
            color: #667eea;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .cta-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
            color: #667eea;
        }

        .cta-btn-secondary {
            background: transparent;
            color: white;
            padding: 1rem 2rem;
            border: 2px solid white;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .cta-btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }

        /* Footer */
        .footer {
            background: var(--dark-gradient);
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-brand {
            font-size: 2rem;
            font-weight: 800;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }

        .footer-desc {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: block;
            padding: 0.25rem 0;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: white;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-right: 1rem;
        }

        .social-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
            color: white;
        }

        /* Loading States */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 3rem;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .section-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-btn-primary,
            .cta-btn-secondary {
                width: 100%;
                max-width: 300px;
            }
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-code me-2"></i>{{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#jobs">Find Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#companies">Companies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#developers">For Developers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#employers">For Employers</a>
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
            <div class="hero-content text-center">
                <div class="fade-in">
                    <h1 class="hero-title">
                        Find Your Dream<br>
                        <span style="background: linear-gradient(45deg, #ffd700, #ff6b6b); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            Programming Job
                        </span>
                    </h1>
                    <p class="hero-subtitle">
                        Platform terpercaya yang menghubungkan developer berbakat dengan perusahaan teknologi terbaik di Indonesia
                    </p>
                </div>

                <!-- Advanced Search Form -->
                <div class="search-box slide-up">
                    <form id="jobSearchForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="search-input-group">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="text" class="form-control" name="search"
                                           placeholder="Job title, atau company..." id="searchInput">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="search-input-group">
                                    <i class="fas fa-map-marker-alt search-icon"></i>
                                    <input type="text" class="form-control" name="location" placeholder="Yogyakarta, Bandung, dll..."
                                            id="locationInput">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn search-btn w-100">
                                    <i class="fas fa-search me-2"></i>Search Jobs
                                </button>
                            </div>
                        </div>

                        <!-- Advanced Filters (Progressive Disclosure) -->
                        <div class="row g-3 mt-2" id="advancedFilters" style="display: none;">
                            <div class="col-md-4">
                                <div class="search-input-group">
                                    <i class="fas fa-briefcase search-icon"></i>
                                    <select class="form-select" name="job_type" id="jobTypeSelect">
                                        <option value="">Semua Jenis</option>
                                        <option value="full_time">Full Time</option>
                                        <option value="part_time">Part Time</option>
                                        <option value="contract">Kontrak</option>
                                        <option value="internship">Magang</option>
                                        <option value="freelance">Freelance</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="search-input-group">
                                    <i class="fas fa-dollar-sign search-icon"></i>
                                    <input type="text" class="form-control" name="salary_range"
                                           placeholder="Rentang gaji (5-10 juta)" id="salaryInput">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-light w-100" id="clearFilters">
                                    <i class="fas fa-times me-2"></i>Clear Filters
                                </button>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-link text-black" id="toggleAdvanced">
                                <i class="fas fa-sliders-h me-2"></i>Advanced Filters
                                <i class="fas fa-chevron-down ms-2" id="advancedIcon"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3 mb-4">
                    <div class="stat-card fade-in">
                        <div class="stat-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="stat-number" data-count="156">0</div>
                        <div class="stat-label">Active Jobs</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4">
                    <div class="stat-card fade-in" style="animation-delay: 0.1s;">
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="stat-number" data-count="89">0</div>
                        <div class="stat-label">Companies</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4">
                    <div class="stat-card fade-in" style="animation-delay: 0.2s;">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number" data-count="1240">0</div>
                        <div class="stat-label">Developers Hired</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4">
                    <div class="stat-card fade-in" style="animation-delay: 0.3s;">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-number" data-count="94">0</div>
                        <div class="stat-label">Success Rate (%)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Categories -->
    <section class="categories-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Browse by Category</h2>
                <p class="section-subtitle">Temukan pekerjaan sesuai dengan keahlian programming Anda</p>
            </div>

            <div class="category-grid">
                <div class="category-card active" data-category="">
                    <div class="category-icon">💼</div>
                    <div class="category-name">Semua Job</div>
                    <div class="category-count">156 jobs</div>
                </div>
                <div class="category-card" data-category="frontend">
                    <div class="category-icon">🎨</div>
                    <div class="category-name">Frontend</div>
                    <div class="category-count">45 jobs</div>
                </div>
                <div class="category-card" data-category="backend">
                    <div class="category-icon">⚙️</div>
                    <div class="category-name">Backend</div>
                    <div class="category-count">38 jobs</div>
                </div>
                <div class="category-card" data-category="fullstack">
                    <div class="category-icon">🔧</div>
                    <div class="category-name">Full Stack</div>
                    <div class="category-count">32 jobs</div>
                </div>
                <div class="category-card" data-category="mobile">
                    <div class="category-icon">📱</div>
                    <div class="category-name">Mobile Dev</div>
                    <div class="category-count">25 jobs</div>
                </div>
                <div class="category-card" data-category="devops">
                    <div class="category-icon">☁️</div>
                    <div class="category-name">DevOps</div>
                    <div class="category-count">16 jobs</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Jobs -->
    <section id="jobs" class="jobs-section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Featured Jobs</h2>
                    <p class="section-subtitle">Lowongan kerja terbaru dari perusahaan teknologi terpercaya</p>
                </div>
                {{-- <div class="d-flex gap-2">
                    <button class="filter-btn" id="filterToggle">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sort me-2"></i>Sort
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" data-sort="newest">Terbaru</a></li>
                            <li><a class="dropdown-item" href="#" data-sort="oldest">Terlama</a></li>
                            <li><a class="dropdown-item" href="#" data-sort="salary">Gaji Tertinggi</a></li>
                        </ul>
                    </div>
                </div> --}}
            </div>

            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-3 text-muted">Sedang memuat lowongan kerja...</p>
            </div>

            <!-- Job Results -->
            <div class="row" id="jobResults">
                <!-- Job cards will be populated here via JavaScript -->
            </div>

            <!-- No Results -->
            <div class="text-center py-5 d-none" id="noResults">
                <i class="fas fa-search fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">Tidak ada lowongan yang ditemukan</h4>
                <p class="text-muted">Coba ubah kata kunci pencarian atau filter Anda</p>
            </div>

            <!-- Load More CTA -->
            <div class="text-center mt-5">
                <button class="btn btn-outline-primary btn-lg px-5 py-3" id="loadMoreBtn">
                    <i class="fas fa-plus me-2"></i>Load More Jobs
                </button>
            </div>

            <!-- Pagination -->
            <nav aria-label="Job pagination" id="paginationContainer" class="mt-4">
                <!-- Pagination will be populated here -->
            </nav>
        </div>
    </section>

    <!-- Top Companies -->
    <section id="companies" class="companies-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Top Hiring Companies</h2>
                <p class="section-subtitle">Perusahaan terpercaya yang aktif merekrut developer</p>
            </div>

            <div class="row" id="companiesGrid">
                <!-- Companies will be populated here -->
            </div>

            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-primary btn-lg px-5 py-3">
                    <i class="fas fa-building me-2"></i>View All Companies
                </a>
            </div>
        </div>
    </section>

    <!-- Dual CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="cta-content text-lg-start">
                        <h2 class="cta-title">Ready to Find Your Next Developer Role?</h2>
                        <p class="cta-subtitle">
                            Bergabung dengan ribuan developer yang telah menemukan karir impian mereka melalui platform kami
                        </p>
                        <div class="cta-buttons justify-content-lg-start">
                            <a href="#" class="cta-btn-primary" id="createProfileBtn">
                                <i class="fas fa-user-plus me-2"></i>Create Developer Profile
                            </a>
                            <a href="#jobs" class="cta-btn-secondary">
                                <i class="fas fa-search me-2"></i>Browse All Jobs
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cta-content text-lg-start">
                        <h2 class="cta-title">Hiring Developers?</h2>
                        <p class="cta-subtitle">
                            Dapatkan akses ke talent pool developer terbaik Indonesia dan temukan kandidat yang tepat untuk tim Anda
                        </p>
                        <div class="cta-buttons justify-content-lg-start">
                            <a href="#" class="cta-btn-primary" style="background: linear-gradient(45deg, #ffd700, #ff6b6b); color: #2c3e50;" id="postJobBtn">
                                <i class="fas fa-plus me-2"></i>Post a Job
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">
                        <i class="fas fa-code me-2"></i>{{ config('app.name') }}
                    </div>
                    <p class="footer-desc">
                        Platform terdepan untuk menghubungkan developer dengan perusahaan teknologi di Indonesia.
                        Temukan karir impian Anda atau kandidat terbaik untuk tim Anda.
                    </p>
                    <div class="d-flex">
                        <a href="#" class="social-btn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="social-btn">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-btn">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-btn">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-2 mb-4">
                    <h3 class="footer-title">For Developers</h3>
                    <a href="#" class="footer-link">Browse Jobs</a>
                    <a href="#" class="footer-link">Create Profile</a>
                    <a href="#" class="footer-link">Salary Guide</a>
                    <a href="#" class="footer-link">Career Resources</a>
                    <a href="#" class="footer-link">Remote Jobs</a>
                </div>
                <div class="col-md-6 col-lg-2 mb-4">
                    <h3 class="footer-title">For Companies</h3>
                    <a href="#" class="footer-link">Post Jobs</a>
                    <a href="#" class="footer-link">Browse Developers</a>
                    <a href="#" class="footer-link">Pricing</a>
                    <a href="#" class="footer-link">Hiring Guide</a>
                    <a href="#" class="footer-link">Employer Branding</a>
                </div>
                <div class="col-md-6 col-lg-2 mb-4">
                    <h3 class="footer-title">Resources</h3>
                    <a href="#" class="footer-link">Blog</a>
                    <a href="#" class="footer-link">Help Center</a>
                    <a href="#" class="footer-link">API Documentation</a>
                    <a href="#" class="footer-link">Developer Tools</a>
                    <a href="#" class="footer-link">Tech Insights</a>
                </div>
                <div class="col-md-6 col-lg-2 mb-4">
                    <h3 class="footer-title">Company</h3>
                    <a href="#" class="footer-link">About Us</a>
                    <a href="#" class="footer-link">Contact</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                    <a href="#" class="footer-link">Careers</a>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 2rem 0;">
            <div class="text-center">
                <p class="mb-0" style="color: rgba(255,255,255,0.7);">
                    &copy; 2025 {{ config('app.name') }}. All rights reserved. Made with ❤️ for Indonesian developers.
                </p>
            </div>
        </div>
    </footer>

    <!-- Job Detail Modal -->
    <div class="modal fade" id="jobDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="jobDetailTitle">Detail Pekerjaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="jobDetailContent">
                    <!-- Job details will be loaded here -->
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn apply-btn" id="applyFromModal">
                        <i class="fas fa-paper-plane me-2"></i>Apply Now
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        class ModernJobPortal {
            constructor() {
                this.currentPage = 1;
                this.currentFilters = {};
                this.selectedCategory = '';
                this.isAuthenticated = this.checkAuthStatus();
                this.userProfile = null;
                this.init();
            }

            async init() {
                if (this.isAuthenticated) {
                    this.userProfile = await this.getUserProfile();
                }
                this.renderAuthNav();
                this.loadJobs();
                this.loadCompanies();
                this.bindEvents();
                this.animateStats();
                this.initProgressiveDisclosure();
            }

            checkAuthStatus() {
                const token = localStorage.getItem('auth_token');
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
                    if (response.ok) {
                        return await response.json();
                    }
                } catch (error) {
                    console.error('Profile API error', error);
                }
                return null;
            }

            renderAuthNav() {
                const authNav = document.getElementById('authNav');

                if (this.isAuthenticated && this.userProfile) {
                    authNav.innerHTML = `
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                                ${this.userProfile.avatar
                                    ? `<img src="${this.userProfile.avatar}" class="rounded-circle me-2" width="32" height="32" alt="Profile">`
                                    : `<div class="bg-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; color: white; font-size: 14px;">${this.userProfile.name?.charAt(0) || 'U'}</div>`}
                                ${this.userProfile.name || 'Profile'}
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

                    document.getElementById('logoutBtn').addEventListener('click', (e) => {
                        e.preventDefault();
                        this.logout();
                    });
                } else {
                    authNav.innerHTML = `
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary px-4 py-2" href="{{ route('register') }}" style="border-radius: 12px;">Sign Up</a>
                        </li>
                    `;
                }
            }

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
                    window.location.reload();
                } catch (e) {
                    console.error('Logout error', e);
                    // Force logout even if API fails
                    localStorage.removeItem('auth_token');
                    window.location.reload();
                }
            }

            initProgressiveDisclosure() {
                const toggleBtn = document.getElementById('toggleAdvanced');
                const advancedFilters = document.getElementById('advancedFilters');
                const icon = document.getElementById('advancedIcon');

                toggleBtn.addEventListener('click', () => {
                    if (advancedFilters.style.display === 'none') {
                        advancedFilters.style.display = 'flex';
                        icon.className = 'fas fa-chevron-up ms-2';
                        toggleBtn.innerHTML = '<i class="fas fa-sliders-h me-2"></i>Hide Filters <i class="fas fa-chevron-up ms-2"></i>';
                    } else {
                        advancedFilters.style.display = 'none';
                        icon.className = 'fas fa-chevron-down ms-2';
                        toggleBtn.innerHTML = '<i class="fas fa-sliders-h me-2"></i>Advanced Filters <i class="fas fa-chevron-down ms-2"></i>';
                    }
                });
            }

            bindEvents() {
                // Search form
                document.getElementById('jobSearchForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.performSearch();
                });

                // Category selection
                document.querySelectorAll('.category-card').forEach(card => {
                    card.addEventListener('click', () => {
                        document.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
                        card.classList.add('active');
                        this.selectedCategory = card.dataset.category;
                        this.performSearch();
                    });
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

                // Load more button
                document.getElementById('loadMoreBtn').addEventListener('click', () => {
                    this.currentPage++;
                    this.loadJobs(this.currentPage, true);
                });

                // CTA buttons
                document.getElementById('createProfileBtn').addEventListener('click', (e) => {
                    if (!this.isAuthenticated) {
                        e.preventDefault();
                        window.location.href = '{{ route("register") }}';
                    }
                });

                document.getElementById('postJobBtn').addEventListener('click', (e) => {
                    if (!this.isAuthenticated) {
                        e.preventDefault();
                        window.location.href = '{{ route("login") }}';
                    }
                });
            }

            async loadJobs(page = 1, append = false) {
                this.showLoading(true);

                try {
                    const params = new URLSearchParams({
                        page: page,
                        category: this.selectedCategory,
                        ...this.currentFilters
                    });

                    const response = await fetch(`/api/v1/homepage?${params}`, {
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    const data = await response.json();

                    this.renderJobs(data.data, append);
                    this.renderPagination(data);
                    this.updateLoadMoreBtn(data);

                } catch (error) {
                    console.error('Error loading jobs:', error);
                    this.showError('Gagal memuat lowongan kerja');
                } finally {
                    this.showLoading(false);
                }
            }

            async loadCompanies() {
                try {
                    const response = await fetch('/api/v1/companies', {
                    headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }});
                    const companies = await response.json();
                    this.renderCompanies(companies.data || companies);
                } catch (error) {
                    console.error('Error loading companies:', error);
                }
            }

            renderJobs(jobs, append = false) {
                const container = document.getElementById('jobResults');
                const noResults = document.getElementById('noResults');

                if (!jobs || jobs.length === 0) {
                    if (!append) {
                        container.innerHTML = '';
                        noResults.classList.remove('d-none');
                    }
                    return;
                }

                noResults.classList.add('d-none');

                const jobsHTML = jobs.map(job => `
                    <div class="col-lg-6 mb-4">
                        <div class="job-card fade-in" data-job-id="${job.id}">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <div class="company-logo me-3">
                                        ${job.company ? job.company.company_name.charAt(0).toUpperCase() : 'C'}
                                    </div>
                                    <div class="flex-grow-1">
                                        <h4 class="mb-1">
                                            <a href="#" class="text-decoration-none text-dark fw-bold job-title-link"
                                               data-job-id="${job.id}">
                                                ${job.title}
                                            </a>
                                        </h4>
                                        <div class="d-flex align-items-center">
                                            <span class="text-muted me-2">${job.company ? job.company.company_name : 'Company'}</span>
                                            ${job.company?.verified ? '<i class="fas fa-check-circle text-success" title="Verified Company"></i>' : ''}
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="bookmark-btn" data-job-id="${job.id}">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                    <button class="bookmark-btn" data-job-id="${job.id}">
                                        <i class="fas fa-bookmark"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="job-meta mb-3">
                                <div class="job-meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${job.location || 'Location not specified'}</span>
                                    ${job.remote ? '<span class="text-success ms-1">(Remote)</span>' : ''}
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
                            </div>

                            ${job.skills ? `
                                <div class="job-skills mb-3">
                                    ${job.skills.split(',').slice(0, 4).map(skill =>
                                        `<span class="skill-tag">${skill.trim()}</span>`
                                    ).join('')}
                                    ${job.skills.split(',').length > 4 ? '<span class="skill-tag">+more</span>' : ''}
                                </div>
                            ` : ''}

                            <div class="job-actions">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    ${job.created_at ? this.formatDate(job.created_at) : 'Recently posted'}
                                </small>
                                <button class="apply-btn view-details" data-job-id="${job.id}">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');

                if (append) {
                    container.innerHTML += jobsHTML;
                } else {
                    container.innerHTML = jobsHTML;
                }

                // Bind click events
                container.querySelectorAll('.view-details, .job-title-link').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.showJobDetails(e.target.closest('[data-job-id]').dataset.jobId);
                    });
                });

                // Bind bookmark events
                container.querySelectorAll('.bookmark-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.toggleBookmark(btn);
                    });
                });
            }

            loadCompanyJobs(id) {
                this.currentFilters = {}
                this.currentFilters['company_id'] = id
                this.loadJobs(1)
            }

            renderCompanies(companies) {
                const container = document.getElementById('companiesGrid');
                if (!companies || companies.length === 0) return;

                const companiesHTML = companies.slice(0, 6).map(company => `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="company-card fade-in">
                            <div class="company-logo-big mb-3">
                                ${company.company_name ? company.company_name.charAt(0).toUpperCase() : 'C'}
                            </div>
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <h5 class="mb-0 me-2">${company.company_name || company.name}</h5>
                                ${company.verified ? '<i class="fas fa-check-circle text-success"></i>' : ''}
                            </div>
                            <p class="text-muted mb-3">${company.jobs_count || company.jobs || 0} open positions</p>
                            <button class="btn btn-outline-primary w-100 view-jobs-btn" data-company-id="${company.id}">
                                <i class="fas fa-eye me-2"></i>View Jobs
                            </button>
                        </div>
                    </div>
                `).join('');

                container.innerHTML = companiesHTML;

                container.querySelectorAll('.view-jobs-btn').forEach(button => {
                    button.addEventListener('click', (event) => {
                        // 'this' inside an arrow function refers to the class instance (JobSearch).
                        const companyId = event.currentTarget.dataset.companyId;
                        this.loadCompanyJobs(companyId);
                    });
                });
            }

            async showJobDetails(id) {
                try {
                    const response = await fetch(`/api/v1/homepage/${id}`, {
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    if (!response.ok) throw new Error('Job not found');

                    const job = await response.json();
                    this.renderJobModal(job);

                    const modal = new bootstrap.Modal(document.getElementById('jobDetailModal'));
                    modal.show();
                } catch (error) {
                    console.error('Error loading job details:', error);
                    this.showJobModalError(error.message);
                }
            }

            renderJobModal(job) {
                document.getElementById('jobDetailTitle').textContent = job.title;

                const content = `
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="company-logo me-3">
                                        ${job.company ? job.company.company_name.charAt(0).toUpperCase() : 'C'}
                                    </div>
                                    <div>
                                        <h4 class="mb-1">${job.title}</h4>
                                        <p class="text-muted mb-0">${job.company ? job.company.company_name : 'Company'}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-3">Job Description</h5>
                                <p>${job.description || 'No description available'}</p>
                            </div>

                            ${job.requirements ? `
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">Requirements</h5>
                                    ${this.formatRequirements(job.requirements)}
                                </div>
                            ` : ''}
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light rounded-3 p-4">
                                <h6 class="fw-bold mb-3">Job Information</h6>

                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        <strong>Location</strong>
                                    </div>
                                    <p class="mb-0 ms-4">${job.location || 'Not specified'}</p>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-briefcase text-primary me-2"></i>
                                        <strong>Job Type</strong>
                                    </div>
                                    <p class="mb-0 ms-4">${this.formatJobType(job.job_type)}</p>
                                </div>

                                ${job.salary_range ? `
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-dollar-sign text-primary me-2"></i>
                                            <strong>Salary</strong>
                                        </div>
                                        <p class="mb-0 ms-4 text-success fw-semibold">${job.salary_range}</p>
                                    </div>
                                ` : ''}

                                ${this.isAuthenticated ? `
                                    <div class="mb-3">
                                        <h6 class="fw-bold mb-3">Contact Information</h6>
                                        ${job.contact_email ? `
                                            <div class="mb-2">
                                                <i class="fas fa-envelope text-primary me-2"></i>
                                                <a href="mailto:${job.contact_email}">${job.contact_email}</a>
                                            </div>
                                        ` : ''}
                                        ${job.contact_whatsapp ? `
                                            <div class="mb-2">
                                                <i class="fab fa-whatsapp text-success me-2"></i>
                                                <a href="https://wa.me/${this.formatWhatsAppNumber(job.contact_whatsapp)}" target="_blank">
                                                    ${job.contact_whatsapp}
                                                </a>
                                            </div>
                                        ` : ''}
                                    </div>
                                ` : `
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <a href="/login" class="alert-link">Login</a> to view contact information
                                    </div>
                                `}
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById('jobDetailContent').innerHTML = content;

                // Update apply button
                const applyBtn = document.getElementById('applyFromModal');
                if (job.application_link && this.isAuthenticated) {
                    applyBtn.onclick = () => window.open(job.application_link, '_blank');
                    applyBtn.disabled = false;
                } else {
                    applyBtn.disabled = true;
                    if (!this.isAuthenticated) {
                        applyBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Login to Apply';
                        applyBtn.onclick = () => window.location.href = '/login';
                        applyBtn.disabled = false;
                    }
                }
            }

            showJobModalError(message) {
                document.getElementById('jobDetailContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        ${message || 'Failed to load job details'}
                    </div>
                `;
                const modal = new bootstrap.Modal(document.getElementById('jobDetailModal'));
                modal.show();
            }

            performSearch() {
                const formData = new FormData(document.getElementById('jobSearchForm'));

                this.currentFilters = {};
                for (let [key, value] of formData.entries()) {
                    if (value.trim()) {
                        this.currentFilters[key] = value.trim();
                    }
                }

                // Add advanced filters
                const advancedFilters = document.getElementById('advancedFilters');
                if (advancedFilters.style.display !== 'none') {
                    const advancedFormData = new FormData();
                    advancedFilters.querySelectorAll('input, select').forEach(input => {
                        if (input.value.trim()) {
                            this.currentFilters[input.name] = input.value.trim();
                        }
                    });
                }

                this.currentPage = 1;
                this.loadJobs(1);
            }

            clearAllFilters() {
                document.getElementById('jobSearchForm').reset();
                document.getElementById('advancedFilters').querySelectorAll('input, select').forEach(input => {
                    input.value = '';
                });
                this.currentFilters = {};
                this.selectedCategory = '';

                // Reset category selection
                document.querySelectorAll('.category-card').forEach(card => {
                    card.classList.remove('active');
                    if (card.dataset.category === '') {
                        card.classList.add('active');
                    }
                });

                this.currentPage = 1;
                this.loadJobs(1);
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
                    paginationHTML += `
                        <li class="page-item">
                            <a class="page-link" href="#" data-page="${data.current_page - 1}">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>`;
                }

                // Page numbers
                const startPage = Math.max(1, data.current_page - 2);
                const endPage = Math.min(data.last_page, data.current_page + 2);

                for (let i = startPage; i <= endPage; i++) {
                    paginationHTML += `
                        <li class="page-item ${i === data.current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
                }

                // Next button
                if (data.current_page < data.last_page) {
                    paginationHTML += `
                        <li class="page-item">
                            <a class="page-link" href="#" data-page="${data.current_page + 1}">
                                <i class="fas fa-chevron-right"></i>
                            </a>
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

                        // Smooth scroll to results
                        document.getElementById('jobs').scrollIntoView({
                            behavior: 'smooth'
                        });
                    });
                });
            }

            updateLoadMoreBtn(data) {
                const loadMoreBtn = document.getElementById('loadMoreBtn');
                if (data.current_page >= data.last_page) {
                    loadMoreBtn.style.display = 'none';
                } else {
                    loadMoreBtn.style.display = 'inline-block';
                }
            }

            toggleBookmark(btn) {
                if (!this.isAuthenticated) {
                    alert('Please login to save jobs');
                    return;
                }

                btn.classList.toggle('bookmarked');
                const icon = btn.querySelector('i');
                if (btn.classList.contains('bookmarked')) {
                    icon.style.color = '#ff6b6b';
                    btn.style.borderColor = '#ff6b6b';
                } else {
                    icon.style.color = '';
                    btn.style.borderColor = '';
                }
            }

            animateStats() {
                const stats = document.querySelectorAll('.stat-number');

                const animateValue = (element, start, end, duration) => {
                    let startTimestamp = null;
                    const step = (timestamp) => {
                        if (!startTimestamp) startTimestamp = timestamp;
                        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                        const value = Math.floor(progress * (end - start) + start);
                        element.textContent = end > 100 ? value + '+' : value + (element.dataset.count == '94' ? '%' : '');
                        if (progress < 1) {
                            window.requestAnimationFrame(step);
                        }
                    };
                    window.requestAnimationFrame(step);
                };

                // Intersection Observer for animation trigger
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const target = parseInt(entry.target.dataset.count);
                            animateValue(entry.target, 0, target, 2000);
                            observer.unobserve(entry.target);
                        }
                    });
                });

                stats.forEach(stat => observer.observe(stat));
            }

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

            formatRequirements(requirementsText) {
                if (!requirementsText) return '<p>No requirements specified</p>';

                const items = requirementsText.split(/[\n.]/).filter(item => item.trim() !== '');
                if (items.length > 1) {
                    return '<ul class="list-unstyled">' +
                           items.map(item => `<li class="mb-2"><i class="fas fa-check text-success me-2"></i>${item.trim()}</li>`).join('') +
                           '</ul>';
                }
                return `<p>${requirementsText}</p>`;
            }

            formatWhatsAppNumber(number) {
                const cleaned = number.replace(/\D/g, '');
                if (cleaned.startsWith('62')) return cleaned;
                if (cleaned.startsWith('0')) return '62' + cleaned.substring(1);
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
                    <div class="col-12">
                        <div class="alert alert-danger text-center" role="alert">
                            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                            <h5>${message}</h5>
                            <button class="btn btn-outline-danger mt-2" onclick="location.reload()">
                                <i class="fas fa-refresh me-2"></i>Try Again
                            </button>
                        </div>
                    </div>
                `;
            }

            sortJobs(sortType) {
                console.log('Sorting by:', sortType);
                // Add sort parameter to current filters
                this.currentFilters.sort = sortType;
                this.currentPage = 1;
                this.loadJobs(1);
            }
        }

        // Initialize the modern job portal when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            new ModernJobPortal();

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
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

            // Add scroll effect to navbar
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 100) {
                    navbar.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
                    navbar.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.15)';
                } else {
                    navbar.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
                    navbar.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.1)';
                }
            });
        });
    </script>
</body>

</html>
