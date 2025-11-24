<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        .input-group:focus-within label {
            color: #ea580c;
        }
        .role-card {
            transition: all 0.2s ease;
        }
        .role-card:hover {
            transform: translateY(-2px);
        }
        .role-card.selected {
            border-color: #ea580c;
            background-color: #fff7ed;
        }
    </style>
</head>
<body
    class="bg-gradient-to-br from-orange-50 via-white to-orange-50 min-h-screen flex items-center justify-center p-4"
>
    <div class="w-full max-w-2xl">
        <!-- Logo/Brand Section -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl shadow-lg mb-4"
            >
                <i class="fas fa-user-plus text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h1>
            <p class="text-gray-600">Sign up to get started</p>
        </div>

        <!-- Main Card -->
        <div
            class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden"
        >
            <div class="p-8">
                <!-- Success Message -->
                @if (session('success'))
                <div
                    class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg fade-in"
                    id="successAlert"
                >
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
                @endif

<form id="signupForm" method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- First Name Field -->
                        <div class="input-group">
                            <label
                                for="firstName"
                                class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200"
                                >First Name</label
                            >
                            <div class="relative">
                                <div
                                    class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                                >
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input
                                    type="text"
                                    id="firstName"
                                    name="firstName"
                                    placeholder="John"
                                    value="{{ old('firstName') }}"
                                    required
                                    autofocus
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 @error('firstName') border-red-600 @enderror"
                                    aria-required="true"
                                />
                            </div>
                            @error('firstName')
                            <p class="mt-1 text-sm text-red-600" id="firstNameError">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <!-- Last Name Field -->
                        <div class="input-group">
                            <label
                                for="lastName"
                                class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200"
                                >Last Name</label
                            >
                            <div class="relative">
                                <div
                                    class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                                >
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input
                                    type="text"
                                    id="lastName"
                                    name="lastName"
                                    placeholder="Doe"
                                    value="{{ old('lastName') }}"
                                    required
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 @error('lastName') border-red-600 @enderror"
                                    aria-required="true"
                                />
                            </div>
                            @error('lastName')
                            <p class="mt-1 text-sm text-red-600" id="lastNameError">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-6 input-group">
                        <label
                            for="email"
                            class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200"
                            >Email Address</label
                        >
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                            >
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="you@example.com"
                                value="{{ old('email') }}"
                                required
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 @error('email') border-red-600 @enderror"
                                aria-required="true"
                            />
                        </div>
                        @error('email')
                        <p class="mt-1 text-sm text-red-600" id="emailError">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                    <div class="mb-6 input-group">
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 @error('password') border-red-600 @enderror" 
                                placeholder="Enter your password"/>
                        </div>
                        @error('password')
                        <p class="mt-1 text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                    <div class="mb-6 input-group">
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                required 
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 @error('password_confirmation') border-red-600 @enderror" 
                                placeholder="Confirm your password"/>
                        </div>
                        @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-6">
                        <label
                            class="block text-sm font-semibold text-gray-700 mb-3"
                            >Select Your Role</label
                        >
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Volunteer Role -->
                            <div
                                class="role-card border-2 rounded-xl p-4 cursor-pointer @if(old('role') === 'volunteer') selected border-orange-500 bg-orange-50 @else border-gray-200 @endif"
                                onclick="selectRole('volunteer')"
                            >
                                <input
                                    type="radio"
                                    id="volunteerRole"
                                    name="role"
                                    value="volunteer"
                                    class="hidden"
                                    required
                                    @if(old('role') === 'volunteer') checked @endif
                                />
                                <div class="flex items-start">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3"
                                    >
                                        <i class="fas fa-hands-helping text-blue-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 mb-1">
                                            Volunteer
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            Help make a difference in your community
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Admin Role -->
                            <div
                                class="role-card border-2 rounded-xl p-4 cursor-pointer @if(old('role') === 'admin') selected border-orange-500 bg-orange-50 @else border-gray-200 @endif"
                                onclick="selectRole('admin')"
                            >
                                <input
                                    type="radio"
                                    id="adminRole"
                                    name="role"
                                    value="admin"
                                    class="hidden"
                                    required
                                    @if(old('role') === 'admin') checked @endif
                                />
                                <div class="flex items-start">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-3"
                                    >
                                        <i
                                            class="fas fa-user-shield text-purple-600 text-xl"
                                        ></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 mb-1">
                                            Admin
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            Manage and coordinate activities
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('role')
                        <p class="mt-2 text-sm text-red-600" id="roleError">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="mb-8">
                        <label
                            class="flex items-start cursor-pointer group"
                            for="terms"
                        >
                            <input
                                type="checkbox"
                                id="terms"
                                name="terms"
                                required
                                class="w-4 h-4 mt-1 rounded border-gray-300 text-orange-600 focus:ring-2 focus:ring-orange-500 focus:ring-offset-0 transition cursor-pointer"
                                {{ old('terms') ? 'checked' : '' }}
                            />
                            <span
                                class="ml-2 text-sm text-gray-700 group-hover:text-gray-900 transition-colors select-none"
                            >
                                I agree to the
                                <a
                                    href="#"
                                    class="text-orange-600 hover:text-orange-700 underline"
                                    >Terms of Service</a
                                >
                                and
                                <a
                                    href="#"
                                    class="text-orange-600 hover:text-orange-700 underline"
                                    >Privacy Policy</a
                                >
                            </span>
                        </label>
                        @error('terms')
                        <p class="mt-1 ml-6 text-sm text-red-600" id="termsError">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-orange-600 to-orange-500 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-xl hover:from-orange-700 hover:to-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-300 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0"
                    >
                        <span class="inline-flex items-center justify-center">
                            Create Account
                            <i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                <p class="text-center text-sm text-gray-600">
                    Already have an account?
                    <a
                        href="{{ route('login') }}"
                        class="font-semibold text-orange-600 hover:text-orange-700 transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 rounded px-1"
                    >
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        let selectedRole = @json(old('role'));
        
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

        function selectRole(role) {
            selectedRole = role;

            // Remove selected class from all cards
            document.querySelectorAll('.role-card').forEach((card) => {
                card.classList.remove('selected');
            });

            // Add selected class to clicked card
            const selectedCard = document
                .querySelector(`input[value="${role}"]`)
                .closest('.role-card');
            selectedCard.classList.add('selected');

            // Check the radio button
            document.getElementById(role + 'Role').checked = true;

            // Hide error if showing
            const roleError = document.getElementById('roleError');
            if (roleError) {
                roleError.classList.add('hidden');
            }
        }

        // If old role exists, ensure the UI matches
        document.addEventListener('DOMContentLoaded', () => {
            if (selectedRole) {
                selectRole(selectedRole);
            }
        });
    </script>
</body>
</html>
