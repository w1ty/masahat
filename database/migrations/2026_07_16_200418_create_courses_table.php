<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_number')->unique();
            $table->string('name');
            $table->foreignId('trainer_id')->constrained('employees');
            $table->integer('duration_days');
            $table->string('schedule_type');
            $table->integer('total_hours');
            $table->string('timing');
            $table->decimal('student_price', 10, 2);
            $table->integer('max_students');
            $table->string('status');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description')->nullable(); 
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
