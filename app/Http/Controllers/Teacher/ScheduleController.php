<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LectureSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index(Course $course)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $schedules = LectureSchedule::where('course_id', $course->id)
            ->orderBy('date', 'asc')
            ->get();

        return view('teacher.schedule.index', compact('course', 'schedules'));
    }

    public function store(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $request->validate([
            'date' => ['required', 'date'],
            'topic' => ['required', 'string', 'max:255'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ], [
            'date.required' => 'تاريخ المحاضرة مطلوب.',
            'topic.required' => 'عنوان المحاضرة مطلوب.',
        ]);

        LectureSchedule::create([
            'course_id' => $course->id,
            'employee_id' => $teacher->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'topic' => $request->topic,
            'location' => $request->location,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'تم إضافة المحاضرة للجدول بنجاح.');
    }

    public function destroy(Course $course, LectureSchedule $schedule)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id || $schedule->course_id !== $course->id) {
            abort(403);
        }

        $schedule->delete();
        return back()->with('success', 'تم حذف المحاضرة بنجاح.');
    }

    public function updateCommunicationLink(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $request->validate([
            'telegram_link' => ['nullable', 'url'],
        ], [
            'telegram_link.url' => 'يجب إدخال رابط صحيح (URL).',
        ]);

        // Update all enrollments for this course with the communication link
        Enrollment::where('course_id', $course->id)
            ->update(['telegram_link' => $request->telegram_link]);

        return back()->with('success', 'تم تحديث رابط مجموعة التلقرام لجميع الطلاب المسجلين.');
    }
}
