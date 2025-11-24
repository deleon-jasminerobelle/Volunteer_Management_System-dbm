<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'skills',
        'interests',
        'availability',
        'emergency_contact_name',
        'emergency_contact_phone',
        'bio',
        'total_hours',
    ];

    protected $casts = [
        'interests' => 'array',
        'availability' => 'array',
        'date_of_birth' => 'date',
        'total_hours' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
