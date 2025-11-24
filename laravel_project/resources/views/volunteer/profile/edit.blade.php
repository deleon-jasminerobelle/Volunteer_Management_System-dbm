@extends('layout.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('volunteer.dashboard') }}" class="text-orange-600 hover:text-orange-700 font-semibold mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
            <h1 class="text-4xl font-extrabold text-gray-900">Edit Profile</h1>
            <p class="text-gray-600 mt-2">Update your volunteer information</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
                    <div class="flex-1">
                        <p class="font-semibold mb-1">Please fix the following errors:</p>
                        <ul class="list-disc pl-5 space-y-1 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('volunteer.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Personal Information Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-user mr-3 text-orange-600"></i>
                    Personal Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- First Name -->
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">
                            First Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="first_name" id="first_name" required
                               value="{{ old('first_name', $user->first_name) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Last Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="last_name" id="last_name" required
                               value="{{ old('last_name', $user->last_name) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" required
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" name="phone" id="phone"
                               value="{{ old('phone', $volunteer->phone ?? '') }}"
                               placeholder="+1 (555) 123-4567"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 mb-2">
                            Date of Birth
                        </label>
                        <input type="date" name="date_of_birth" id="date_of_birth"
                               value="{{ old('date_of_birth', $volunteer->date_of_birth ?? '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">
                            Gender
                        </label>
                        <select name="gender" id="gender"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender', $volunteer->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $volunteer->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $volunteer->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                            <option value="prefer_not_to_say" {{ old('gender', $volunteer->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <!-- Address -->
                <div class="mt-6">
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                        Address
                    </label>
                    <textarea name="address" id="address" rows="2"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                              placeholder="Enter your full address">{{ old('address', $volunteer->address ?? '') }}</textarea>
                </div>
            </div>

            <!-- Volunteer Information Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-hands-helping mr-3 text-orange-600"></i>
                    Volunteer Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Skills -->
                    <div class="md:col-span-2">
                        <label for="skills" class="block text-sm font-semibold text-gray-700 mb-2">
                            Skills & Expertise
                        </label>
                        <input type="text" name="skills" id="skills"
                               value="{{ old('skills', $volunteer->skills_hobbies ?? '') }}"
                               placeholder="e.g., First Aid, Teaching, Event Planning"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                        <p class="text-sm text-gray-600 mt-1">Separate multiple skills with commas</p>
                    </div>

                    <!-- Interests -->
                    <div class="md:col-span-2">
                        <label for="interests" class="block text-sm font-semibold text-gray-700 mb-2">
                            Areas of Interest
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @php
                                $interestOptions = ['Education', 'Healthcare', 'Environment', 'Animals', 'Elderly Care', 'Youth Programs', 'Disaster Relief', 'Community Events', 'Food Banks'];
                                $selectedInterests = old('interests', $volunteer->interests ?? []);
                                if (is_string($selectedInterests)) {
                                    $selectedInterests = json_decode($selectedInterests, true) ?? [];
                                }
                            @endphp
                            @foreach($interestOptions as $interest)
                                <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-orange-50 cursor-pointer transition">
                                    <input type="checkbox" name="interests[]" value="{{ $interest }}"
                                           {{ in_array($interest, $selectedInterests) ? 'checked' : '' }}
                                           class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">{{ $interest }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Availability -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            General Availability
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @php
                                $availabilityOptions = ['Weekday Mornings', 'Weekday Afternoons', 'Weekday Evenings', 'Weekend Mornings', 'Weekend Afternoons', 'Weekend Evenings', 'Flexible', 'On-Call'];
                                $selectedAvailability = old('availability', $volunteer->availability ?? []);
                                if (is_string($selectedAvailability)) {
                                    $selectedAvailability = json_decode($selectedAvailability, true) ?? [];
                                }
                            @endphp
                            @foreach($availabilityOptions as $availability)
                                <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-orange-50 cursor-pointer transition">
                                    <input type="checkbox" name="availability[]" value="{{ $availability }}"
                                           {{ in_array($availability, $selectedAvailability) ? 'checked' : '' }}
                                           class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">{{ $availability }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Emergency Contact Name
                        </label>
                        <input type="text" name="emergency_contact_name" id="emergency_contact_name"
                               value="{{ old('emergency_contact_name', $volunteer->emergency_contact_name ?? '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Emergency Contact Phone
                        </label>
                        <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone"
                               value="{{ old('emergency_contact_phone', $volunteer->emergency_contact_phone ?? '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>
                </div>

                <!-- Bio -->
                <div class="mt-6">
                    <label for="bio" class="block text-sm font-semibold text-gray-700 mb-2">
                        About Me
                    </label>
                    <textarea name="bio" id="bio" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                              placeholder="Tell us a bit about yourself and why you want to volunteer...">{{ old('bio', $volunteer->bio ?? '') }}</textarea>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-lock mr-3 text-orange-600"></i>
                    Change Password
                </h2>
                <p class="text-gray-600 mb-4">Leave blank if you don't want to change your password</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Current Password
                        </label>
                        <input type="password" name="current_password" id="current_password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <div></div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            New Password
                        </label>
                        <input type="password" name="password" id="password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm New Password
                        </label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between items-center">
                <button type="button" onclick="confirmDelete()"
                        class="px-6 py-3 border border-red-300 text-red-600 rounded-xl font-semibold hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i>Delete Account
                </button>
                <div class="flex gap-3">
                    <a href="{{ route('volunteer.dashboard') }}"
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-xl font-semibold shadow-lg transition">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </form>

        <!-- Delete Account Form (Hidden) -->
        <form id="deleteForm" method="POST" action="{{ route('volunteer.profile.destroy') }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>

    <script>
        function confirmDelete() {
            if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
                if (confirm('This will permanently delete all your data. Are you absolutely sure?')) {
                    document.getElementById('deleteForm').submit();
                }
            }
        }
    </script>
@endsection
