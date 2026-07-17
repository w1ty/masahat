<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainer_payments', function (Blueprint $table) {
            $table->id();
            $table->string('record_number')->unique();
            $table->foreignId('course_id')->constrained('courses');
            $table->foreignId('trainer_id')->constrained('employees');
            $table->integer('student_count');
            $table->decimal('total_revenue', 10, 2);
            $table->decimal('trainer_percentage', 5, 2);
            $table->decimal('trainer_due', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('academy_net', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_payments');
    }
};
