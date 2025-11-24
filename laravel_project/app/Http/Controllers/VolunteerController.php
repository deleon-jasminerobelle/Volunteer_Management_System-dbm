<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Volunteer;

class VolunteerController extends Controller
{
    public function showForm()
    {
        return view('volunteer.form');
    }

    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'facebook_name' => 'nullable|string|max:255',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'education' => 'required|string|max:255',
            'training_experience' => 'nullable|string',
            'skills_hobbies' => 'nullable|string',
            'availability' => 'required|string|max:255',
            'preferred_volunteering' => 'required|string|max:255',
            'lifegroup_member' => 'required|in:yes,no',
            'emergency_contact' => 'required|string|max:255',
            'classes_training' => 'nullable|string',
        ]);

        Volunteer::create($validated);

        return redirect()->route('volunteer.form')->with('success', 'Volunteer form submitted successfully!');
    }
}
