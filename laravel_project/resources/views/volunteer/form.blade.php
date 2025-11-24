<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Form</title>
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
        .step-indicator {
            position: relative;
        }
        .step-indicator::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100%;
            height: 2px;
            background: #e5e7eb;
            z-index: -1;
        }
        .step-indicator:last-child::after {
            display: none;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 via-white to-orange-50 min-h-screen py-8 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl shadow-lg mb-4">
                <i class="fas fa-hands-helping text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-3">Volunteer Sign-Up</h1>
            <p class="text-gray-600 text-lg">Join our community and make a difference</p>
        </div>

        <!-- Progress Steps -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
            <div class="flex items-center justify-between max-w-2xl mx-auto">
                <div class="flex items-center gap-3 step-indicator flex-1">
                    <div class="w-10 h-10 rounded-full bg-orange-600 text-white flex items-center justify-center font-bold shadow-md">
                        1
                    </div>
                    <span class="text-sm font-semibold text-orange-600 hidden sm:inline">Personal Info</span>
                </div>
                <div class="flex items-center gap-3 step-indicator flex-1">
                    <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold">
                        2
                    </div>
                    <span class="text-sm font-medium text-gray-500 hidden sm:inline">Experience</span>
                </div>
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold">
                        3
                    </div>
                    <span class="text-sm font-medium text-gray-500 hidden sm:inline">Preferences</span>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8 lg:p-10">
                <!-- Success Message -->
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg fade-in hidden" id="successAlert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-xl mr-3"></i>
                        <div>
                            <p class="font-semibold">Success!</p>
                            <p class="text-sm">Your volunteer application has been submitted.</p>
                        </div>
                    </div>
                </div>

                <!-- Error Messages -->
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg fade-in hidden" id="errorAlert">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-xl mt-0.5 mr-3"></i>
                        <div class="flex-1">
                            <p class="font-semibold mb-2">Please fix the following errors:</p>
                            <ul class="list-disc pl-5 space-y-1 text-sm" id="errorList">
                                <li>Please fill in all required fields</li>
                            </ul>
                        </div>
                    </div>
                </div>

<form id="volunteerForm" method="POST" action="{{ route('volunteer.submit') }}" novalidate>
    @csrf
                    <!-- Section 1: Personal Information -->
                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                                <i class="fas fa-user"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Personal Information</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Email -->
                            <div class="input-group">
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Email Address <span class="text-red-500">*</span>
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
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- First Name -->
                            <div class="input-group">
                                <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    First Name <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="first_name" 
                                        name="first_name"
                                        placeholder="John"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Last Name -->
                            <div class="input-group">
                                <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Last Name <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="last_name" 
                                        name="last_name"
                                        placeholder="Doe"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Facebook Name -->
                            <div class="input-group">
                                <label for="facebook_name" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Facebook Name
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fab fa-facebook text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="facebook_name" 
                                        name="facebook_name"
                                        placeholder="Your Facebook name"
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Birthdate -->
                            <div class="input-group">
                                <label for="birthdate" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Birthdate <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="date" 
                                        id="birthdate" 
                                        name="birthdate"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none"
                                    />
                                </div>
                            </div>

                            <!-- Mobile Number -->
                            <div class="input-group">
                                <label for="mobile_number" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Mobile Number <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="tel" 
                                        id="mobile_number" 
                                        name="mobile_number"
                                        placeholder="+63 912 345 6789"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="input-group md:col-span-2">
                                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Address <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute top-3 left-0 pl-4 flex items-start pointer-events-none">
                                        <i class="fas fa-home text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="address" 
                                        name="address"
                                        placeholder="Street, City, Province"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Emergency Contact -->
                            <div class="input-group md:col-span-2">
                                <label for="emergency_contact" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Emergency Contact <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-ambulance text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="emergency_contact" 
                                        name="emergency_contact"
                                        placeholder="Name and phone number"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Education & Experience -->
                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Education & Experience</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Education -->
                            <div class="input-group">
                                <label for="education" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Educational Attainment <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-school text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="education" 
                                        name="education"
                                        placeholder="e.g., Bachelor's Degree"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Lifegroup -->
                            <div class="input-group">
                                <label for="lifegroup_member" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Are you part of a lifegroup?
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-users text-gray-400"></i>
                                    </div>
                                    <select 
                                        id="lifegroup_member" 
                                        name="lifegroup_member"
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none appearance-none bg-white"
                                    >
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Training Experience -->
                            <div class="input-group md:col-span-2">
                                <label for="training_experience" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Training and Experience
                                </label>
                                <div class="relative">
                                    <div class="absolute top-3 left-0 pl-4 flex items-start pointer-events-none">
                                        <i class="fas fa-certificate text-gray-400"></i>
                                    </div>
                                    <textarea 
                                        id="training_experience" 
                                        name="training_experience"
                                        rows="4"
                                        placeholder="Describe your relevant training and experience..."
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 resize-none"
                                    ></textarea>
                                </div>
                            </div>

                            <!-- Skills/Hobbies -->
                            <div class="input-group md:col-span-2">
                                <label for="skills_hobbies" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Skills or Hobbies
                                </label>
                                <div class="relative">
                                    <div class="absolute top-3 left-0 pl-4 flex items-start pointer-events-none">
                                        <i class="fas fa-lightbulb text-gray-400"></i>
                                    </div>
                                    <textarea 
                                        id="skills_hobbies" 
                                        name="skills_hobbies"
                                        rows="4"
                                        placeholder="Share your skills, hobbies, and interests..."
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 resize-none"
                                    ></textarea>
                                </div>
                            </div>

                            <!-- Classes and Training -->
                            <div class="input-group md:col-span-2">
                                <label for="classes_training" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Classes and Training Attended
                                </label>
                                <div class="relative">
                                    <div class="absolute top-3 left-0 pl-4 flex items-start pointer-events-none">
                                        <i class="fas fa-book-reader text-gray-400"></i>
                                    </div>
                                    <textarea 
                                        id="classes_training" 
                                        name="classes_training"
                                        rows="4"
                                        placeholder="List any relevant classes or training programs..."
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400 resize-none"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Volunteer Preferences -->
                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900">Volunteer Preferences</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Availability -->
                            <div class="input-group">
                                <label for="availability" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Availability <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-clock text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="availability" 
                                        name="availability"
                                        placeholder="e.g., Weekends, Evenings"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>

                            <!-- Preferred Volunteering -->
                            <div class="input-group">
                                <label for="preferred_volunteering" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors duration-200">
                                    Where do you want to volunteer? <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="preferred_volunteering" 
                                        name="preferred_volunteering"
                                        placeholder="e.g., Community outreach, Youth ministry"
                                        required
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-200 outline-none placeholder-gray-400"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-6 border-t border-gray-200">
                        <button 
                            type="button"
                            onclick="window.history.back()"
                            class="w-full sm:w-auto px-8 py-3.5 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-300 transition-all duration-200"
                        >
                            <i class="fas fa-arrow-left mr-2"></i>
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-orange-600 to-orange-500 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-orange-700 hover:to-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-300 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0"
                        >
                            <i class="fas fa-paper-plane mr-2"></i>
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="text-center mt-8">
            <p class="text-sm text-gray-600">
                <i class="fas fa-info-circle mr-1"></i>
                Questions? Contact us at <a href="mailto:volunteer@example.com" class="text-orange-600 hover:text-orange-700 font-semibold">volunteer@example.com</a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById('volunteerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get all required fields
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            const errors = [];
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-500');
                    errors.push(`${field.previousElementSibling.textContent.replace('*', '').trim()} is required`);
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            // Email validation
            const email = document.getElementById('email');
            if (email.value && !email.value.includes('@')) {
                isValid = false;
                email.classList.add('border-red-500');
                if (!errors.includes('Please enter a valid email address')) {
                    errors.push('Please enter a valid email address');
                }
            }
            
            if (isValid) {
                // Show success message
                document.getElementById('successAlert').classList.remove('hidden');
                document.getElementById('errorAlert').classList.add('hidden');
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
                
                // Reset form after 2 seconds
                setTimeout(() => {
                    this.reset();
                    document.getElementById('successAlert').classList.add('hidden');
                }, 3000);
            } else {
                // Show error message
                document.getElementById('errorAlert').classList.remove('hidden');
                document.getElementById('successAlert').classList.add('hidden');
                
                // Update error list
                const errorList = document.getElementById('errorList');
                errorList.innerHTML = errors.map(err => `<li>${err}</li>`).join('');
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        // Remove error styling on input
        document.querySelectorAll('input, textarea, select').forEach(field => {
            field.addEventListener('input', function() {
                this.classList.remove('border-red-500');
            });
        });
    </script>
</body>
</html>
