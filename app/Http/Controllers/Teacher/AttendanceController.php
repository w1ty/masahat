<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $date = $request->get('date', now()->format('Y-m-d'));

        // Load enrolled students
        $course->load(['enrollments.student']);

        // Load existing attendances for this date
        $existingAttendances = Attendance::where('course_id', $course->id)
            ->where('date', $date)
            ->get()
            ->keyBy('student_id');

        return view('teacher.attendance.index', compact('course', 'date', 'existingAttendances'));
    }

    public function store(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $request->validate([
            'date' => ['required', 'date'],
            'attendances' => ['required', 'array'],
            'attendances.*.status' => ['required', 'in:حاضر,غائب,متأخر'],
            'attendances.*.note' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($request->attendances as $studentId => $data) {
            Attendance::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'student_id' => $studentId,
                    'date' => $request->date,
                ],
                [
                    'status' => $data['status'],
                    'note' => $data['note'] ?? null,
                ]
            );
        }

        return back()->with('success', 'تم حفظ تسجيل الحضور والغياب بنجاح بتاريخ ' . $request->date);
    }
}
