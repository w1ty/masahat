<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Homepage
Route::get('/', function () {
    $courses = \App\Models\Course::where('status', 'Active')->with('trainer')->get();
    return view('welcome', compact('courses'));
})->name('home');

// Course Detail (public)
Route::get('/courses/{course}', function (\App\Models\Course $course) {
    $course->load('trainer');
    return view('courses.show', compact('course'));
})->name('courses.show');

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
