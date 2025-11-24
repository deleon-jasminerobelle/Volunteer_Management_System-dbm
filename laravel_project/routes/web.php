<?php

use App\Http\Controllers\VolunteerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\VolunteerMiddleware;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Add password reset routes without middleware
Route::get('password/reset', [App\Http\Controllers\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\PasswordResetController::class, 'reset'])->name('password.update');

// Logout route without middleware
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes for volunteer functionality without middleware protection
Route::get('/volunteer/dashboard', [VolunteerController::class, 'dashboard'])->name('volunteer.dashboard');

Route::get('/volunteer/profile/edit', [VolunteerController::class, 'editProfile'])->name('volunteer.profile.edit');
Route::put('/volunteer/profile', [VolunteerController::class, 'updateProfile'])->name('volunteer.profile.update');
Route::delete('/volunteer/profile', [VolunteerController::class, 'destroyProfile'])->name('volunteer.profile.destroy');

// New route for volunteer form submission
Route::post('/volunteer/submit', [VolunteerController::class, 'volunteerSubmit'])->name('volunteer.submit');

Route::get('/volunteer/events', [VolunteerController::class, 'events'])->name('volunteer.events');
Route::get('/volunteer/events/{event}', [VolunteerController::class, 'showEvent'])->name('volunteer.event.show');

Route::post('/volunteer/poll', [VolunteerController::class, 'submitPoll'])->name('volunteer.poll.submit');
Route::put('/volunteer/poll/{poll}', [VolunteerController::class, 'updatePoll'])->name('volunteer.poll.update');
Route::delete('/volunteer/poll/{poll}', [VolunteerController::class, 'destroyPoll'])->name('volunteer.poll.destroy');

Route::get('/volunteer/history', [VolunteerController::class, 'history'])->name('volunteer.history');

// Optional: Legacy route for backward compatibility without middleware
Route::get('/volunteer/form', [\App\Http\Controllers\VolunteerController::class, 'showForm'])->name('volunteer.form');

