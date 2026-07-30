<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('web')->user();

        // Get student active course enrollments
        $enrollments = Enrollment::where('student_id', $student->id)
            ->with(['course.trainer'])
            ->latest()
            ->get();

        return view('student.dashboard', compact('student', 'enrollments'));
    }
}
