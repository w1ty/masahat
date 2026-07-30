<?php

namespace App\Notifications;

use App\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSubmissionReceived extends Notification
{
    use Queueable;

    public function __construct(public AssignmentSubmission $submission)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'   => 'تسليم واجب جديد',
            'message' => 'قام الطالب ' . $this->submission->student->full_name . ' بتسليم واجب (' . $this->submission->assignment->title . ')',
            'link'    => route('teacher.assignments.show', [$this->submission->assignment->course_id, $this->submission->assignment_id]),
            'type'    => 'submission',
        ];
    }
}
