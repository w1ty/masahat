<?php

namespace App\Notifications;

use App\Models\CourseMaterial;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMaterialUploaded extends Notification
{
    use Queueable;

    public function __construct(public CourseMaterial $material)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'   => 'مادة دراسية جديدة',
            'message' => 'قام الاستاذ بنشر (' . $this->material->title . ') في كورس ' . $this->material->course->name,
            'link'    => route('student.courses.show', $this->material->course_id),
            'type'    => 'material',
        ];
    }
}
