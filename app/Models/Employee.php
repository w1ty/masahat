<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'employee_number',
        'employee_type',
        'hire_date',
        'full_name',
        'job_title',
        'department',
        'national_id',
        'phone',
        'email',
        'base_salary',
        'trainer_percentage',
        'bank_name',
        'bank_account',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function coursesAsTrainer()
    {
        return $this->hasMany(Course::class, 'trainer_id');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function lectureSchedules()
    {
        return $this->hasMany(LectureSchedule::class, 'employee_id');
    }

    public function courseMaterials()
    {
        return $this->hasMany(CourseMaterial::class, 'employee_id');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class, 'employee_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'employee_id');
    }
}
