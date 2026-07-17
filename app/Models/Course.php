<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_number',
        'name',
        'trainer_id',
        'duration_days',
        'schedule_type',
        'total_hours',
        'timing',
        'student_price',
        'max_students',
        'status',
        'start_date',
        'end_date',
        'description',
        'image',
    ];

    public function trainer()
    {
        return $this->belongsTo(Employee::class, 'trainer_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
