{{-- resources/views/volunteer/dashboard.blade.php --}}
@extends('layout.app')

@section('title', 'Volunteer Dashboard')

@section('content')
    <!-- Header Section -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-extrabold text-orange-600">Volunteer Dashboard</h1>
            <p class="text-gray-600 mt-2">Welcome back, {{ auth()->user()->first_name }}!</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="bg-orange-600 hover:bg-orange-700 text-white font-bold px-6 py-3 rounded-xl shadow-lg transition focus:outline-none focus:ring-4 focus:ring-orange-300">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </button>
        </form>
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

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Profile Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 mb-6">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mr-4">
                    {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h2>
                    <p class="text-gray-600">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <a href="{{ route('volunteer.profile.edit') }}"
               class="bg-orange-600 hover:bg-orange-700 text-white font-semibold px-4 py-2 rounded-lg transition">
               <i class="fas fa-edit mr-2"></i>Edit Profile
            </a>
        </div>

        @if(isset($profile))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4 pt-4 border-t border-gray-200">
                <div>
                    <p class="text-sm text-gray-600">Phone</p>
                    <p class="font-semibold">{{ $profile->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Skills</p>
                    <p class="font-semibold">{{ $profile->skills ?? 'Not provided' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Hours Volunteered</p>
                    <p class="font-semibold text-orange-600">{{ $profile->total_hours ?? 0 }} hours</p>
                </div>
            </div>
        @else
            <div class="mt-4 pt-4 border-t border-gray-200 bg-orange-50 p-4 rounded-lg">
                <p class="text-orange-800">Complete your profile to get started with volunteering!</p>
            </div>
        @endif
    </div>

    <!-- Main Dashboard Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Upcoming Events Card -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 border border-gray-200">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Upcoming Events</h2>
                <a href="{{ route('volunteer.events') }}" class="text-orange-600 hover:text-orange-700 font-semibold">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            @if(isset($events) && $events->count() > 0)
                <div class="space-y-4">
                    @foreach($events->take(3) as $event)
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-orange-300 transition">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-gray-900">{{ $event->title }}</h3>
                                    <p class="text-gray-600 text-sm mt-1">{{ $event->description }}</p>
                                </div>
                                @if(!$event->userHasResponded(auth()->id()))
                                    <button onclick="openPollModal({{ $event->id }}, '{{ $event->title }}')"
                                            class="ml-4 bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition whitespace-nowrap">
                                        <i class="fas fa-poll mr-2"></i>Respond
                                    </button>
                                @else
                                    <span class="ml-4 bg-green-100 text-green-700 px-4 py-2 rounded-lg whitespace-nowrap">
                                        <i class="fas fa-check mr-2"></i>Responded
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center text-sm text-gray-600 mt-3">
                                <i class="fas fa-calendar mr-2"></i>
                                <span>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-clock mr-2"></i>
                                <span>{{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-calendar-times text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-600">No upcoming events at the moment.</p>
                </div>
            @endif
        </div>

        <!-- Quick Stats Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Your Stats</h2>
            <div class="space-y-4">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-blue-600 font-semibold">Events Attended</p>
                            <p class="text-3xl font-bold text-blue-700">{{ $attendedEvents ?? 0 }}</p>
                        </div>
                        <i class="fas fa-calendar-check text-blue-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-green-600 font-semibold">Total Hours</p>
                            <p class="text-3xl font-bold text-green-700">{{ $totalHours ?? 0 }}</p>
                        </div>
                        <i class="fas fa-clock text-green-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-orange-600 font-semibold">Pending Responses</p>
                            <p class="text-3xl font-bold text-orange-700">{{ $pendingPolls ?? 0 }}</p>
                        </div>
                        <i class="fas fa-poll text-orange-500 text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-user-edit text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold">Profile</h3>
            </div>
            <p class="mb-4 text-orange-50">Manage your volunteer profile and information</p>
            <a href="{{ route('volunteer.profile.edit') }}"
               class="inline-block bg-white text-orange-600 px-4 py-2 rounded-lg font-semibold hover:bg-orange-50 transition">
               Manage Profile <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold">Events</h3>
            </div>
            <p class="mb-4 text-blue-50">Browse and sign up for volunteer opportunities</p>
            <a href="{{ route('volunteer.events') }}"
               class="inline-block bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 transition">
               View Events <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-history text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold">History</h3>
            </div>
            <p class="mb-4 text-purple-50">View your volunteer history and certificates</p>
            <a href="{{ route('volunteer.history') }}"
               class="inline-block bg-white text-purple-600 px-4 py-2 rounded-lg font-semibold hover:bg-purple-50 transition">
               View History <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Event Poll Modal -->
    <div id="pollModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-2xl font-bold text-gray-900" id="pollModalTitle">Event Availability</h3>
                <button onclick="closePollModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="pollForm" method="POST" action="{{ route('volunteer.poll.submit') }}">
                @csrf
                <input type="hidden" name="event_id" id="pollEventId">
                
                <div class="p-6 space-y-6">
                    <!-- Availability Status -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Can you attend this event?</label>
                        <div class="grid grid-cols-3 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="availability" value="yes" class="hidden peer" required>
                                <div class="border-2 border-gray-300 rounded-lg p-4 text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition">
                                    <i class="fas fa-check-circle text-3xl text-gray-400 peer-checked:text-green-500 mb-2"></i>
                                    <p class="font-semibold">Yes</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="availability" value="maybe" class="hidden peer" required>
                                <div class="border-2 border-gray-300 rounded-lg p-4 text-center peer-checked:border-yellow-500 peer-checked:bg-yellow-50 transition">
                                    <i class="fas fa-question-circle text-3xl text-gray-400 peer-checked:text-yellow-500 mb-2"></i>
                                    <p class="font-semibold">Maybe</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="availability" value="no" class="hidden peer" required>
                                <div class="border-2 border-gray-300 rounded-lg p-4 text-center peer-checked:border-red-500 peer-checked:bg-red-50 transition">
                                    <i class="fas fa-times-circle text-3xl text-gray-400 peer-checked:text-red-500 mb-2"></i>
                                    <p class="font-semibold">No</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Available Time Slots -->
                    <div id="timeSlotSection" class="hidden">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Select your available time slots</label>
                        <div class="space-y-2" id="timeSlotContainer">
                            <!-- Time slots will be dynamically inserted here -->
                        </div>
                    </div>

                    <!-- Comments -->
                    <div>
                        <label for="comments" class="block text-sm font-bold text-gray-700 mb-2">
                            Additional Comments (Optional)
                        </label>
                        <textarea name="comments" id="comments" rows="3"
                                  class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                                  placeholder="Any notes or special requirements..."></textarea>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-200 flex justify-end gap-3">
                    <button type="button" onclick="closePollModal()"
                            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-6 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold transition">
                        Submit Response
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPollModal(eventId, eventTitle) {
            document.getElementById('pollModal').classList.remove('hidden');
            document.getElementById('pollModalTitle').textContent = eventTitle;
            document.getElementById('pollEventId').value = eventId;
            
            // Generate time slots (example: 8 AM to 5 PM in 1-hour intervals)
            generateTimeSlots();
            
            // Add event listener for availability change
            document.querySelectorAll('input[name="availability"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const timeSlotSection = document.getElementById('timeSlotSection');
                    if (this.value === 'yes' || this.value === 'maybe') {
                        timeSlotSection.classList.remove('hidden');
                    } else {
                        timeSlotSection.classList.add('hidden');
                    }
                });
            });
        }

        function closePollModal() {
            document.getElementById('pollModal').classList.add('hidden');
            document.getElementById('pollForm').reset();
            document.getElementById('timeSlotSection').classList.add('hidden');
        }

        function generateTimeSlots() {
            const container = document.getElementById('timeSlotContainer');
            const times = [
                '8:00 AM - 9:00 AM',
                '9:00 AM - 10:00 AM',
                '10:00 AM - 11:00 AM',
                '11:00 AM - 12:00 PM',
                '12:00 PM - 1:00 PM',
                '1:00 PM - 2:00 PM',
                '2:00 PM - 3:00 PM',
                '3:00 PM - 4:00 PM',
                '4:00 PM - 5:00 PM'
            ];
            
            container.innerHTML = times.map((time, index) => `
                <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                    <input type="checkbox" name="time_slots[]" value="${time}" 
                           class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                    <span class="ml-3 text-gray-700">${time}</span>
                </label>
            `).join('');
        }

        // Close modal when clicking outside
        document.getElementById('pollModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePollModal();
            }
        });
    </script>
@endsection