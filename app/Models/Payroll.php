<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'employee_id',
        'payroll_month',
        'base_salary',
        'bonuses',
        'deductions',
        'net_total',
        'payment_status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
