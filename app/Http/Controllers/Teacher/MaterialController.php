<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Notifications\NewMaterialUploaded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class MaterialController extends Controller
{
    public function index(Course $course)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $materials = CourseMaterial::where('course_id', $course->id)
            ->latest()
            ->get();

        return view('teacher.materials.index', compact('course', 'materials'));
    }

    public function store(Course $course, Request $request)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type'  => ['required', 'in:ملاحظات,ملف,رابط'],
            'content' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url'],
            'file' => ['nullable', 'file', 'max:10240'], // 10MB max
        ], [
            'title.required' => 'عنوان المادة مطلوب.',
            'type.required' => 'نوع المادة مطلوب.',
            'external_url.url' => 'الرابط غير صحيح.',
            'file.max' => 'حجم الملف يجب ألا يتجاوز 10 ميجابايت.',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('course_materials', 'public');
        }

        $material = CourseMaterial::create([
            'course_id' => $course->id,
            'employee_id' => $teacher->id,
            'title' => $request->title,
            'type' => $request->type,
            'content' => $request->content,
            'file_path' => $filePath,
            'external_url' => $request->external_url,
            'is_published' => true,
        ]);

        // Notify enrolled students
        $students = $course->enrollments()->with('student')->get()->pluck('student')->filter();
        if ($students->isNotEmpty()) {
            Notification::send($students, new NewMaterialUploaded($material));
        }

        return back()->with('success', 'تم رفع وتعميم المادة الدراسية بنجاح.');
    }

    public function destroy(Course $course, CourseMaterial $material)
    {
        $teacher = Auth::guard('trainer')->user();
        if ($course->trainer_id !== $teacher->id || $material->course_id !== $course->id) {
            abort(403);
        }

        $material->delete();
        return back()->with('success', 'تم حذف المادة بنجاح.');
    }
}
