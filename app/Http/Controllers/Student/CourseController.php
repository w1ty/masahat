<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\LectureSchedule;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function show(Course $course)
    {
        $student = Auth::guard('web')->user();

        // Check if student is enrolled
        $enrollment = Enrollment::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('courses.show', $course->id)->with('error', 'يجب التسجيل والالتحاق بالكورس أولاً للوصول لمحتوى الطالب.');
        }

        $course->load('trainer');

        // Lecture schedules
        $schedules = LectureSchedule::where('course_id', $course->id)
            ->orderBy('date', 'asc')
            ->get();

        // Materials & Notes
        $materials = CourseMaterial::where('course_id', $course->id)
            ->where('is_published', true)
            ->latest()
            ->get();

        // Student's grades for this course
        $grades = Grade::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->where('is_published', true)
            ->latest()
            ->get();

        // Student's attendance record
        $attendances = Attendance::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        // Assignments and student's submissions
        $assignments = Assignment::where('course_id', $course->id)
            ->with(['submissions' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            }])
            ->latest()
            ->get();

        return view('student.course.show', compact(
            'course',
            'enrollment',
            'schedules',
            'materials',
            'grades',
            'attendances',
            'assignments'
        ));
    }

    public function enroll(Course $course)
    {
        $student = Auth::guard('web')->user();

        // Check if already enrolled
        $exists = Enrollment::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            return redirect()->route('student.courses.show', $course->id)
                ->with('info', 'أنت مسجل بالفعل في هذا الكورس.');
        }

        // Generate enrollment number
        $enrollmentNumber = 'ENR-' . strtoupper(uniqid());
        $price = $course->student_price ?? 0;

        Enrollment::create([
            'enrollment_number' => $enrollmentNumber,
            'student_id' => $student->id,
            'course_id' => $course->id,
            'course_price' => $price,
            'amount_paid' => 0,
            'amount_remaining' => $price,
            'telegram_link' => null,
            'added_to_group' => false,
        ]);

        return redirect()->route('student.courses.show', $course->id)
            ->with('success', 'تم التسجيل في الكورس بنجاح!');
    }
}
