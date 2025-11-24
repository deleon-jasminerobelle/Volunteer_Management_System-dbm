<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VolunteerProfile;
use App\Models\Event;
use App\Models\EventPoll;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Session;

class VolunteerController extends Controller
{
    /**
     * Display the volunteer dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $profile = $user->volunteerProfile;
        
        // Get upcoming events
        $events = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->get();
        
        // Get stats
        $attendedEvents = EventPoll::where('user_id', $user->id)
            ->where('availability', 'yes')
            ->count();
        
        $totalHours = $profile->total_hours ?? 0;
        
        $pendingPolls = Event::whereDoesntHave('polls', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('date', '>=', now())->count();
        
        return view('dashboard.volunteer', compact(
            'profile',
            'events',
            'attendedEvents',
            'totalHours',
            'pendingPolls'
        ));
    }

    /**
     * Show the volunteer sign-up form.
     */
    public function showForm()
    {
        return view('volunteer.form');
    }

    /**
     * Update the volunteer profile.
     */
    public function updateProfile(\Illuminate\Http\Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validatedUser = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
        ]);

        $validatedProfile = $request->validate([
            'facebook_name' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
            'interests' => ['nullable', 'array'],
            'availability' => ['nullable', 'array'],
        ]);

        // Update user basic details
        $user->update($validatedUser);

        // Prepare interests and availability as JSON
        $profileData = [
            'facebook_name' => $validatedProfile['facebook_name'] ?? null,
            'date_of_birth' => $validatedProfile['date_of_birth'] ?? null,
            'phone' => $validatedProfile['phone'] ?? null,
            'address' => $validatedProfile['address'] ?? null,
            'emergency_contact_name' => $validatedProfile['emergency_contact_name'] ?? null,
            'skills' => $validatedProfile['skills'] ?? null,
            'bio' => $validatedProfile['bio'] ?? null,
            'interests' => isset($validatedProfile['interests']) ? json_encode($validatedProfile['interests']) : json_encode([]),
            'availability' => isset($validatedProfile['availability']) ? json_encode($validatedProfile['availability']) : json_encode([]),
        ];

        // Update or create volunteer profile
        if ($user->volunteerProfile) {
            $user->volunteerProfile->update($profileData);
        } else {
            $user->volunteerProfile()->create($profileData);
        }

        return redirect()->route('volunteer.profile.edit')->with('success', 'Profile updated successfully!');
    }

    /**
     * Show the profile edit form.
     */
    public function editProfile()
    {
        $user = Auth::user();
        $profile = $user->volunteerProfile ?? new VolunteerProfile();
        
        return view('volunteer.profile.edit', compact('user', 'profile'));
    }

    /**
     * Update the volunteer profile.
     */
    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @phpstan-param \Illuminate\Http\Request $request
     */
public function volunteerSubmit(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $validatedUser = $request->validate([
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'first_name' => ['required', 'string', 'max:255'],
        'last_name' => ['required', 'string', 'max:255'],
    ]);

    $validatedProfile = $request->validate([
        'facebook_name' => ['nullable', 'string', 'max:255'],
        'birthdate' => ['required', 'date', 'before:today'],
        'mobile_number' => ['required', 'string', 'max:20'],
        'address' => ['required', 'string', 'max:500'],
        'emergency_contact' => ['required', 'string', 'max:255'],
        'education' => ['required', 'string', 'max:255'],
        'lifegroup_member' => ['nullable', 'string', 'in:yes,no'],
        'training_experience' => ['nullable', 'string'],
        'skills_hobbies' => ['nullable', 'string'],
        'classes_training' => ['nullable', 'string'],
        'availability' => ['required', 'string', 'max:255'],
        'preferred_volunteering' => ['required', 'string', 'max:255'],
    ]);

    // Update user basic details
    $user->update($validatedUser);

    // Prepare profile data mapping from form inputs
    $profileData = [
        'date_of_birth' => $validatedProfile['birthdate'],
        'phone' => $validatedProfile['mobile_number'],
        'facebook_name' => $validatedProfile['facebook_name'] ?? null,
        'address' => $validatedProfile['address'],
        'emergency_contact_name' => $validatedProfile['emergency_contact'], // storing full string here
        'skills' => $validatedProfile['skills_hobbies'] ?? null,
        'bio' => $validatedProfile['training_experience'] ?? null,
        'interests' => json_encode([]), // no interests field in form, can be empty
        'availability' => json_encode([$validatedProfile['availability']]), // single string stored as json array
    ];

    // Update or create volunteer profile
    if ($user->volunteerProfile) {
        $user->volunteerProfile->update($profileData);
    } else {
        $user->volunteerProfile()->create($profileData);
    }

    return redirect()->route('volunteer.dashboard')->with('success', 'Volunteer application submitted successfully!');
}

    /**
     * Delete the volunteer account.
     */
