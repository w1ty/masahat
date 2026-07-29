<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Grade;
use App\Notifications\NewGradePublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index(Course $course)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $course->load(['enrollments.student']);

        $grades = Grade::where('course_id', $course->id)
            ->with('student')
            ->latest()
            ->get();

        return view('teacher.grades.index', compact('course', 'grades'));
    }

    public function store(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'title'      => ['required', 'string', 'max:255'],
            'score'      => ['required', 'numeric', 'min:0'],
            'max_score'  => ['required', 'numeric', 'min:1'],
            'feedback'   => ['nullable', 'string'],
        ], [
            'student_id.required' => 'اختيار الطالب مطلوب.',
            'title.required'      => 'عنوان الدرجة (مثال: نصف الفصل) مطلوب.',
            'score.required'      => 'الدرجة المستحقة مطلوبة.',
            'max_score.required'  => 'الدرجة الكلية مطلوبة.',
        ]);

        $grade = Grade::create([
            'course_id'    => $course->id,
            'student_id'   => $request->student_id,
            'employee_id'  => $teacher->id,
            'title'        => $request->title,
            'score'        => $request->score,
            'max_score'    => $request->max_score,
            'feedback'     => $request->feedback,
            'is_published' => true,
            'published_at' => now(),
        ]);

        // Send notification to the student
        $grade->student->notify(new NewGradePublished($grade));

        return back()->with('success', 'تم رصد وتعميم الدرجة للطالب بنجاح.');
    }

    public function destroy(Course $course, Grade $grade)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id || $grade->course_id !== $course->id) {
            abort(403);
        }

        $grade->delete();
        return back()->with('success', 'تم حذف النتيجة بنجاح.');
    }
}
