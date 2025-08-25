<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Profile - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #FFFFFF 0%, #F5F5F5 50%, #ff6600 100%);
            min-height: 100vh;
            color: #1A1A1A;
        }

        .custom-card {
            background-color: #FFFFFF;
            border: 1px solid #E5E5E5;
            box-shadow: 0 10px 25px rgba(26, 26, 26, 0.1);
        }

        .custom-input, .custom-select {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #1A1A1A;
            transition: all 0.2s ease;
        }

        .custom-input:focus, .custom-select:focus {
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
            background-color: #FFFFFF;
            color: #1A1A1A;
        }

        .custom-input.error, .custom-select.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.25);
        }

        .custom-input.success, .custom-select.success {
            border-color: #22c55e;
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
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

        .btn-orange:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
            color: white;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #ff6600;
        }

        .avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: bold;
            border: 4px solid #ff6600;
        }

        .progress-bar {
            height: 8px;
            background: #E5E5E5;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #ff6600, #ff8533);
            transition: width 0.5s ease;
        }

        .info-card {
            border-left: 4px solid #ff6600;
            background: rgba(255, 102, 0, 0.05);
        }

        .section-divider {
            border-color: #E5E5E5;
        }

        .alert-success {
            background-color: rgba(34, 197, 94, 0.1);
            border-color: rgba(34, 197, 94, 0.3);
            color: #16a34a;
        }

        .alert-error {
            background-color: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
            color: #dc2626;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #E5E5E5;
            border-top: 4px solid #ff6600;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .dropdown-loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .file-upload-area {
            border: 2px dashed #E5E5E5;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: #ff6600;
            background: rgba(255, 102, 0, 0.05);
        }

        .file-upload-area.dragover {
            border-color: #ff6600;
            background: rgba(255, 102, 0, 0.1);
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="text-center">
            <div class="spinner"></div>
            <p class="mt-4 text-lg font-medium">Loading...</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <span class="text-2xl font-bold bg-gradient-to-r from-orange-500 to-orange-600 bg-clip-text text-transparent">
                            DevJobs
                        </span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md font-medium">Dashboard</a>
                    <a href="/" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md font-medium">Home</a>
                    <button id="logoutBtn" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md font-medium">Logout</button>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Profile Header -->
        <div class="custom-card rounded-lg p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
                    <p class="text-gray-600 mt-1">Manage your account information and preferences</p>
                </div>
                <div class="text-center">
                    <div class="profile-completion mb-2">
                        <div class="text-sm font-medium text-gray-700 mb-1">Profile Completeness</div>
                        <div class="progress-bar">
                            <div class="progress-fill" id="profileProgress" style="width: 0%"></div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1" id="profilePercentage">0%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer" class="mb-6"></div>

        <!-- Profile Picture Section -->
        <div class="custom-card rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Profile Picture</h2>
            <div class="flex items-center space-x-6">
                <div class="flex-shrink-0">
                    <img id="currentAvatar" class="profile-avatar hidden" src="" alt="Profile Picture">
                    <div id="avatarPlaceholder" class="avatar-placeholder">
                        <span id="avatarInitial">U</span>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="file-upload-area p-6 text-center" id="uploadArea">
                        <input type="file" id="avatarInput" class="hidden" accept="image/*">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="mt-2">
                            <p class="text-sm text-gray-600">
                                <span class="font-medium text-orange-600 hover:text-orange-500 cursor-pointer">Click to upload</span>
                                or drag and drop
                            </p>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="custom-card rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Personal Information</h2>
            <form id="personalInfoForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required
                               class="custom-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" readonly
                               class="custom-input w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" id="phone" name="phone"
                               class="custom-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2"
                               placeholder="+62 812 3456 7890">
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            Account Type
                        </label>
                        <input type="text" id="role" name="role" readonly
                               class="custom-input w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="btn-orange px-6 py-2 rounded-md font-medium">
                        Update Personal Info
                    </button>
                </div>
            </form>
        </div>

        <!-- Address Information -->
        <div class="custom-card rounded-lg p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Address Information</h2>
                <div id="addressStatus" class="flex items-center">
                    <div class="w-3 h-3 rounded-full mr-2 bg-red-500" id="addressStatusDot"></div>
                    <span class="text-sm font-medium text-red-600" id="addressStatusText">Incomplete</span>
                </div>
            </div>

            <div class="info-card border rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <svg class="flex-shrink-0 h-5 w-5 text-orange-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="ml-3">
                        <p class="text-sm text-gray-700">
                            <strong>Important:</strong> Complete address information is required to view job details and apply for positions.
                            Only <span class="font-semibold text-orange-600">Province and City/Regency</span> are mandatory.
                        </p>
                    </div>
                </div>
            </div>

            <form id="addressForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Province <span class="text-red-500">*</span>
                        </label>
                        <select id="provinsi" name="provinsi" required
                                class="custom-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2">
                            <option value="">Select Province</option>
                        </select>
                    </div>
                    <div>
                        <label for="kabupaten" class="block text-sm font-medium text-gray-700 mb-2">
                            City/Regency <span class="text-red-500">*</span>
                        </label>
                        <select id="kabupaten" name="kabupaten" required disabled
                                class="custom-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2">
                            <option value="">Select City/Regency</option>
                        </select>
                    </div>
                    <div>
                        <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-2">
                            District <span class="text-gray-400">(Optional)</span>
                        </label>
                        <select id="kecamatan" name="kecamatan" disabled
                                class="custom-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2">
                            <option value="">Select District</option>
                        </select>
                    </div>
                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">
                            Postal Code <span class="text-gray-400">(Optional)</span>
                        </label>
                        <input type="text" id="postal_code" name="postal_code"
                               class="custom-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2"
                               placeholder="12345">
                    </div>
                </div>
                <div class="mt-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Detailed Address <span class="text-gray-400">(Optional)</span>
                    </label>
                    <textarea id="address" name="address" rows="3"
                              class="custom-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2"
                              placeholder="Street name, house number, building name, etc."></textarea>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="btn-orange px-6 py-2 rounded-md font-medium">
                        Update Address
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Actions -->
        <div class="custom-card rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Account Actions</h2>
            <div class="space-y-4">
                <button class="w-full sm:w-auto px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">
                    Change Password
                </button>
                <button class="w-full sm:w-auto px-6 py-2 border border-red-300 rounded-md text-red-700 hover:bg-red-50 font-medium ml-0 sm:ml-3">
                    Delete Account
                </button>
            </div>
        </div>
    </div>

    <script>
        class ProfileManager {
            constructor() {
                this.user = null;
                this.provinces = [];
                this.cities = [];
                this.districts = [];
                this.isLoading = false;

                this.init();
            }

            async init() {
                await this.loadUserProfile();
                await this.loadProvinces();
                this.bindEvents();
                this.calculateProfileCompletion();
            }

            async loadUserProfile() {
                this.showLoading('Loading profile...');
                try {
                    const response = await fetch('/api/v1/profile', {
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        if (response.status === 401) {
                            localStorage.removeItem('auth_token');
                            window.location.href = '/login';
                            return;
                        }
                        throw new Error('Failed to load profile');
                    }

                    this.user = await response.json();
                    this.populateProfileData();
                    this.updateAddressStatus();
                } catch (error) {
                    this.showAlert('Failed to load profile. Please refresh the page.', 'error');
                    console.error('Profile load error:', error);
                } finally {
                    this.hideLoading();
                }
            }

            populateProfileData() {
                // Personal Info
                document.getElementById('name').value = this.user.name || '';
                document.getElementById('email').value = this.user.email || '';
                document.getElementById('phone').value = this.user.phone || '';
                document.getElementById('role').value = this.formatRole(this.user.role);

                // Avatar
                if (this.user.avatar) {
                    document.getElementById('currentAvatar').src = this.user.avatar;
                    document.getElementById('currentAvatar').classList.remove('hidden');
                    document.getElementById('avatarPlaceholder').classList.add('hidden');
                } else {
                    document.getElementById('avatarInitial').textContent =
                        (this.user.name || 'U').charAt(0).toUpperCase();
                }

                // Address Info
                if (this.user.provinsi) {
                    // Will be populated after provinces are loaded
                    setTimeout(() => this.selectProvince(this.user.provinsi), 500);
                }
                if (this.user.kabupaten) {
                    setTimeout(() => this.selectCity(this.user.kabupaten), 1000);
                }
                if (this.user.kecamatan) {
                    setTimeout(() => this.selectDistrict(this.user.kecamatan), 1500);
                }
                document.getElementById('address').value = this.user.address || '';
                document.getElementById('postal_code').value = this.user.postal_code || '';
            }

            formatRole(role) {
                const roles = {
                    'employee': 'Employee',
                    'company': 'Company',
                    'admin': 'Administrator'
                };
                return roles[role] || role;
            }

            async loadProvinces() {
                try {
                    const response = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                    this.provinces = await response.json();
                    this.populateProvinces();
                } catch (error) {
                    console.error('Failed to load provinces:', error);
                    this.showAlert('Failed to load province data', 'error');
                }
            }

            populateProvinces() {
                const select = document.getElementById('provinsi');
                select.innerHTML = '<option value="">Select Province</option>';

                this.provinces.forEach(province => {
                    const option = document.createElement('option');
                    option.value = province.name;
                    option.textContent = province.name;
                    option.dataset.id = province.id;
                    select.appendChild(option);
                });
            }

            async loadCities(provinceId, provinceName) {
                if (!provinceId) return;

                const kabupatenSelect = document.getElementById('kabupaten');
                kabupatenSelect.classList.add('dropdown-loading');
                kabupatenSelect.disabled = true;

                try {
                    const response = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`);
                    this.cities = await response.json();

                    kabupatenSelect.innerHTML = '<option value="">Select City/Regency</option>';
                    this.cities.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city.name;
                        option.textContent = city.name;
                        option.dataset.id = city.id;
                        kabupatenSelect.appendChild(option);
                    });

                    kabupatenSelect.disabled = false;
                } catch (error) {
                    console.error('Failed to load cities:', error);
                    this.showAlert('Failed to load city data', 'error');
                } finally {
                    kabupatenSelect.classList.remove('dropdown-loading');
                }
            }

            async loadDistricts(cityId, cityName) {
                if (!cityId) return;

                const kecamatanSelect = document.getElementById('kecamatan');
                kecamatanSelect.classList.add('dropdown-loading');
                kecamatanSelect.disabled = true;

                try {
                    const response = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${cityId}.json`);
                    this.districts = await response.json();

                    kecamatanSelect.innerHTML = '<option value="">Select District</option>';
                    this.districts.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.name;
                        option.textContent = district.name;
                        option.dataset.id = district.id;
                        kecamatanSelect.appendChild(option);
                    });

                    kecamatanSelect.disabled = false;
                } catch (error) {
                    console.error('Failed to load districts:', error);
                    this.showAlert('Failed to load district data', 'error');
                } finally {
                    kecamatanSelect.classList.remove('dropdown-loading');
                }
            }

            selectProvince(provinceName) {
                const select = document.getElementById('provinsi');
                select.value = provinceName;

                const selectedOption = select.querySelector(`option[value="${provinceName}"]`);
                if (selectedOption) {
                    const provinceId = selectedOption.dataset.id;
                    this.loadCities(provinceId, provinceName);
                }
            }

            selectCity(cityName) {
                const select = document.getElementById('kabupaten');
                select.value = cityName;

                const selectedOption = select.querySelector(`option[value="${cityName}"]`);
                if (selectedOption) {
                    const cityId = selectedOption.dataset.id;
                    this.loadDistricts(cityId, cityName);
                }
            }

            selectDistrict(districtName) {
                const select = document.getElementById('kecamatan');
                select.value = districtName;
            }

            bindEvents() {
                // Province change
                document.getElementById('provinsi').addEventListener('change', (e) => {
                    const provinceName = e.target.value;
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const provinceId = selectedOption.dataset.id;

                    // Reset dependent dropdowns
                    document.getElementById('kabupaten').innerHTML = '<option value="">Select City/Regency</option>';
                    document.getElementById('kecamatan').innerHTML = '<option value="">Select District</option>';
                    document.getElementById('kabupaten').disabled = !provinceName;
                    document.getElementById('kecamatan').disabled = true;

                    if (provinceName && provinceId) {
                        this.loadCities(provinceId, provinceName);
                    }

                    this.updateAddressStatus();
                });

                // City change
                document.getElementById('kabupaten').addEventListener('change', (e) => {
                    const cityName = e.target.value;
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const cityId = selectedOption.dataset.id;

                    // Reset district dropdown
                    document.getElementById('kecamatan').innerHTML = '<option value="">Select District</option>';
                    document.getElementById('kecamatan').disabled = !cityName;

                    if (cityName && cityId) {
                        this.loadDistricts(cityId, cityName);
                    }

                    this.updateAddressStatus();
                });

                // District change
                document.getElementById('kecamatan').addEventListener('change', () => {
                    this.updateAddressStatus();
                });

                // Form submissions
                document.getElementById('personalInfoForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.updatePersonalInfo();
                });

                document.getElementById('addressForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.updateAddress();
                });

                // Avatar upload
                document.getElementById('uploadArea').addEventListener('click', () => {
                    document.getElementById('avatarInput').click();
                });

                document.getElementById('avatarInput').addEventListener('change', (e) => {
                    this.handleAvatarUpload(e.target.files[0]);
                });

                // Drag and drop
                const uploadArea = document.getElementById('uploadArea');

                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragover');
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');

                    const files = e.dataTransfer.files;
                    if (files.length > 0 && files[0].type.startsWith('image/')) {
                        this.handleAvatarUpload(files[0]);
                    }
                });

                // Logout
                document.getElementById('logoutBtn').addEventListener('click', this.logout);
            }

            async updatePersonalInfo() {
                const formData = new FormData();
                formData.append('name', document.getElementById('name').value);
                formData.append('phone', document.getElementById('phone').value);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                this.showLoading('Updating personal information...');

                try {
                    const response = await fetch('/api/v1/profile', {
                        method: 'PUT',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        this.user = result.user;
                        this.showAlert('Personal information updated successfully!', 'success');
                        this.calculateProfileCompletion();
                    } else {
                        throw new Error(result.message || 'Update failed');
                    }
                } catch (error) {
                    this.showAlert('Failed to update personal information: ' + error.message, 'error');
                } finally {
                    this.hideLoading();
                }
            }

            async updateAddress() {
                const formData = new FormData();
                formData.append('_method', 'PUT')
                formData.append('provinsi', document.getElementById('provinsi').value);
                formData.append('kabupaten', document.getElementById('kabupaten').value);
                formData.append('kecamatan', document.getElementById('kecamatan').value);
                formData.append('address', document.getElementById('address').value);
                formData.append('postal_code', document.getElementById('postal_code').value);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                // Validate required fields
                if (!formData.get('provinsi') || !formData.get('kabupaten')) {
                    this.showAlert('Province and City/Regency are required!', 'error');
                    return;
                }

                this.showLoading('Updating address...');

                try {
                    const response = await fetch('/api/v1/profile/address', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        this.user = result.user;
                        this.showAlert('Address updated successfully!', 'success');
                        this.updateAddressStatus();
                        this.calculateProfileCompletion();
                    } else {
                        throw new Error(result.message || 'Update failed');
                    }
                } catch (error) {
                    this.showAlert('Failed to update address: ' + error.message, 'error');
                } finally {
                    this.hideLoading();
                }
            }

            async handleAvatarUpload(file) {
                if (!file) return;

                // Validate file
                if (!file.type.startsWith('image/')) {
                    this.showAlert('Please select a valid image file', 'error');
                    return;
                }

                if (file.size > 10 * 1024 * 1024) { // 10MB
                    this.showAlert('File size must be less than 10MB', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('avatar', file);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                this.showLoading('Uploading avatar...');

                try {
                    const response = await fetch('/api/v1/profile', {
                        method: 'PUT',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        this.user = result.user;

                        // Update avatar display
                        if (this.user.avatar) {
                            document.getElementById('currentAvatar').src = this.user.avatar;
                            document.getElementById('currentAvatar').classList.remove('hidden');
                            document.getElementById('avatarPlaceholder').classList.add('hidden');
                        }

                        this.showAlert('Avatar updated successfully!', 'success');
                        this.calculateProfileCompletion();
                    } else {
                        throw new Error(result.message || 'Upload failed');
                    }
                } catch (error) {
                    this.showAlert('Failed to upload avatar: ' + error.message, 'error');
                } finally {
                    this.hideLoading();
                }
            }

            updateAddressStatus() {
                const provinsi = document.getElementById('provinsi').value;
                const kabupaten = document.getElementById('kabupaten').value;

                const isComplete = provinsi && kabupaten;
                const statusDot = document.getElementById('addressStatusDot');
                const statusText = document.getElementById('addressStatusText');

                if (isComplete) {
                    statusDot.className = 'w-3 h-3 rounded-full mr-2 bg-green-500';
                    statusText.className = 'text-sm font-medium text-green-600';
                    statusText.textContent = 'Complete';
                } else {
                    statusDot.className = 'w-3 h-3 rounded-full mr-2 bg-red-500';
                    statusText.className = 'text-sm font-medium text-red-600';
                    statusText.textContent = 'Incomplete';
                }
            }

            calculateProfileCompletion() {
                let completedFields = 0;
                let totalFields = 5; // name, email, phone, province, city

                // Check required fields
                if (this.user?.name) completedFields++;
                if (this.user?.email) completedFields++; // Always present
                if (this.user?.phone) completedFields++;
                if (this.user?.provinsi) completedFields++;
                if (this.user?.kabupaten) completedFields++;

                const percentage = Math.round((completedFields / totalFields) * 100);

                document.getElementById('profileProgress').style.width = percentage + '%';
                document.getElementById('profilePercentage').textContent = percentage + '%';
            }

            showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alertContainer');
                const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
                const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

                alertContainer.innerHTML = `
                    <div class="${alertClass} border rounded-md p-4 mb-4">
                        <div class="flex items-center">
                            <i class="fas ${iconClass} mr-3"></i>
                            <span>${message}</span>
                        </div>
                    </div>
                `;

                // Auto hide after 5 seconds
                setTimeout(() => {
                    alertContainer.innerHTML = '';
                }, 5000);

                // Scroll to top to show alert
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            showLoading(message = 'Loading...') {
                const overlay = document.getElementById('loadingOverlay');
                const text = overlay.querySelector('p');
                text.textContent = message;
                overlay.style.display = 'flex';
            }

            hideLoading() {
                document.getElementById('loadingOverlay').style.display = 'none';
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
                } catch (e) {
                    console.error('Logout error', e);
                } finally {
                    localStorage.removeItem('auth_token');
                    window.location.href = '/login';
                }
            }
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            new ProfileManager();
        });
    </script>
</body>
</html>
