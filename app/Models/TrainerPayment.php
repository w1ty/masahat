<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_number',
        'course_id',
        'trainer_id',
        'student_count',
        'total_revenue',
        'trainer_percentage',
        'trainer_due',
        'amount_paid',
        'academy_net',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Employee::class, 'trainer_id');
    }
}
