<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\LectureSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::guard('trainer')->user();

        // Get courses taught by this teacher
        $courses = Course::where('trainer_id', $teacher->id)
            ->withCount('enrollments')
            ->get();

        $courseIds = $courses->pluck('id');

        // Upcoming lecture schedules
        $upcomingLectures = LectureSchedule::whereIn('course_id', $courseIds)
            ->where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->limit(5)
            ->get();

        // Recent assignment submissions needing evaluation
        $recentSubmissions = AssignmentSubmission::whereHas('assignment', function ($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            })
            ->with(['assignment.course', 'student'])
            ->latest()
            ->limit(5)
            ->get();

        return view('teacher.dashboard', compact('teacher', 'courses', 'upcomingLectures', 'recentSubmissions'));
    }
}