/**
 * @return \Illuminate\Http\RedirectResponse
 */
public function destroyProfile()
{
    /** @var User $user */
    $user = Auth::user();
    
    // Delete profile
    $profile = $user->volunteerProfile;
    if ($profile) {
        $profile->delete();
    }
    
    // Delete all event polls
    EventPoll::where('user_id', $user->id)->delete();
    
    // Logout and delete user
    Auth::logout();
    $user->delete();
    
    return redirect()->route('login')
        ->with('success', 'Your account has been deleted successfully.');
}

    /**
     * Display all events.
     */
    public function events()
    {
        $upcomingEvents = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->paginate(10);
        
        $pastEvents = Event::where('date', '<', now())
            ->orderBy('date', 'desc')
            ->paginate(10);
        
        return view('volunteer.events', compact('upcomingEvents', 'pastEvents'));
    }

    /**
     * Submit event poll response.
     */
    public function submitPoll(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'availability' => ['required', 'in:yes,maybe,no'],
            'time_slots' => ['nullable', 'array'],
            'time_slots.*' => ['string'],
            'comments' => ['nullable', 'string', 'max:500'],
        ]);
        
        $user = Auth::user();
        
        // Check if user already responded
        $existingPoll = EventPoll::where('user_id', $user->id)
            ->where('event_id', $validated['event_id'])
            ->first();
        
        if ($existingPoll) {
            return redirect()->back()
                ->with('error', 'You have already responded to this event.');
        }
        
        // Create poll response
        EventPoll::create([
            'user_id' => $user->id,
            'event_id' => $validated['event_id'],
            'availability' => $validated['availability'],
            'time_slots' => json_encode($request->time_slots ?? []),
            'comments' => $validated['comments'] ?? null,
        ]);
        
        return redirect()->back()
            ->with('success', 'Your availability has been submitted successfully!');
    }

    /**
     * Display volunteer history.
     */
    public function history()
    {
        $user = Auth::user();
        
        $attendedEvents = Event::whereHas('polls', function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('availability', 'yes');
        })->where('date', '<', now())
          ->orderBy('date', 'desc')
          ->paginate(10);
        
        return view('volunteer.history', compact('attendedEvents'));
    }

    /**
     * View event details.
     */
    public function showEvent(Event $event)
    {
        $userPoll = EventPoll::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();
        
        return view('volunteer.event-details', compact('event', 'userPoll'));
    }

    /**
     * Update poll response.
     */
    public function updatePoll(Request $request, EventPoll $poll)
    {
        // Ensure the poll belongs to the authenticated user
        if ($poll->user_id !== Auth::id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'availability' => ['required', 'in:yes,maybe,no'],
            'time_slots' => ['nullable', 'array'],
            'time_slots.*' => ['string'],
            'comments' => ['nullable', 'string', 'max:500'],
        ]);
        
        $poll->update([
            'availability' => $validated['availability'],
            'time_slots' => json_encode($request->time_slots ?? []),
            'comments' => $validated['comments'] ?? null,
        ]);
        
        return redirect()->back()
            ->with('success', 'Your response has been updated successfully!');
    }

    /**
     * Delete poll response.
     */
    public function destroyPoll(EventPoll $poll)
    {
        // Ensure the poll belongs to the authenticated user
        if ($poll->user_id !== Auth::id()) {
            abort(403);
        }
        
        $poll->delete();
        
        return redirect()->back()
            ->with('success', 'Your response has been deleted successfully.');
    }
}

