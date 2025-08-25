<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #FFFFFF 0%, #F5F5F5 50%, #ff6600 100%);
            min-height: 100vh;
        }

        .custom-card {
            background-color: #FFFFFF;
            border: 1px solid #E5E5E5;
            box-shadow: 0 10px 25px rgba(26, 26, 26, 0.1);
        }

        .custom-input {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #1A1A1A;
            transition: all 0.2s ease;
        }

        .custom-input:focus {
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
            background-color: #FFFFFF;
            color: #1A1A1A;
        }

        .custom-input.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.25);
        }

        .custom-input.success {
            border-color: #22c55e;
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
        }

        .custom-input::placeholder {
            color: #666666;
        }

        .btn-orange {
            background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
            border: none;
        }

        .btn-orange:hover {
            background: linear-gradient(135deg, #e55a00 0%, #ff6600 100%);
        }

        .btn-orange:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
        }

        .logo-bg {
            background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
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

        .text-custom {
            color: #666666;
        }

        .text-custom-muted {
            color: #999999;
        }

        .btn-custom-secondary {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #1A1A1A;
        }

        .btn-custom-secondary:hover {
            background-color: #F5F5F5;
            border-color: #D5D5D5;
            color: #1A1A1A;
        }

        .text-primary {
            color: #1A1A1A;
        }

        .text-secondary {
            color: #666666;
        }

        .divider-line {
            border-color: #E5E5E5;
        }

        .checkbox-custom {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #ff6600;
        }

        .checkbox-custom:focus {
            ring-color: #ff6600;
        }

        .error-message {
            font-size: 0.875rem;
            color: #ef4444;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
        }

        .success-message {
            font-size: 0.875rem;
            color: #22c55e;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
        }

        .validation-icon {
            width: 1rem;
            height: 1rem;
            margin-right: 0.25rem;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="text-center">
            <!-- Logo placeholder - replace with your actual logo -->
            <div class="mx-auto h-12 w-12 logo-bg rounded-lg flex items-center justify-center">
                <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-primary">
                Sign in to your account
            </h2>
            <p class="mt-2 text-sm text-secondary">
                Welcome back! Please enter your credentials
            </p>
        </div>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="custom-card py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <!-- Alert Messages -->
            <div id="alertContainer" class="mb-6"></div>

            <form id="loginForm" class="space-y-6" method="POST">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-primary">
                        Email address <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your email address">
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <svg id="emailSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <svg id="emailErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div id="emailError" class="error-message hidden"></div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-primary">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="custom-input appearance-none block w-full px-3 py-2 pr-20 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your password">
                        <div class="absolute inset-y-0 right-0 flex items-center">
                            <div class="pr-1">
                                <svg id="passwordSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <svg id="passwordErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <button type="button" id="togglePassword" class="pr-3 text-custom hover:text-primary focus:outline-none">
                                <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg id="eyeOffIcon" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div id="passwordError" class="error-message hidden"></div>
                </div>

                <!-- Remember me & Forgot password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember_me" type="checkbox"
                               class="checkbox-custom h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                        <label for="remember_me" class="ml-2 block text-sm text-primary">
                            Remember me
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-orange-600 hover:text-orange-500">
                            Forgot your password?
                        </a>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="submitBtn"
                            class="btn-orange group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg id="lockIcon" class="h-5 w-5 text-orange-200 group-hover:text-orange-100" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            <svg id="loadingIcon" class="hidden h-5 w-5 text-orange-200 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        <span id="btnText">Sign in</span>
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t divider-line"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-secondary">Don't have an account?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('register') }}"
                       class="btn-custom-secondary w-full flex justify-center py-2 px-4 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200">
                        Create new account
                    </a>
                </div>
            </div>
        </div>

        <!-- Role Badge (will be shown after successful login for demo) -->
        <div id="roleBadge" class="hidden mt-4 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-50 text-green-700 border border-green-200">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span id="roleText">Logged in successfully</span>
            </span>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Validation functions
            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email) && email.length <= 255;
            }

            function validatePassword(password) {
                return password.length >= 8;
            }

            function showFieldError(fieldId, message) {
                const field = $(`#${fieldId}`);
                const errorDiv = $(`#${fieldId}Error`);
                const successIcon = $(`#${fieldId}SuccessIcon`);
                const errorIcon = $(`#${fieldId}ErrorIcon`);

                field.removeClass('success').addClass('error');
                errorDiv.html(`
                    <svg class="validation-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    ${message}
                `).removeClass('hidden');

                successIcon.addClass('hidden');
                errorIcon.removeClass('hidden');
            }

            function showFieldSuccess(fieldId) {
                const field = $(`#${fieldId}`);
                const errorDiv = $(`#${fieldId}Error`);
                const successIcon = $(`#${fieldId}SuccessIcon`);
                const errorIcon = $(`#${fieldId}ErrorIcon`);

                field.removeClass('error').addClass('success');
                errorDiv.addClass('hidden');

                successIcon.removeClass('hidden');
                errorIcon.addClass('hidden');
            }

            function clearFieldValidation(fieldId) {
                const field = $(`#${fieldId}`);
                const errorDiv = $(`#${fieldId}Error`);
                const successIcon = $(`#${fieldId}SuccessIcon`);
                const errorIcon = $(`#${fieldId}ErrorIcon`);

                field.removeClass('error success');
                errorDiv.addClass('hidden');
                successIcon.addClass('hidden');
                errorIcon.addClass('hidden');
            }

            // Real-time validation
            $('#email').on('input blur', function() {
                const email = $(this).val().trim();

                if (email === '') {
                    clearFieldValidation('email');
                    return;
                }

                if (!validateEmail(email)) {
                    showFieldError('email', 'Please enter a valid email address (max 255 characters)');
                } else {
                    showFieldSuccess('email');
                }
            });

            $('#password').on('input blur', function() {
                const password = $(this).val();

                if (password === '') {
                    clearFieldValidation('password');
                    return;
                }

                if (!validatePassword(password)) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                } else {
                    showFieldSuccess('password');
                }
            });

            // Toggle password visibility
            $('#togglePassword').click(function() {
                const passwordField = $('#password');
                const eyeIcon = $('#eyeIcon');
                const eyeOffIcon = $('#eyeOffIcon');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    eyeIcon.addClass('hidden');
                    eyeOffIcon.removeClass('hidden');
                } else {
                    passwordField.attr('type', 'password');
                    eyeIcon.removeClass('hidden');
                    eyeOffIcon.addClass('hidden');
                }
            });

            // Form validation before submit
            function validateForm() {
                let isValid = true;
                const email = $('#email').val().trim();
                const password = $('#password').val();

                // Email validation
                if (!email) {
                    showFieldError('email', 'Email address is required');
                    isValid = false;
                } else if (!validateEmail(email)) {
                    showFieldError('email', 'Please enter a valid email address (max 255 characters)');
                    isValid = false;
                }

                // Password validation
                if (!password) {
                    showFieldError('password', 'Password is required');
                    isValid = false;
                } else if (!validatePassword(password)) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                    isValid = false;
                }

                return isValid;
            }

            // Handle form submission
            $('#loginForm').submit(function(e) {
                e.preventDefault();

                // Validate form
                if (!validateForm()) {
                    return;
                }

                const submitBtn = $('#submitBtn');
                const btnText = $('#btnText');
                const lockIcon = $('#lockIcon');
                const loadingIcon = $('#loadingIcon');
                const alertContainer = $('#alertContainer');
                const roleBadge = $('#roleBadge');

                // Show loading state
                submitBtn.attr('disabled', true);
                lockIcon.addClass('hidden');
                loadingIcon.removeClass('hidden');
                btnText.text('Signing in...');
                alertContainer.empty();
                roleBadge.addClass('hidden');

                // Prepare form data
                const formData = {
                    email: $('#email').val().trim(),
                    password: $('#password').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                $.ajax({
                    url: '/api/v1/login',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Show success message
                        alertContainer.html(`
                            <div class="alert-success border rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-700">
                                            Login successful! Welcome back, ${response.user}
                                        </p>
                                        <p class="text-sm text-green-600 mt-1">
                                            Role: ${response.role.charAt(0).toUpperCase() + response.role.slice(1)}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Show role badge
                        $('#roleText').text(`Logged in as ${response.role.charAt(0).toUpperCase() + response.role.slice(1)}`);
                        roleBadge.removeClass('hidden');

                        // Store token
                        localStorage.setItem('auth_token', response.token);

                        // Redirect based on role after a short delay
                        setTimeout(function() {
                            if (response.role === 'employee') {
                                window.location.href = '/'; // Redirect to homepage for employee
                            } else if (response.role === 'company') {
                                window.location.href = '/dashboard'; // Redirect to dashboard for company
                            } else if (response.role === 'admin') {
                                window.location.href = response.redirect || '/admin/dashboard'; // Admin dashboard
                            }
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Login failed. Please try again.';
                        let errorDetails = '';

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            if (xhr.responseJSON.errors) {
                                const errors = xhr.responseJSON.errors;
                                errorDetails = '<ul class="mt-2 text-sm text-red-600 space-y-1">';
                                Object.keys(errors).forEach(function(key) {
                                    errors[key].forEach(function(error) {
                                        errorDetails += `<li>• ${error}</li>`;
                                    });
                                });
                                errorDetails += '</ul>';
                            }
                        } else if (xhr.status === 401) {
                            errorMessage = 'Invalid credentials. Please check your email and password.';
                        } else if (xhr.status === 403) {
                            errorMessage = 'Account access restricted. Please contact support.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please try again later.';
                        }

                        alertContainer.html(`
                            <div class="alert-error border rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-red-700">
                                            ${errorMessage}
                                        </p>
                                        ${errorDetails}
                                    </div>
                                </div>
                            </div>
                        `);

                        // Clear password field on error
                        $('#password').val('');
                        clearFieldValidation('password');
                    },
                    complete: function() {
                        // Reset loading state
                        submitBtn.attr('disabled', false);
                        lockIcon.removeClass('hidden');
                        loadingIcon.addClass('hidden');
                        btnText.text('Sign in');
                    }
                });
            });

            // Auto-focus email field
            $('#email').focus();

            // Handle Enter key in password field
            $('#password').keypress(function(e) {
                if (e.which == 13) {
                    $('#loginForm').submit();
                }
            });

            // Clear validation when form is reset
            $('#loginForm')[0].addEventListener('reset', function() {
                clearFieldValidation('email');
                clearFieldValidation('password');
                $('#alertContainer').empty();
            });
        });
    </script>
</body>
</html>
