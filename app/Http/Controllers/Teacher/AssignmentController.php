<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index(Course $course)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $assignments = Assignment::where('course_id', $course->id)
            ->withCount('submissions')
            ->latest()
            ->get();

        return view('teacher.assignments.index', compact('course', 'assignments'));
    }

    public function store(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date'    => ['nullable', 'date'],
            'max_score'   => ['required', 'numeric', 'min:1'],
        ], [
            'title.required' => 'عنوان الواجب مطلوب.',
            'max_score.required' => 'الدرجة الكلية مطلوبة.',
        ]);

        Assignment::create([
            'course_id'   => $course->id,
            'employee_id' => $teacher->id,
            'title'       => $request->title,
            'description' => $request->description,
            'due_date'    => $request->due_date,
            'max_score'   => $request->max_score,
            'allow_late'  => $request->boolean('allow_late'),
        ]);

        return back()->with('success', 'تم إنشاء الواجب بنجاح.');
    }

    public function show(Course $course, Assignment $assignment)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id || $assignment->course_id !== $course->id) {
            abort(403);
        }

        $assignment->load(['submissions.student']);

        return view('teacher.assignments.show', compact('course', 'assignment'));
    }

    public function gradeSubmission(Course $course, Assignment $assignment, AssignmentSubmission $submission, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id || $assignment->course_id !== $course->id) {
            abort(403);
        }

        $request->validate([
            'score'    => ['required', 'numeric', 'min:0', 'max:' . $assignment->max_score],
            'feedback' => ['nullable', 'string'],
        ], [
            'score.required' => 'الدرجة مطلوبة.',
            'score.max'      => 'الدرجة يجب ألا تتجاوز الدرجة الكلية للواجب (' . $assignment->max_score . ').',
        ]);

        $submission->update([
            'score'    => $request->score,
            'feedback' => $request->feedback,
            'status'   => 'graded',
        ]);

        return back()->with('success', 'تم تقييم تسليم الطالب بنجاح.');
    }

    public function destroy(Course $course, Assignment $assignment)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id || $assignment->course_id !== $course->id) {
            abort(403);
        }

        $assignment->delete();
        return back()->with('success', 'تم حذف الواجب بنجاح.');
    }
}
