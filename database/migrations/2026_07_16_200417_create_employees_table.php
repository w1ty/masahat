<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number')->unique();
            $table->enum('employee_type', ['موظف', 'مدرب']);
            $table->date('hire_date');
            $table->string('full_name');
            $table->string('job_title');
            $table->string('department');
            $table->string('national_id');
            $table->string('phone');
            $table->string('email');
            $table->decimal('base_salary', 10, 2)->nullable();
            $table->decimal('trainer_percentage', 5, 2)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
