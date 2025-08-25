<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify OTP - {{ config('app.name') }}</title>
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

        .btn-secondary {
            background-color: #FFFFFF;
            border-color: #E5E5E5;
            color: #1A1A1A;
        }

        .btn-secondary:hover {
            background-color: #F5F5F5;
            border-color: #D5D5D5;
            color: #1A1A1A;
        }

        .btn-secondary:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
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

        .text-primary {
            color: #1A1A1A;
        }

        .text-secondary {
            color: #666666;
        }

        .text-muted {
            color: #999999;
        }

        .text-orange {
            color: #ff6600;
        }

        .divider-line {
            border-color: #E5E5E5;
        }

        .otp-input {
            font-family: 'SF Mono', Monaco, 'Inconsolata', 'Roboto Mono', 'Consolas', 'Courier New', monospace;
            letter-spacing: 0.5em;
            font-size: 1.5rem;
            text-align: center;
            padding: 1rem;
        }

        .otp-input:focus {
            transform: scale(1.02);
            transition: transform 0.2s ease;
        }

        .error-message {
            font-size: 0.875rem;
            color: #ef4444;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
        }

        .validation-icon {
            width: 1rem;
            height: 1rem;
            margin-right: 0.25rem;
        }

        .resend-timer {
            color: #999999;
            font-size: 0.875rem;
        }

        .countdown {
            color: #ff6600;
            font-weight: 600;
        }
    </style>
