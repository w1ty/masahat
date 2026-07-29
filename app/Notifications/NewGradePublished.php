<?php

namespace App\Notifications;

use App\Models\Grade;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewGradePublished extends Notification
{
    use Queueable;

    public function __construct(public Grade $grade)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'     => 'تم نشر نتيجة جديدة',
            'message'   => 'تم رصد نتيجة (' . $this->grade->title . ') في كورس ' . $this->grade->course->name . ' بدرجة (' . $this->grade->score . '/' . $this->grade->max_score . ')',
            'link'      => route('student.courses.show', $this->grade->course_id),
            'type'      => 'grade',
        ];
    }
}
