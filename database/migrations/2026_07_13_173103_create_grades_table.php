<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {

            $table->id();

            // Student
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->cascadeOnDelete();

            // Course
            $table->foreignId('course_id')
                  ->constrained('courses')
                  ->cascadeOnDelete();

            // Academic Information
            $table->string('academic_year');      // Example: 2025/2026
            $table->string('semester');           // Semester I, Semester II

            // Marks
            $table->decimal('score', 5, 2);

            // Letter Grade
            $table->string('grade', 5);

            // Grade Point (4.00 Scale)
            $table->decimal('grade_point', 3, 2);

            $table->timestamps();

            // Prevent duplicate registration
            $table->unique([
                'student_id',
                'course_id',
                'academic_year',
                'semester'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};