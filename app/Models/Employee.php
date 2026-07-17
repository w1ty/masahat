<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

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
    ];

    public function coursesAsTrainer()
    {
        return $this->hasMany(Course::class, 'trainer_id');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}
