<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - {{ config('app.name') }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff6600;
            --primary-gradient: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
            --danger-color: #dc3545;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --dark-color: #343a40;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
            --sidebar-width: 280px;
        }

        body {
            font-family: Inter, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--light-bg);
            margin: 0;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid var(--border-color);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            background: var(--primary-gradient);
            color: #fff;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin-bottom: 0.25rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: var(--dark-color);
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .nav-link:hover {
            background-color: rgba(255,102,0,0.1);
            color: var(--primary-color);
        }

        .nav-link.active {
            background-color: rgba(255,102,0,0.15);
            color: var(--primary-color);
            font-weight: 600;
        }

        .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .content-wrapper {
            padding: 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 4px solid var(--primary-color);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card.danger { border-left-color: var(--danger-color); }
        .stat-card.success { border-left-color: var(--success-color); }
        .stat-card.warning { border-left-color: var(--warning-color); }
        .stat-card.info { border-left-color: var(--info-color); }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #fff;
        }

        .stat-icon.primary { background: var(--primary-gradient); }
        .stat-icon.danger { background: linear-gradient(135deg, var(--danger-color), #e74c3c); }
        .stat-icon.success { background: linear-gradient(135deg, var(--success-color), #2ecc71); }
        .stat-icon.warning { background: linear-gradient(135deg, var(--warning-color), #f39c12); }
        .stat-icon.info { background: linear-gradient(135deg, var(--info-color), #3498db); }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin: 0;
        }

        .data-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .data-card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .data-card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: var(--dark-color);
        }

        .data-card-body {
            padding: 0;
        }

        .table-responsive {
            border-radius: 0 0 12px 12px;
        }

        .table {
            margin: 0;
        }

        .table th {
            border-top: none;
            padding: 1rem;
            font-weight: 600;
            color: var(--dark-color);
            background-color: #f8f9fa;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
        }

        .filters-container {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            min-width: 250px;
        }

        .search-box input {
            padding-left: 2.5rem;
        }

        .search-box .search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .status-badge, .role-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-badge.active {
            background-color: rgba(40,167,69,0.1);
            color: var(--success-color);
        }

        .status-badge.suspended {
            background-color: rgba(220,53,69,0.1);
            color: var(--danger-color);
        }

        .status-badge.open {
            background-color: rgba(40,167,69,0.1);
            color: var(--success-color);
        }

        .status-badge.closed {
            background-color: rgba(108,117,125,0.1);
            color: #6c757d;
        }

        .status-badge.flagged {
            background-color: rgba(220,53,69,0.1);
            color: var(--danger-color);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 6px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-logo {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 6px;
        }

        .category-logo-placeholder {
            width: 32px;
            height: 32px;
            background: var(--primary-gradient);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.75rem;
        }

        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .loading-overlay.show {
            display: flex;
        }

        .bulk-actions {
            background-color: rgba(255,102,0,0.1);
            border: 1px solid rgba(255,102,0,0.2);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: none;
        }

        .bulk-actions.show {
            display: block;
        }

        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filters-container {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                min-width: auto;
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4 class="sidebar-brand">
                <i class="fas fa-shield-alt me-2"></i>
                Admin Panel
            </h4>
        </div>
        <div class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <button class="nav-link active" data-section="dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-section="users">
                        <i class="fas fa-users"></i> Manage Users
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-section="jobs">
                        <i class="fas fa-briefcase"></i> Manage Jobs
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-section="categories">
                        <i class="fas fa-tags"></i> Manage Categories
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-section="reports">
                        <i class="fas fa-chart-bar"></i> Reports
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-section="settings">
                        <i class="fas fa-cog"></i> Settings
                    </button>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link" href="/">
                        <i class="fas fa-home"></i> Back to Site
                    </a>
                </li>
                <li class="nav-item">
                    <button class="nav-link" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-secondary d-md-none me-3" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h5 class="mb-0" id="pageTitle">Dashboard Overview</h5>
                </div>
                <div class="d-flex align-items-center">
                    <span class="text-muted me-3" id="userName">Welcome, Admin</span>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="logout()"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Dashboard Section -->
            <div class="content-section active" id="dashboardSection">
                <div class="stats-grid" id="statsGrid"></div>
                <div class="data-card">
                    <div class="data-card-header">
                        <h5 class="data-card-title">Recent Activities</h5>
                        <button class="btn btn-sm btn-outline-primary" onclick="refreshActivities()">
                            <i class="fas fa-refresh me-1"></i>Refresh
                        </button>
                    </div>
                    <div class="data-card-body">
                        <div id="activitiesContainer"></div>
                    </div>
                </div>
            </div>

            <!-- Users Section -->
            <div class="content-section" id="usersSection" style="display: none;">
                <div class="data-card">
                    <div class="data-card-header">
                        <h5 class="data-card-title">User Management</h5>
                        <div class="filters-container">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" class="form-control" id="userSearch" placeholder="Search users...">
                            </div>
                            <select class="form-select" id="userRoleFilter" style="width: auto;">
                                <option value="">All Roles</option>
                                <option value="employee">Programmers</option>
                                <option value="company">Companies</option>
                            </select>
                            <select class="form-select" id="userStatusFilter" style="width: auto;">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    <div class="data-card-body position-relative">
                        <div class="loading-overlay" id="usersLoading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTableBody"></tbody>
                            </table>
                        </div>
                        <div id="usersPagination"></div>
                    </div>
                </div>
            </div>

            <!-- Jobs Section -->
            <div class="content-section" id="jobsSection" style="display: none;">
                <div class="data-card">
                    <div class="data-card-header">
                        <h5 class="data-card-title">Job Management</h5>
                        <div class="filters-container">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" class="form-control" id="jobSearch" placeholder="Search jobs...">
                            </div>
                            <select class="form-select" id="jobStatusFilter" style="width: auto;">
                                <option value="">All Status</option>
                                <option value="open">Open</option>
                                <option value="closed">Closed</option>
                                <option value="flagged">Flagged</option>
                            </select>
                        </div>
                    </div>
                    <div class="data-card-body position-relative">
                        <div class="loading-overlay" id="jobsLoading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="jobsTableBody"></tbody>
                            </table>
                        </div>
                        <div id="jobsPagination"></div>
                    </div>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="content-section" id="categoriesSection" style="display: none;">
                <div class="data-card">
                    <div class="data-card-header">
                        <h5 class="data-card-title">Category Management</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" onclick="openCategoryModal()">
                                <i class="fas fa-plus me-1"></i>Add Category
                            </button>
                        </div>
                    </div>
                    <div class="data-card-body position-relative">
                        <div class="loading-overlay" id="categoriesLoading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Jobs Count</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="categoriesTableBody"></tbody>
                            </table>
                        </div>
                        <div id="categoriesPagination"></div>
                    </div>
                </div>
            </div>

            <!-- Reports Section -->
            <div class="content-section" id="reportsSection" style="display: none;">
                <div class="data-card">
                    <div class="data-card-header">
                        <h5 class="data-card-title">Reports & Analytics</h5>
                    </div>
                    <div class="data-card-body">
                        <div class="text-center py-5">
                            <i class="fas fa-chart-line fa-4x mb-3 text-muted"></i>
                            <h4 class="text-muted">Reports Coming Soon</h4>
                            <p class="text-muted">Advanced analytics and reporting features will be available here.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="content-section" id="settingsSection" style="display: none;">
                <div class="data-card">
                    <div class="data-card-header">
                        <h5 class="data-card-title">Admin Settings</h5>
                    </div>
                    <div class="data-card-body">
                        <div class="text-center py-5">
                            <i class="fas fa-cogs fa-4x mb-3 text-muted"></i>
                            <h4 class="text-muted">Settings Coming Soon</h4>
                            <p class="text-muted">System configuration and admin settings will be available here.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Modal -->
    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalTitle">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="categoryForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="categoryName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="categoryLogo" class="form-label">Category Logo</label>
                            <input type="file" class="form-control" id="categoryLogo" name="logo" accept="image/*">
                            <small class="form-text text-muted">Supported formats: JPG, PNG, GIF, SVG (Max: 2MB)</small>
                        </div>
                        <div class="mb-3" id="currentLogoContainer" style="display: none;">
                            <label class="form-label">Current Logo</label>
                            <div class="d-flex align-items-center gap-3">
                                <img id="currentLogo" src="" alt="Current logo" style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="removeLogo" name="remove_logo">
                                    <label class="form-check-label" for="removeLogo">Remove current logo</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="categorySubmitBtn">
                            <span class="spinner-border spinner-border-sm d-none me-2"></span>
                            Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmTitle">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="confirmMessage">Are you sure you want to perform this action?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmAction">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        class AdminDashboard {
            constructor() {
                this.currentPage = {
                    users: 1,
                    jobs: 1,
                    categories: 1
                };
                this.currentFilters = {
                    users: {},
                    jobs: {},
                    categories: {}
                };
                this.editingCategoryId = null;
                this.init();
            }

            init() {
                this.loadUser();
                this.bindEvents();
                this.loadDashboardStats();
                this.loadRecentActivities();
                this.showSection('dashboard');
            }

            bindEvents() {
                // Sidebar navigation
                document.querySelectorAll('.nav-link[data-section]').forEach(link => {
                    link.addEventListener('click', (e) => {
                        const section = e.target.dataset.section;
                        this.showSection(section);
                    });
                });

                // Sidebar toggle for mobile
                document.getElementById('sidebarToggle')?.addEventListener('click', () => {
                    document.getElementById('sidebar').classList.toggle('show');
                });

                // Search inputs
                document.getElementById('userSearch')?.addEventListener('input',
                    this.debounce(() => this.filterUsers(), 500)
                );
                document.getElementById('jobSearch')?.addEventListener('input',
                    this.debounce(() => this.filterJobs(), 500)
                );

                // Filter dropdowns
                document.getElementById('userRoleFilter')?.addEventListener('change', () => this.filterUsers());
                document.getElementById('userStatusFilter')?.addEventListener('change', () => this.filterUsers());
                document.getElementById('jobStatusFilter')?.addEventListener('change', () => this.filterJobs());

                // Category form
                document.getElementById('categoryForm')?.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.saveCategoryForm();
                });
            }

            showSection(section) {
                // Update navigation
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('active');
                });
                document.querySelector(`[data-section="${section}"]`)?.classList.add('active');

                // Update page title
                const titles = {
                    dashboard: 'Dashboard Overview',
                    users: 'User Management',
                    jobs: 'Job Management',
                    categories: 'Category Management',
                    reports: 'Reports & Analytics',
                    settings: 'Admin Settings'
                };
                document.getElementById('pageTitle').textContent = titles[section] || 'Admin Dashboard';

                // Show/hide sections
                document.querySelectorAll('.content-section').forEach(sec => {
                    sec.style.display = 'none';
                });
                document.getElementById(`${section}Section`).style.display = 'block';

                // Load section data
                switch (section) {
                    case 'users':
                        this.loadUsers();
                        break;
                    case 'jobs':
                        this.loadJobs();
                        break;
                    case 'categories':
                        this.loadCategories();
                        break;
                }
            }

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
                    document.getElementById('userName').textContent = 'Welcome, ' + data.name;
                } catch (error) {
                    console.error('Error loading user:', error);
                    this.showMessage('Failed to load user profile', 'error');
                    localStorage.removeItem('auth_token');
                    window.location.href = '/';
                }
            }

            async loadDashboardStats() {
                try {
                    const response = await this.fetchAPI('/api/v1/admin/stats');
                    this.renderStats(response);
                } catch (error) {
                    console.error('Error loading dashboard stats:', error);
                    this.showError('Failed to load dashboard statistics');
                }
            }

            renderStats(stats) {
                const statsGrid = document.getElementById('statsGrid');
                statsGrid.innerHTML = `
                    <div class="stat-card primary fade-in">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="stat-number">${stats.total_users || 0}</h3>
                                <p class="stat-label">Total Users</p>
                            </div>
                            <div class="stat-icon primary">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card info fade-in" style="animation-delay: 0.1s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="stat-number">${stats.total_programmers || 0}</h3>
                                <p class="stat-label">Programmers</p>
                            </div>
                            <div class="stat-icon info">
                                <i class="fas fa-code"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card warning fade-in" style="animation-delay: 0.2s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="stat-number">${stats.total_companies || 0}</h3>
                                <p class="stat-label">Companies</p>
                            </div>
                            <div class="stat-icon warning">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card success fade-in" style="animation-delay: 0.3s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="stat-number">${stats.active_jobs || 0}</h3>
                                <p class="stat-label">Active Jobs</p>
                            </div>
                            <div class="stat-icon success">
                                <i class="fas fa-briefcase"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card danger fade-in" style="animation-delay: 0.4s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="stat-number">${stats.suspicious_jobs || 0}</h3>
                                <p class="stat-label">Flagged Jobs</p>
                            </div>
                            <div class="stat-icon danger">
                                <i class="fas fa-flag"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card info fade-in" style="animation-delay: 0.5s;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="stat-number">${stats.total_categories || 0}</h3>
                                <p class="stat-label">Categories</p>
                            </div>
                            <div class="stat-icon info">
                                <i class="fas fa-tags"></i>
                            </div>
                        </div>
                    </div>
                `;
            }

            async loadRecentActivities() {
                try {
                    const response = await this.fetchAPI('/api/v1/admin/activities');
                    this.renderActivities(response);
                } catch (error) {
                    console.error('Error loading recent activities:', error);
                }
            }

            renderActivities(activities) {
                const container = document.getElementById('activitiesContainer');
                if (!activities || activities.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-4">
                            <p class="text-muted">No recent activities</p>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = activities.map(activity => {
                    const isUser = activity.type === 'user_registered';
                    const isCategory = activity.type === 'category_created';
                    const data = activity.data;

                    let icon, color, title, subtitle;

                    if (isUser) {
                        icon = 'fa-user-plus';
                        color = 'text-info';
                        title = `New ${data.role} registered: ${data.name}`;
                        subtitle = `${data.email} • ${this.formatTimeAgo(activity.created_at)}`;
                    } else if (isCategory) {
                        icon = 'fa-tag';
                        color = 'text-warning';
                        title = `New category created: ${data.name}`;
                        subtitle = this.formatTimeAgo(activity.created_at);
                    } else {
                        icon = 'fa-briefcase';
                        color = 'text-success';
                        title = `New job posted: ${data.title}`;
                        subtitle = `${data.company?.company_name || 'Unknown Company'} • ${this.formatTimeAgo(activity.created_at)}`;
                    }

                    return `
                        <div class="d-flex align-items-center p-3 border-bottom">
                            <div class="me-3">
                                <i class="fas ${icon} ${color} fa-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">${title}</div>
                                <small class="text-muted">${subtitle}</small>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            // Categories Management
            async loadCategories(page = 1) {
                this.showLoading('categories', true);
                try {
                    const params = new URLSearchParams({
                        page: page,
                        ...this.currentFilters.categories
                    });

                    const response = await this.fetchAPI(`/api/v1/admin/categories?${params}`);
                    this.renderCategories(response);
                    this.renderPagination('categories', response);
                } catch (error) {
                    console.error('Error loading categories:', error);
                    this.showError('Failed to load categories');
                } finally {
                    this.showLoading('categories', false);
                }
            }

            renderCategories(data) {
                const tbody = document.getElementById('categoriesTableBody');
                if (!data.data || data.data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <p class="text-muted mb-0">No categories found</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = data.data.map(category => `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    ${category.logo_url ?
                                        `<img src="${category.logo_url}" alt="${category.name}" class="category-logo">` :
                                        `<div class="category-logo-placeholder">${category.name.charAt(0).toUpperCase()}</div>`
                                    }
                                </div>
                                <div>
                                    <div class="fw-semibold">${category.name}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">${category.jobs_count} jobs</span>
                        </td>
                        <td>
                            <small class="text-muted">${this.formatDate(category.created_at)}</small>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-primary" onclick="adminDashboard.editCategory(${category.id})"
                                        title="Edit Category">
                                    <i class="fas fa-edit"></i>
                                </button>
                                ${category.can_be_deleted ? `
                                    <button class="btn-action btn-danger" onclick="adminDashboard.deleteCategory(${category.id})"
                                            title="Delete Category">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                ` : `
                                    <button class="btn-action btn-secondary" disabled title="Cannot delete - has jobs">
                                        <i class="fas fa-lock"></i>
                                    </button>
                                `}
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            openCategoryModal(category = null) {
                this.editingCategoryId = category ? category.id : null;
                const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
                const form = document.getElementById('categoryForm');
                const title = document.getElementById('categoryModalTitle');
                const currentLogoContainer = document.getElementById('currentLogoContainer');

                // Reset form
                form.reset();
                document.getElementById('removeLogo').checked = false;

                if (category) {
                    // Edit mode
                    title.textContent = 'Edit Category';
                    document.getElementById('categoryName').value = category.name;

                    if (category.logo_url) {
                        document.getElementById('currentLogo').src = category.logo_url;
                        currentLogoContainer.style.display = 'block';
                    } else {
                        currentLogoContainer.style.display = 'none';
                    }
                } else {
                    // Add mode
                    title.textContent = 'Add Category';
                    currentLogoContainer.style.display = 'none';
                }

                modal.show();
            }

            async editCategory(id) {
                try {
                    const category = await this.fetchAPI(`/api/v1/admin/categories/${id}`);
                    this.openCategoryModal(category);
                } catch (error) {
                    console.error('Error loading category details:', error);
                    this.showError('Failed to load category details');
                }
            }

            async saveCategoryForm() {
                const form = document.getElementById('categoryForm');
                const formData = new FormData(form);
                const submitBtn = document.getElementById('categorySubmitBtn');
                const spinner = submitBtn.querySelector('.spinner-border');

                try {
                    // Show loading
                    submitBtn.disabled = true;
                    spinner.classList.remove('d-none');

                    let url, method;
                    if (this.editingCategoryId) {
                        url = `/api/v1/admin/categories/${this.editingCategoryId}`;
                        method = 'POST'; // Laravel expects POST with _method for file uploads
                        formData.append('_method', 'PUT');
                    } else {
                        url = '/api/v1/admin/categories';
                        method = 'POST';
                    }

                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            'Authorization': 'Bearer ' + localStorage.getItem('auth_token'),
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.message || 'Failed to save category');
                    }

                    const data = await response.json();
                    this.showSuccess(data.message);

                    // Close modal and refresh
                    bootstrap.Modal.getInstance(document.getElementById('categoryModal')).hide();
                    this.loadCategories(this.currentPage.categories);
                    this.loadDashboardStats(); // Refresh stats

                } catch (error) {
                    console.error('Error saving category:', error);
                    this.showError(error.message || 'Failed to save category');
                } finally {
                    // Hide loading
                    submitBtn.disabled = false;
                    spinner.classList.add('d-none');
                }
            }

            async deleteCategory(id) {
                this.confirmAction(
                    'Delete Category',
                    'Are you sure you want to delete this category? This action cannot be undone.',
                    async () => {
                        try {
                            await this.fetchAPI(`/api/v1/admin/categories/${id}`, {
                                method: 'DELETE'
                            });
                            this.showSuccess('Category deleted successfully');
                            this.loadCategories(this.currentPage.categories);
                            this.loadDashboardStats(); // Refresh stats
                        } catch (error) {
                            console.error('Error deleting category:', error);
                            this.showError('Failed to delete category');
                        }
                    }
                );
            }

            // Users Management (simplified)
            async loadUsers(page = 1) {
                this.showLoading('users', true);
                try {
                    const params = new URLSearchParams({
                        page: page,
                        ...this.currentFilters.users
                    });

                    const response = await this.fetchAPI(`/api/v1/admin/users?${params}`);
                    this.renderUsers(response);
                    this.renderPagination('users', response);
                } catch (error) {
                    console.error('Error loading users:', error);
                    this.showError('Failed to load users');
                } finally {
                    this.showLoading('users', false);
                }
            }

            renderUsers(data) {
                const tbody = document.getElementById('usersTableBody');
                if (!data.data || data.data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="text-muted mb-0">No users found</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = data.data.map(user => `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                                         style="width: 40px; height: 40px; background: var(--primary-gradient) !important;">
                                        <span class="text-white fw-bold">${user.name.charAt(0).toUpperCase()}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-semibold">${user.name}</div>
                                    <small class="text-muted">${user.email}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="role-badge ${user.role}">${user.role}</span>
                        </td>
                        <td>
                            <span class="status-badge ${user.is_suspended ? 'suspended' : 'active'}">
                                ${user.is_suspended ? 'Suspended' : 'Active'}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">${this.formatDate(user.created_at)}</small>
                        </td>
                        <td>
                            <div class="action-buttons">
                                ${user.role !== 'admin' ? `
                                    <button class="btn-action ${user.is_suspended ? 'btn-success' : 'btn-warning'}"
                                            onclick="adminDashboard.toggleUserSuspension(${user.id})"
                                            title="${user.is_suspended ? 'Reactivate' : 'Suspend'} User">
                                        <i class="fas ${user.is_suspended ? 'fa-check' : 'fa-ban'}"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            // Jobs Management (simplified)
            async loadJobs(page = 1) {
                this.showLoading('jobs', true);
                try {
                    const params = new URLSearchParams({
                        page: page,
                        ...this.currentFilters.jobs
                    });

                    const response = await this.fetchAPI(`/api/v1/admin/jobs?${params}`);
                    this.renderJobs(response);
                    this.renderPagination('jobs', response);
                } catch (error) {
                    console.error('Error loading jobs:', error);
                    this.showError('Failed to load jobs');
                } finally {
                    this.showLoading('jobs', false);
                }
            }

            renderJobs(data) {
                const tbody = document.getElementById('jobsTableBody');
                if (!data.data || data.data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted mb-0">No jobs found</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = data.data.map(job => `
                    <tr>
                        <td>
                            <div>
                                <div class="fw-semibold">${job.title}</div>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>${job.location || 'Remote'}
                                </small>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold">${job.company?.company_name || 'Unknown'}</div>
                        </td>
                        <td>
                            ${job.category_display ?
                                `<span class="badge bg-secondary">${job.category_display}</span>` :
                                job.category ?
                                    `<span class="badge bg-light text-dark">${job.category}</span>` :
                                    '<span class="badge bg-light text-muted">No Category</span>'
                            }
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="status-badge ${job.status}">${job.status}</span>
                                ${job.is_flagged ? '<span class="status-badge flagged">Flagged</span>' : ''}
                            </div>
                        </td>
                        <td>
                            <small class="text-muted">${this.formatDate(job.created_at)}</small>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action ${job.is_flagged ? 'btn-warning' : 'btn-secondary'}"
                                        onclick="adminDashboard.toggleJobFlag(${job.id})"
                                        title="${job.is_flagged ? 'Unflag' : 'Flag'} Job">
                                    <i class="fas fa-flag"></i>
                                </button>
                                <button class="btn-action btn-danger" onclick="adminDashboard.deleteJob(${job.id})"
                                        title="Delete Job">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            // User Actions
            async toggleUserSuspension(userId) {
                this.confirmAction(
                    'Toggle User Status',
                    'Are you sure you want to change this user\'s status?',
                    async () => {
                        try {
                            await this.fetchAPI(`/api/v1/admin/users/${userId}/toggle-suspension`, {
                                method: 'PATCH'
                            });
                            this.showSuccess('User status updated successfully');
                            this.loadUsers(this.currentPage.users);
                        } catch (error) {
                            console.error('Error toggling user suspension:', error);
                            this.showError('Failed to update user status');
                        }
                    }
                );
            }

            // Job Actions
            async toggleJobFlag(jobId) {
                try {
                    await this.fetchAPI(`/api/v1/admin/jobs/${jobId}/toggle-flag`, {
                        method: 'PATCH'
                    });
                    this.showSuccess('Job flag status updated');
                    this.loadJobs(this.currentPage.jobs);
                } catch (error) {
                    console.error('Error toggling job flag:', error);
                    this.showError('Failed to update job flag status');
                }
            }

            async deleteJob(jobId) {
                this.confirmAction(
                    'Delete Job',
                    'Are you sure you want to delete this job posting? This action cannot be undone.',
                    async () => {
                        try {
                            await this.fetchAPI(`/api/v1/admin/jobs/${jobId}`, {
                                method: 'DELETE'
                            });
                            this.showSuccess('Job deleted successfully');
                            this.loadJobs(this.currentPage.jobs);
                        } catch (error) {
                            console.error('Error deleting job:', error);
                            this.showError('Failed to delete job');
                        }
                    }
                );
            }

            // Filtering
            filterUsers() {
                this.currentFilters.users = {
                    search: document.getElementById('userSearch').value,
                    role: document.getElementById('userRoleFilter').value,
                    status: document.getElementById('userStatusFilter').value
                };
                this.currentPage.users = 1;
                this.loadUsers(1);
            }

            filterJobs() {
                this.currentFilters.jobs = {
                    search: document.getElementById('jobSearch').value,
                    status: document.getElementById('jobStatusFilter').value
                };
                this.currentPage.jobs = 1;
                this.loadJobs(1);
            }

            // Pagination
            renderPagination(type, data) {
                const container = document.getElementById(`${type}Pagination`);
                if (data.last_page <= 1) {
                    container.innerHTML = '';
                    return;
                }

                let html = '<nav><ul class="pagination justify-content-center">';

                // Previous
                if (data.current_page > 1) {
                    html += `
                        <li class="page-item">
                            <a class="page-link" href="#" onclick="adminDashboard.loadPage('${type}', ${data.current_page - 1})">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    `;
                }

                // Pages
                const start = Math.max(1, data.current_page - 2);
                const end = Math.min(data.last_page, data.current_page + 2);

                for (let i = start; i <= end; i++) {
                    html += `
                        <li class="page-item ${i === data.current_page ? 'active' : ''}">
                            <a class="page-link" href="#" onclick="adminDashboard.loadPage('${type}', ${i})">${i}</a>
                        </li>
                    `;
                }

                // Next
                if (data.current_page < data.last_page) {
                    html += `
                        <li class="page-item">
                            <a class="page-link" href="#" onclick="adminDashboard.loadPage('${type}', ${data.current_page + 1})">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    `;
                }

                html += '</ul></nav>';
                container.innerHTML = html;
            }

            loadPage(type, page) {
                this.currentPage[type] = page;
                if (type === 'users') {
                    this.loadUsers(page);
                } else if (type === 'jobs') {
                    this.loadJobs(page);
                } else if (type === 'categories') {
                    this.loadCategories(page);
                }
            }

            // Utility Functions
            async fetchAPI(url, options = {}) {
                const token = localStorage.getItem('auth_token');
                const defaultOptions = {
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                };

                const response = await fetch(url, {
                    ...defaultOptions,
                    ...options
                });

                if (!response.ok) {
                    if (response.status === 401) {
                        localStorage.removeItem('auth_token');
                        window.location.href = '/login';
                        return;
                    }
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                return await response.json();
            }

            showLoading(type, show) {
                const loader = document.getElementById(`${type}Loading`);
                if (show) {
                    loader.classList.add('show');
                } else {
                    loader.classList.remove('show');
                }
            }

            confirmAction(title, message, callback) {
                document.getElementById('confirmTitle').textContent = title;
                document.getElementById('confirmMessage').textContent = message;

                const confirmButton = document.getElementById('confirmAction');
                confirmButton.onclick = () => {
                    callback();
                    bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();
                };

                new bootstrap.Modal(document.getElementById('confirmModal')).show();
            }

            showSuccess(message) {
                this.showToast(message, 'success');
            }

            showError(message) {
                this.showToast(message, 'error');
            }

            showToast(message, type = 'info') {
                const toastId = 'toast-' + Date.now();
                const bgClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-primary';

                const toastHTML = `
                    <div class="toast align-items-center text-white ${bgClass} border-0" role="alert" id="${toastId}">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} me-2"></i>
                                ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                `;

                let toastContainer = document.getElementById('toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.id = 'toast-container';
                    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }

                toastContainer.insertAdjacentHTML('beforeend', toastHTML);

                const toastElement = document.getElementById(toastId);
                const toast = new bootstrap.Toast(toastElement, {
                    delay: 4000
                });
                toast.show();

                toastElement.addEventListener('hidden.bs.toast', () => {
                    toastElement.remove();
                });
            }

            formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            }

            formatTimeAgo(dateString) {
                const date = new Date(dateString);
                const now = new Date();
                const diffTime = Math.abs(now - date);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (diffDays === 1) return 'Yesterday';
                if (diffDays < 7) return `${diffDays} days ago`;
                if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
                return this.formatDate(dateString);
            }

            debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Refresh methods
            async refreshActivities() {
                await this.loadRecentActivities();
                this.showSuccess('Activities refreshed');
            }
        }

        // Global functions
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('/api/v1/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('auth_token'),
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).finally(() => {
                    localStorage.removeItem('auth_token');
                    window.location.href = '/login';
                });
            }
        }

        function refreshActivities() {
            window.adminDashboard.refreshActivities();
        }

        function openCategoryModal() {
            window.adminDashboard.openCategoryModal();
        }

        // Initialize dashboard when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            const token = localStorage.getItem('auth_token');
            if (!token) {
                window.location.href = '/login';
                return;
            }

            // Initialize admin dashboard
            window.adminDashboard = new AdminDashboard();

            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl/Cmd + R to refresh current section
                if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                    e.preventDefault();
                    const activeSection = document.querySelector('.nav-link.active').dataset.section;
                    if (activeSection === 'dashboard') {
                        adminDashboard.loadDashboardStats();
                        adminDashboard.loadRecentActivities();
                    } else if (activeSection === 'users') {
                        adminDashboard.loadUsers(adminDashboard.currentPage.users);
                    } else if (activeSection === 'jobs') {
                        adminDashboard.loadJobs(adminDashboard.currentPage.jobs);
                    } else if (activeSection === 'categories') {
                        adminDashboard.loadCategories(adminDashboard.currentPage.categories);
                    }
                }

                // Escape to close modals
                if (e.key === 'Escape') {
                    const modals = document.querySelectorAll('.modal.show');
                    modals.forEach(modal => {
                        bootstrap.Modal.getInstance(modal)?.hide();
                    });
                }
            });

            // Auto-refresh dashboard stats every 5 minutes
            setInterval(() => {
                if (document.querySelector('.nav-link.active').dataset.section === 'dashboard') {
                    adminDashboard.loadDashboardStats();
                    adminDashboard.loadRecentActivities();
                }
            }, 5 * 60 * 1000);

            // Handle window resize for responsive sidebar
            window.addEventListener('resize', function() {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');

                if (window.innerWidth <= 768) {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                } else {
                    sidebar.classList.remove('collapsed', 'show');
                    mainContent.classList.remove('expanded');
                }
            });

            // Trigger resize event on load
            window.dispatchEvent(new Event('resize'));
        });
    </script>
</body>
</html>
