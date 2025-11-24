<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'start_time',
        'end_time',
        'location',
        'max_volunteers',
        'skills_required',
        'status',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'skills_required' => 'array',
    ];

    public function polls()
    {
        return $this->hasMany(EventPoll::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function userHasResponded($userId)
    {
        return $this->polls()->where('user_id', $userId)->exists();
    }

    public function getAvailableVolunteersCount()
    {
        return $this->polls()->where('availability', 'yes')->count();
    }

    public function getMaybeVolunteersCount()
    {
        return $this->polls()->where('availability', 'maybe')->count();
    }

    public function getUnavailableVolunteersCount()
    {
        return $this->polls()->where('availability', 'no')->count();
    }
}
