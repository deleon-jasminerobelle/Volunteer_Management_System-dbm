<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'first_name',
        'last_name',
        'facebook_name',
        'birthdate',
        'address',
        'mobile_number',
        'education',
        'training_experience',
        'skills_hobbies',
        'availability',
        'preferred_volunteering',
        'lifegroup_member',
        'emergency_contact',
        'classes_training',
    ];
}
