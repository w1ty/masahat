<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Notifications\NewSubmissionReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function submit(Assignment $assignment, Request $request)
    {
        $student = Auth::guard('web')->user();

        $request->validate([
            'notes' => ['nullable', 'string'],
            'file'  => ['nullable', 'file', 'max:10240'], // 10MB max
        ], [
            'file.max' => 'حجم الملف يجب ألا يتجاوز 10 ميجابايت.',
        ]);

        if (!$request->hasFile('file') && empty($request->notes)) {
            return back()->with('error', 'يرجى إرفاق ملف أو كتابة ملاحظات التسليم.');
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('assignment_submissions', 'public');
        }

        $submission = AssignmentSubmission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id'    => $student->id,
            ],
            [
                'file_path'    => $filePath,
                'notes'        => $request->notes,
                'submitted_at' => now(),
                'status'       => 'submitted',
            ]
        );

        // Notify the course teacher
        $teacher = $assignment->teacher;
        if ($teacher) {
            $teacher->notify(new NewSubmissionReceived($submission));
        }

        return back()->with('success', 'تم تسليم الواجب بنجاح وإشعار أستاذ المادة.');
    }
}
