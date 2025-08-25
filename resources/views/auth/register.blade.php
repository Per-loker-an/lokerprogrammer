<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registration - {{ config('app.name') }}</title>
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

        .custom-input, .custom-textarea {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #1A1A1A;
            transition: all 0.2s ease;
        }

        .custom-input:focus, .custom-textarea:focus {
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
            background-color: #FFFFFF;
            color: #1A1A1A;
        }

        .custom-input.error, .custom-textarea.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.25);
        }

        .custom-input.success, .custom-textarea.success {
            border-color: #22c55e;
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
        }

        .custom-input::placeholder, .custom-textarea::placeholder {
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

        .registration-type-btn {
            transition: all 0.3s ease;
        }

        .registration-type-btn.active {
            background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%);
            border-color: #ff6600;
            color: white;
        }

        .registration-type-btn.active .text-gray-600 {
            color: white !important;
        }

        .registration-type-btn.active .text-gray-500 {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .registration-type-btn.inactive {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #1A1A1A;
        }

        .registration-type-btn.inactive:hover {
            background-color: #F5F5F5;
            border-color: #D5D5D5;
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

        .text-orange {
            color: #ff6600;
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

        .password-strength {
            margin-top: 0.5rem;
        }

        .password-strength-bar {
            height: 4px;
            background-color: #E5E5E5;
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-fill {
            height: 100%;
            transition: all 0.3s ease;
        }

        .strength-weak { background-color: #ef4444; }
        .strength-fair { background-color: #f59e0b; }
        .strength-good { background-color: #10b981; }
        .strength-strong { background-color: #22c55e; }
    </style>
</head>
<body class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-primary">
                Create your account
            </h2>
            <p class="mt-2 text-center text-sm text-secondary">
                Choose your registration type
            </p>
        </div>

        <!-- Registration Type Selection -->
        <div class="custom-card py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <div class="space-y-4 mb-6">
                <div class="flex space-x-4">
                    <label class="flex-1">
                        <input type="radio" name="registration_type" value="employee" class="sr-only" checked>
                        <div class="registration-type-btn active cursor-pointer border-2 rounded-lg p-4 text-center transition-all">
                            <div class="font-semibold">Employee</div>
                            <div class="text-sm mt-1">Register as an employee</div>
                        </div>
                    </label>
                    <label class="flex-1">
                        <input type="radio" name="registration_type" value="company" class="sr-only">
                        <div class="registration-type-btn inactive cursor-pointer border-2 rounded-lg p-4 text-center transition-all">
                            <div class="font-semibold">Company</div>
                            <div class="text-sm mt-1">Register as a company</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Registration Form -->
            <form id="registrationForm" class="space-y-6" method="POST">
                @csrf

                <!-- Alert Messages -->
                <div id="alertContainer"></div>

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium text-primary">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="name" name="name" type="text" required
                               class="custom-input appearance-none block w-full px-3 py-2 pr-10 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your full name">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="nameSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="nameErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="nameError" class="error-message hidden"></div>
                </div>

                <!-- Company Name Field (Hidden by default) -->
                <div id="companyNameField" class="hidden">
                    <label for="company_name" class="block text-sm font-medium text-primary">
                        Company Name <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="company_name" name="company_name" type="text"
                               class="custom-input appearance-none block w-full px-3 py-2 pr-10 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your company name">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="companyNameSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="companyNameErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="companyNameError" class="error-message hidden"></div>
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-primary">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="email" name="email" type="email" required
                               class="custom-input appearance-none block w-full px-3 py-2 pr-10 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your email">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="emailSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="emailErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="emailError" class="error-message hidden"></div>
                </div>

                <!-- Password Fields -->
                <div>
                    <label for="password" class="block text-sm font-medium text-primary">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="password" name="password" type="password" required
                               class="custom-input appearance-none block w-full px-3 py-2 pr-10 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="passwordSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="passwordErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="passwordError" class="error-message hidden"></div>

                    <!-- Password Strength Indicator -->
                    <div id="passwordStrength" class="password-strength hidden">
                        <div class="password-strength-bar">
                            <div id="passwordStrengthFill" class="password-strength-fill" style="width: 0%;"></div>
                        </div>
                        <p id="passwordStrengthText" class="text-xs mt-1"></p>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-primary">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="custom-input appearance-none block w-full px-3 py-2 pr-10 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Confirm your password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="passwordConfirmationSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="passwordConfirmationErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="passwordConfirmationError" class="error-message hidden"></div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="submitBtn"
                            class="btn-orange group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="btnText">Register as Employee</span>
                        <span id="btnLoader" class="hidden ml-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>

                <!-- Note about address -->
                <div class="text-center">
                    <p class="text-sm text-secondary">
                        <i class="fas fa-info-circle text-orange"></i>
                        You can complete your profile and address information after registration
                    </p>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t divider-line"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-secondary">Already have an account?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('login') }}" class="btn-custom-secondary w-full flex justify-center py-2 px-4 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                        Sign in instead
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        $(document).ready(function() {
            // Validation functions
            function validateName(name) {
                return name.trim().length > 0 && name.length <= 255;
            }

            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email) && email.length <= 255;
            }

            function validatePassword(password) {
                return password.length >= 8;
            }

            function validatePasswordMatch(password, confirmation) {
                return password === confirmation && password.length > 0;
            }

            function getPasswordStrength(password) {
                let strength = 0;
                let feedback = [];

                if (password.length >= 8) strength += 1;
                else feedback.push("At least 8 characters");

                if (/[a-z]/.test(password)) strength += 1;
                else feedback.push("lowercase letter");

                if (/[A-Z]/.test(password)) strength += 1;
                else feedback.push("uppercase letter");

                if (/\d/.test(password)) strength += 1;
                else feedback.push("number");

                if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                else feedback.push("special character");

                const levels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
                const colors = ['strength-weak', 'strength-weak', 'strength-fair', 'strength-good', 'strength-strong'];

                return {
                    strength: Math.min(strength, 4),
                    level: levels[strength] || 'Very Weak',
                    color: colors[strength] || 'strength-weak',
                    feedback: feedback
                };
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
            $('#name').on('input blur', function() {
                const name = $(this).val().trim();

                if (name === '') {
                    clearFieldValidation('name');
                    return;
                }

                if (!validateName(name)) {
                    showFieldError('name', 'Name is required and must be less than 255 characters');
                } else {
                    showFieldSuccess('name');
                }
            });

            $('#company_name').on('input blur', function() {
                const companyName = $(this).val().trim();
                const registrationType = $('input[name="registration_type"]:checked').val();

                if (registrationType !== 'company') return;

                if (companyName === '') {
                    clearFieldValidation('companyName');
                    return;
                }

                if (!validateName(companyName)) {
                    showFieldError('companyName', 'Company name is required and must be less than 255 characters');
                } else {
                    showFieldSuccess('companyName');
                }
            });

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

            $('#password').on('input', function() {
                const password = $(this).val();
                const strengthIndicator = $('#passwordStrength');
                const strengthFill = $('#passwordStrengthFill');
                const strengthText = $('#passwordStrengthText');

                if (password === '') {
                    clearFieldValidation('password');
                    strengthIndicator.addClass('hidden');
                    return;
                }

                const strength = getPasswordStrength(password);
                strengthIndicator.removeClass('hidden');

                // Update strength bar
                strengthFill.removeClass('strength-weak strength-fair strength-good strength-strong')
                          .addClass(strength.color)
                          .css('width', `${(strength.strength + 1) * 20}%`);

                strengthText.text(`${strength.level}${strength.feedback.length > 0 ? ' - Missing: ' + strength.feedback.join(', ') : ''}`);

                if (!validatePassword(password)) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                } else {
                    showFieldSuccess('password');
                }

                // Revalidate password confirmation if it has value
                const confirmation = $('#password_confirmation').val();
                if (confirmation) {
                    $('#password_confirmation').trigger('input');
                }
            });

            $('#password_confirmation').on('input', function() {
                const password = $('#password').val();
                const confirmation = $(this).val();

                if (confirmation === '') {
                    clearFieldValidation('passwordConfirmation');
                    return;
                }

                if (!validatePasswordMatch(password, confirmation)) {
                    showFieldError('passwordConfirmation', 'Passwords do not match');
                } else {
                    showFieldSuccess('passwordConfirmation');
                }
            });

            // Handle registration type selection
            $('input[name="registration_type"]').change(function() {
                const selectedType = $(this).val();
                const companyNameField = $('#companyNameField');
                const companyNameInput = $('#company_name');
                const btnText = $('#btnText');

                // Update UI based on selection
                $('.registration-type-btn').removeClass('active').addClass('inactive');
                $(this).parent().find('.registration-type-btn')
                    .removeClass('inactive')
                    .addClass('active');

                // Update form based on selection
                if (selectedType === 'company') {
                    companyNameField.removeClass('hidden');
                    companyNameInput.attr('required', true);
                    btnText.text('Register as Company');
                } else {
                    companyNameField.addClass('hidden');
                    companyNameInput.attr('required', false);
                    clearFieldValidation('companyName');
                    btnText.text('Register as Employee');
                }
            });

            // Form validation before submit
            function validateForm() {
                let isValid = true;
                const name = $('#name').val().trim();
                const email = $('#email').val().trim();
                const password = $('#password').val();
                const passwordConfirmation = $('#password_confirmation').val();
                const registrationType = $('input[name="registration_type"]:checked').val();
                const companyName = $('#company_name').val().trim();

                // Name validation
                if (!name) {
                    showFieldError('name', 'Full name is required');
                    isValid = false;
                } else if (!validateName(name)) {
                    showFieldError('name', 'Name must be less than 255 characters');
                    isValid = false;
                }

                // Company name validation (if company registration)
                if (registrationType === 'company') {
                    if (!companyName) {
                        showFieldError('companyName', 'Company name is required');
                        isValid = false;
                    } else if (!validateName(companyName)) {
                        showFieldError('companyName', 'Company name must be less than 255 characters');
                        isValid = false;
                    }
                }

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

                // Password confirmation validation
                if (!passwordConfirmation) {
                    showFieldError('passwordConfirmation', 'Password confirmation is required');
                    isValid = false;
                } else if (!validatePasswordMatch(password, passwordConfirmation)) {
                    showFieldError('passwordConfirmation', 'Passwords do not match');
                    isValid = false;
                }

                return isValid;
            }

            // Handle form submission
            $('#registrationForm').submit(function(e) {
                e.preventDefault();

                // Validate form
                if (!validateForm()) {
                    return;
                }

                const submitBtn = $('#submitBtn');
                const btnText = $('#btnText');
                const btnLoader = $('#btnLoader');
                const alertContainer = $('#alertContainer');
                const registrationType = $('input[name="registration_type"]:checked').val();

                // Show loading state
                submitBtn.attr('disabled', true);
                btnLoader.removeClass('hidden');
                btnText.text('Processing...');
                alertContainer.empty();

                // Determine the endpoint based on registration type
                const endpoint = registrationType === 'company' ? '/api/v1/register-company' : '/api/v1/register';

                // Prepare form data
                const formData = new FormData();
                formData.append('name', $('#name').val().trim());
                formData.append('email', $('#email').val().trim());
                formData.append('password', $('#password').val());
                formData.append('password_confirmation', $('#password_confirmation').val());

                if (registrationType === 'company') {
                    formData.append('company_name', $('#company_name').val().trim());
                }

                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: endpoint,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        // Show success message
                        alertContainer.html(`
                            <div class="alert-success border rounded-md p-4 mb-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-700">
                                            ${response.message}
                                        </p>
                                        <p class="text-sm text-green-600 mt-1">
                                            Redirecting you to email verification...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Redirect to OTP verification page
                        setTimeout(function() {
                            window.location.href = '/verify-otp?email=' + encodeURIComponent($('#email').val().trim());
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Registration failed. Please try again.';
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
                        } else if (xhr.status === 422) {
                            errorMessage = 'Please check your input and try again.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please try again later.';
                        }

                        alertContainer.html(`
                            <div class="alert-error border rounded-md p-4 mb-4">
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

                        // Scroll to top to show error
                        $('html, body').animate({ scrollTop: 0 }, 500);
                    },
                    complete: function() {
                        // Reset loading state
                        submitBtn.attr('disabled', false);
                        btnLoader.addClass('hidden');
                        const registrationType = $('input[name="registration_type"]:checked').val();
                        btnText.text(registrationType === 'company' ? 'Register as Company' : 'Register as Employee');
                    }
                });
            });

            // Auto-focus name field
            $('#name').focus();

            // Clear validation when form is reset
            $('#registrationForm')[0].addEventListener('reset', function() {
                clearFieldValidation('name');
                clearFieldValidation('companyName');
                clearFieldValidation('email');
                clearFieldValidation('password');
                clearFieldValidation('passwordConfirmation');
                $('#passwordStrength').addClass('hidden');
                $('#alertContainer').empty();
            });
        });
    </script>
</body>
</html>
