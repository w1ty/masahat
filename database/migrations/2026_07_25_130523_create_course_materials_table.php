<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete(); // uploader (teacher)
            $table->string('title');
            $table->enum('type', ['ملاحظات', 'ملف', 'رابط'])->default('ملاحظات');
            $table->longText('content')->nullable();   // for notes/text
            $table->string('file_path')->nullable();   // for uploaded files
            $table->string('external_url')->nullable(); // for external links
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_materials');
    }
};
