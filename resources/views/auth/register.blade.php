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
        }

        .custom-input:focus, .custom-textarea:focus {
            border-color: #ff6600;
            box-shadow: 0 0 0 0.2rem rgba(255, 102, 0, 0.25);
            background-color: #FFFFFF;
            color: #1A1A1A;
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
                        Full Name
                    </label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" required
                               class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your full name">
                    </div>
                </div>

                <!-- Company Name Field (Hidden by default) -->
                <div id="companyNameField" class="hidden">
                    <label for="company_name" class="block text-sm font-medium text-primary">
                        Company Name
                    </label>
                    <div class="mt-1">
                        <input id="company_name" name="company_name" type="text"
                               class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your company name">
                    </div>
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-primary">
                        Email Address
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" required
                               class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your email">
                    </div>
                </div>

                <!-- Password Fields -->
                <div>
                    <label for="password" class="block text-sm font-medium text-primary">
                        Password
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" required
                               class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Enter your password">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-primary">
                        Confirm Password
                    </label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                               placeholder="Confirm your password">
                    </div>
                </div>

                <!-- Address Fields -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="provinsi" class="block text-sm font-medium text-primary">
                            Provinsi
                        </label>
                        <div class="mt-1">
                            <input id="provinsi" name="provinsi" type="text" required
                                   class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                                   placeholder="Provinsi">
                        </div>
                    </div>

                    <div>
                        <label for="kabupaten" class="block text-sm font-medium text-primary">
                            Kabupaten
                        </label>
                        <div class="mt-1">
                            <input id="kabupaten" name="kabupaten" type="text" required
                                   class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                                   placeholder="Kabupaten">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="kecamatan" class="block text-sm font-medium text-primary">
                            Kecamatan
                        </label>
                        <div class="mt-1">
                            <input id="kecamatan" name="kecamatan" type="text" required
                                   class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                                   placeholder="Kecamatan">
                        </div>
                    </div>

                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-primary">
                            Postal Code
                        </label>
                        <div class="mt-1">
                            <input id="postal_code" name="postal_code" type="text" required
                                   class="custom-input appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                                   placeholder="Postal Code">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-primary">
                        Address
                    </label>
                    <div class="mt-1">
                        <textarea id="address" name="address" rows="3" required
                                  class="custom-textarea appearance-none block w-full px-3 py-2 border rounded-md placeholder-gray-400 focus:outline-none focus:ring-2 sm:text-sm"
                                  placeholder="Enter your full address"></textarea>
                    </div>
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

    <script>
        $(document).ready(function() {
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
                    btnText.text('Register as Employee');
                }
            });

            // Handle form submission
            $('#registrationForm').submit(function(e) {
                e.preventDefault();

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

                // Determine the endpoint based on your API routes
                const endpoint = registrationType === 'company' ? '/api/v1/register-company' : '/api/v1/register';

                // Prepare form data
                const formData = new FormData(this);

                $.ajax({
                    url: endpoint,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        window.location.href = '/verify-otp?email=' + encodeURIComponent($('#email').val());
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
                                errorDetails = '<ul class="mt-2 text-sm text-red-600">';
                                Object.keys(errors).forEach(function(key) {
                                    errors[key].forEach(function(error) {
                                        errorDetails += `<li>• ${error}</li>`;
                                    });
                                });
                                errorDetails += '</ul>';
                            }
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
        });
    </script>
</body>
</html>
