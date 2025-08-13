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
        }

        .custom-input:focus {
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
            background-color: #FFFFFF;
            color: #1A1A1A;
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
                        OTP Code
                    </label>
                    <div class="mt-1">
                        <input id="otp" name="otp" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required
                               class="custom-input otp-input appearance-none block w-full border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-lg"
                               placeholder="000000">
                    </div>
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
                        Resend OTP
                    </button>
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

            // Auto-focus OTP input
            $('#otp').focus();

            // Handle OTP input formatting
            $('#otp').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                $(this).val(value);
            });

            // Handle OTP verification form submission
            $('#verifyOtpForm').submit(function(e) {
                e.preventDefault();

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
                    email: $('#email').val(),
                    otp: $('#otp').val()
                };

                $.ajax({
                    url: '/api/api/v1/verify-otp',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        // Save token to localStorage
                        localStorage.setItem('auth_token', response.token);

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

                        // Redirect to dashboard after successful verification
                        setTimeout(() => {
                            window.location.href = response.role === 'company' ? '/dashboard' : '/';
                        }, 1500);
                    },
                    error: function(xhr) {
                        let errorMessage = 'Verification failed. Please try again.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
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

                        // Clear OTP input on error
                        $('#otp').val('').focus();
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
                    url: '/api/api/v1/resend-otp',
                    type: 'POST',
                    data: { email: email },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function() {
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
                                            OTP resent successfully!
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
                    },
                    error: function() {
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
                                            Failed to resend OTP
                                        </p>
                                        <p class="text-sm text-red-600 mt-1">
                                            Please try again in a few moments.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);
                    },
                    complete: function() {
                        btn.attr('disabled', false);
                        btn.html(originalHtml);
                    }
                });
            });

            // Handle Enter key press on OTP input
            $('#otp').keypress(function(e) {
                if (e.which == 13) {
                    $('#verifyOtpForm').submit();
                }
            });
        });
    </script>
</body>
</html>