</head>
<body class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto space-y-8">
        <div class="text-center">
            <!-- Logo placeholder -->
            <div class="mx-auto h-12 w-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mb-6">
                <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>

            <h2 class="text-3xl font-extrabold text-primary">
                Verify Your Email
            </h2>
            <p class="mt-2 text-sm text-secondary">
                Enter the OTP sent to <span id="userEmail" class="font-medium text-orange">{{ $email ?? '' }}</span>
            </p>
        </div>

        <div class="custom-card py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <!-- Alert Messages -->
            <div id="alertContainer" class="mb-6"></div>

            <!-- OTP Verification Form -->
            <form id="verifyOtpForm" class="space-y-6">
                @csrf
                <input type="hidden" id="email" name="email" value="{{ $email ?? '' }}">

                <!-- OTP Input -->
                <div>
                    <label for="otp" class="block text-sm font-medium text-primary mb-2">
                        OTP Code <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1 relative">
                        <input id="otp" name="otp" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required
                               class="custom-input otp-input appearance-none block w-full border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-lg"
                               placeholder="000000">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="otpSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="otpErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="otpError" class="error-message hidden"></div>
                    <p class="mt-2 text-xs text-muted text-center">Please enter the 6-digit code</p>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="submitBtn"
                            class="btn-orange group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg id="verifyIcon" class="h-5 w-5 text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </span>
                        <span id="btnText">Verify OTP</span>
                        <span id="btnLoader" class="hidden ml-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t divider-line"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-muted">Didn't receive the code?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <button id="resendOtpBtn" type="button" class="btn-secondary w-full flex justify-center py-2 px-4 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200">
                        <svg class="h-4 w-4 mr-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span id="resendBtnText">Resend OTP</span>
                    </button>
                    <div id="resendTimer" class="text-center mt-2 resend-timer hidden">
                        Resend available in <span id="countdown" class="countdown">60</span> seconds
                    </div>
                </div>
            </div>

            <!-- Additional Help -->
            <div class="mt-8 text-center">
                <p class="text-xs text-muted">
                    Check your spam folder if you don't see the email
                </p>
                <a href="/register" class="mt-2 inline-flex items-center text-xs text-orange hover:text-orange-700 transition-colors">
                    <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Registration
                </a>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const email = $('#email').val();
            let resendCountdown = 0;
            let countdownTimer;

            // Validation functions
            function validateOTP(otp) {
                const otpRegex = /^\d{6}$/;
                return otpRegex.test(otp);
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

            function startResendTimer() {
                resendCountdown = 60;
                $('#resendOtpBtn').attr('disabled', true);
                $('#resendTimer').removeClass('hidden');
                $('#resendBtnText').text('Resending...');

                countdownTimer = setInterval(function() {
                    resendCountdown--;
                    $('#countdown').text(resendCountdown);

                    if (resendCountdown <= 0) {
                        clearInterval(countdownTimer);
                        $('#resendOtpBtn').attr('disabled', false);
                        $('#resendTimer').addClass('hidden');
                        $('#resendBtnText').text('Resend OTP');
                    }
                }, 1000);
            }

            // Auto-focus OTP input
            $('#otp').focus();

            // Handle OTP input formatting and validation
            $('#otp').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                $(this).val(value);

                if (value === '') {
                    clearFieldValidation('otp');
                    return;
                }

                if (value.length < 6) {
                    showFieldError('otp', 'OTP must be exactly 6 digits');
                } else if (!validateOTP(value)) {
                    showFieldError('otp', 'Please enter a valid 6-digit OTP');
                } else {
                    showFieldSuccess('otp');
                }
            });

            // Form validation before submit
            function validateForm() {
                let isValid = true;
                const otp = $('#otp').val().trim();
                const email = $('#email').val().trim();

                // Email validation (basic check since it's pre-filled)
                if (!email) {
                    showFieldError('otp', 'Email is missing. Please go back to registration.');
                    isValid = false;
                }

                // OTP validation
                if (!otp) {
                    showFieldError('otp', 'OTP code is required');
                    isValid = false;
                } else if (!validateOTP(otp)) {
                    showFieldError('otp', 'Please enter a valid 6-digit OTP');
                    isValid = false;
                }

                return isValid;
            }

            // Handle OTP verification form submission
            $('#verifyOtpForm').submit(function(e) {
                e.preventDefault();

                // Validate form
                if (!validateForm()) {
                    return;
                }

                const submitBtn = $('#submitBtn');
                const btnText = $('#btnText');
                const btnLoader = $('#btnLoader');
                const verifyIcon = $('#verifyIcon');
                const alertContainer = $('#alertContainer');

                // Show loading state
                submitBtn.attr('disabled', true);
                verifyIcon.addClass('hidden');
                btnLoader.removeClass('hidden');
                btnText.text('Verifying...');
                alertContainer.empty();

                const formData = {
                    email: $('#email').val().trim(),
                    otp: parseInt($('#otp').val().trim())
                };

                $.ajax({
                    url: '/api/v1/verify-otp',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        // Save token to localStorage
                        if (response.token) {
                            localStorage.setItem('auth_token', response.token);
                        }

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
                                            ${response.message}
                                        </p>
                                        <p class="text-sm text-green-600 mt-1">
                                            Redirecting you now...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Update button to show success
                        btnText.text('Verified!');
                        showFieldSuccess('otp');

                        // Redirect to dashboard after successful verification
                        setTimeout(() => {
                            if (response.role === 'company') {
                                window.location.href = '/dashboard';
                            } else if (response.role === 'employee') {
                                window.location.href = '/';
                            } else {
                                window.location.href = '/dashboard';
                            }
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Verification failed. Please try again.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 400) {
                            errorMessage = 'Invalid OTP or OTP expired. Please check the code or request a new one.';
                        } else if (xhr.status === 422) {
                            errorMessage = 'Invalid input. Please check your OTP format.';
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
                                        <p class="text-sm text-red-600 mt-1">
                                            Please check the code and try again.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Clear OTP input on error and show field error
                        $('#otp').val('').focus();
                        clearFieldValidation('otp');
                        showFieldError('otp', 'Invalid or expired OTP');
                    },
                    complete: function() {
                        submitBtn.attr('disabled', false);
                        verifyIcon.removeClass('hidden');
                        btnLoader.addClass('hidden');
                        if (btnText.text() !== 'Verified!') {
                            btnText.text('Verify OTP');
                        }
                    }
                });
            });

            // Handle Resend OTP button
            $('#resendOtpBtn').click(function() {
                if (resendCountdown > 0) return; // Prevent multiple clicks during countdown

                const btn = $(this);
                const originalHtml = btn.html();
                const alertContainer = $('#alertContainer');

                btn.attr('disabled', true);
                btn.html(`
                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Sending...
                `);
                alertContainer.empty();

                $.ajax({
                    url: '/api/v1/resend-otp',
                    type: 'POST',
                    data: { email: email },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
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
                                            ${response.message}
                                        </p>
                                        <p class="text-sm text-green-600 mt-1">
                                            Please check your email for the new code.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Clear and focus OTP input
                        $('#otp').val('').focus();
                        clearFieldValidation('otp');

                        // Start countdown timer
                        startResendTimer();
                    },
                    error: function(xhr) {
                        let errorMessage = 'Failed to resend OTP';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            errorMessage = 'Invalid email address';
                        } else if (xhr.status === 429) {
                            errorMessage = 'Too many requests. Please wait before trying again.';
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
                                        <p class="text-sm text-red-600 mt-1">
                                            Please try again in a few moments.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Reset button immediately on error
                        btn.attr('disabled', false);
                        btn.html(originalHtml);
                    },
                    complete: function(xhr) {
                        // Only reset if it wasn't successful (success case handles countdown)
                        if (xhr.status !== 200 || xhr.status !== 201) {
                            btn.attr('disabled', false);
                            btn.html(originalHtml);
                        }
                    }
                });
            });

            // Handle Enter key press on OTP input
            $('#otp').keypress(function(e) {
                if (e.which == 13) {
                    $('#verifyOtpForm').submit();
                }
            });

            // Handle backspace and delete keys for better UX
            $('#otp').keydown(function(e) {
                // Allow backspace, delete, tab, escape, enter
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13]) !== -1 ||
                    // Allow Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
                    (e.keyCode === 65 && e.ctrlKey === true) ||
                    (e.keyCode === 67 && e.ctrlKey === true) ||
                    (e.keyCode === 86 && e.ctrlKey === true) ||
                    (e.keyCode === 88 && e.ctrlKey === true)) {
                    return;
                }
                // Ensure that it is a number and stop the keypress
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                }
            });

            // Auto-submit when 6 digits are entered
            $('#otp').on('input', function() {
                const value = $(this).val();
                if (value.length === 6 && validateOTP(value)) {
                    // Small delay to show the success state
                    setTimeout(function() {
                        $('#verifyOtpForm').submit();
                    });
                }
            });

            // Clear validation when form is reset
            $('#verifyOtpForm')[0].addEventListener('reset', function() {
                clearFieldValidation('otp');
                $('#alertContainer').empty();
            });

            // Initialize email display
            if (email) {
                $('#userEmail').text(email);
            }

            // Check if email parameter is missing and show error
            if (!email) {
                $('#alertContainer').html(`
                    <div class="alert-error border rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-700">
                                    Email address is missing
                                </p>
                                <p class="text-sm text-red-600 mt-1">
                                    Please go back to registration and try again.
                                </p>
                            </div>
                        </div>
                    </div>
                `);

                $('#submitBtn').attr('disabled', true);
                $('#resendOtpBtn').attr('disabled', true);
            }
        });
    </script>
</body>
</html>
