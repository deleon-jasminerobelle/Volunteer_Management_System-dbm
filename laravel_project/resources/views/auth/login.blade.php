<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        .input-group:focus-within label {
            color: #ea580c;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 via-white to-orange-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Brand Section -->
        <div class="text-center mb-8">
            <img src="{{ asset('assets/nlcom_logo.jpg') }}" alt="NLCom Logo" class="h-16 w-auto rounded-2xl shadow-lg mb-4" />
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h1>
            <p class="text-gray-600">Sign in to continue to your account</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8">
                <!-- Success Message -->
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg fade-in hidden" id="successAlert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span>Login successful!</span>
                    </div>
                </div>

                <div class="mb-6 flex justify-center">
                    <img src="{{ asset('assets/nlcom_logo.jpg') }}" alt="NLCom Logo" class="h-12 w-auto rounded-lg shadow-md" />
                </div>

                <!-- Error Messages -->
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg fade-in hidden" id="errorAlert">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
                        <div class="flex-1">
                            <p class="font-semibold mb-1">Please fix the following errors:</p>
                            <ul class="list-disc pl-5 space-y-1 text-sm">
                                <li>Invalid email or password</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <form id="loginForm" novalidate>
                    <!-- Email Field -->
                    <div class="mb-6 input-group">
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                            Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                placeholder="you@example.com"
                                required 
                                autofocus
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                aria-required="true"
                            />
                        </div>
                        <p class="mt-1 text-sm text-red-600 hidden" id="emailError">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Please enter a valid email address
                        </p>
                    </div>

                    <!-- Password Field -->
                    <div class="mb-6 input-group">
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                placeholder="Enter your password"
                                required
                                class="w-full pl-12 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                aria-required="true"
                            />
                            <button 
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors"
                                aria-label="Toggle password visibility"
                            >
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        <p class="mt-1 text-sm text-red-600 hidden" id="passwordError">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Password is required
                        </p>
                    </div>

                    <!-- Remember & Forgot Password -->
                    <div class="flex items-center justify-between mb-8">
                        <label class="flex items-center cursor-pointer group">
                            <input 
                                type="checkbox" 
                                id="remember" 
                                name="remember"
                                class="w-4 h-4 rounded border-gray-300 text-orange-600 focus:ring-2 focus:ring-orange-500 focus:ring-offset-0 transition cursor-pointer"
                            />
                            <span class="ml-2 text-sm text-gray-700 group-hover:text-gray-900 transition-colors select-none">
                                Remember me
                            </span>
                        </label>
                        <a 
                            href="#" 
                            class="text-sm font-semibold text-orange-600 hover:text-orange-700 transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 rounded px-1"
                        >
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full bg-gradient-to-r from-orange-600 to-orange-500 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl hover:from-orange-700 hover:to-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-300 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0"
                    >
                        <span class="inline-flex items-center justify-center">
                            Sign In
                            <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                <p class="text-center text-sm text-gray-600">
                    Don't have an account? 
                    <a href="#" class="font-semibold text-orange-600 hover:text-orange-700 transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 rounded px-1">
                        Sign up
                    </a>
                </p>
            </div>
        </div>

        <!-- Additional Info -->
        <p class="text-center text-xs text-gray-500 mt-8">
            By signing in, you agree to our 
            <a href="#" class="text-orange-600 hover:text-orange-700 underline">Terms</a> and 
            <a href="#" class="text-orange-600 hover:text-orange-700 underline">Privacy Policy</a>
        </p>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Form validation demo
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            let isValid = true;
            
            // Email validation
            const emailError = document.getElementById('emailError');
            if (!email || !email.includes('@')) {
                emailError.classList.remove('hidden');
                isValid = false;
            } else {
                emailError.classList.add('hidden');
            }
            
            // Password validation
            const passwordError = document.getElementById('passwordError');
            if (!password) {
                passwordError.classList.remove('hidden');
                isValid = false;
            } else {
                passwordError.classList.add('hidden');
            }
            
            if (isValid) {
                // Show success (in real app, this would submit to server)
                document.getElementById('successAlert').classList.remove('hidden');
                setTimeout(() => {
                    document.getElementById('successAlert').classList.add('hidden');
                }, 3000);
            }
        });

        // Real-time validation feedback
        document.getElementById('email').addEventListener('blur', function() {
            const emailError = document.getElementById('emailError');
            if (this.value && !this.value.includes('@')) {
                emailError.classList.remove('hidden');
            } else {
                emailError.classList.add('hidden');
            }
        });
    </script>
</body>
</html>