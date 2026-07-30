<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Auth\TrainerLoginController;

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

// Student Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Teacher Auth routes
Route::get('/teacher/login', [TrainerLoginController::class, 'showLoginForm'])->name('teacher.login');
Route::post('/teacher/login', [TrainerLoginController::class, 'login']);
Route::post('/teacher/logout', [TrainerLoginController::class, 'logout'])->name('teacher.logout');

// Teacher Portal Protected Routes
Route::middleware(\App\Http\Middleware\EnsureIsTrainer::class)->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');

    // Attendance
    Route::get('/courses/{course}/attendance', [\App\Http\Controllers\Teacher\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/courses/{course}/attendance', [\App\Http\Controllers\Teacher\AttendanceController::class, 'store'])->name('attendance.store');

    // Schedule & Communication
    Route::get('/courses/{course}/schedule', [\App\Http\Controllers\Teacher\ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/courses/{course}/schedule', [\App\Http\Controllers\Teacher\ScheduleController::class, 'store'])->name('schedule.store');
    Route::delete('/courses/{course}/schedule/{schedule}', [\App\Http\Controllers\Teacher\ScheduleController::class, 'destroy'])->name('schedule.destroy');
    Route::post('/courses/{course}/communication', [\App\Http\Controllers\Teacher\ScheduleController::class, 'updateCommunicationLink'])->name('schedule.communication');

    // Materials
    Route::get('/courses/{course}/materials', [\App\Http\Controllers\Teacher\MaterialController::class, 'index'])->name('materials.index');
    Route::post('/courses/{course}/materials', [\App\Http\Controllers\Teacher\MaterialController::class, 'store'])->name('materials.store');
    Route::delete('/courses/{course}/materials/{material}', [\App\Http\Controllers\Teacher\MaterialController::class, 'destroy'])->name('materials.destroy');

    // Grades
    Route::get('/courses/{course}/grades', [\App\Http\Controllers\Teacher\GradeController::class, 'index'])->name('grades.index');
    Route::post('/courses/{course}/grades', [\App\Http\Controllers\Teacher\GradeController::class, 'store'])->name('grades.store');
    Route::delete('/courses/{course}/grades/{grade}', [\App\Http\Controllers\Teacher\GradeController::class, 'destroy'])->name('grades.destroy');

    // Assignments & Submissions
    Route::get('/courses/{course}/assignments', [\App\Http\Controllers\Teacher\AssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/courses/{course}/assignments', [\App\Http\Controllers\Teacher\AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/courses/{course}/assignments/{assignment}', [\App\Http\Controllers\Teacher\AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/courses/{course}/assignments/{assignment}/submissions/{submission}/grade', [\App\Http\Controllers\Teacher\AssignmentController::class, 'gradeSubmission'])->name('assignments.grade');
    Route::delete('/courses/{course}/assignments/{assignment}', [\App\Http\Controllers\Teacher\AssignmentController::class, 'destroy'])->name('assignments.destroy');
});

// Student Portal Protected Routes
Route::middleware('auth:web')->group(function () {
    Route::get('/my-courses', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/my-courses/{course}', [\App\Http\Controllers\Student\CourseController::class, 'show'])->name('student.courses.show');
    Route::post('/courses/{course}/enroll', [\App\Http\Controllers\Student\CourseController::class, 'enroll'])->name('student.courses.enroll');
    Route::post('/assignments/{assignment}/submit', [\App\Http\Controllers\Student\AssignmentController::class, 'submit'])->name('student.assignments.submit');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'edit'])->name('student.profile.edit');
    Route::post('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'update'])->name('student.profile.update');
});

// Notification Mark As Read Route (Student or Teacher)
Route::post('/notifications/{id}/read', function ($id) {
    $user = Auth::user() ?? Auth::guard('trainer')->user();
    if ($user) {
        $notification = $user->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
            return redirect($notification->data['link'] ?? back()->getTargetUrl());
        }
    }
    return back();
})->name('notifications.read');
