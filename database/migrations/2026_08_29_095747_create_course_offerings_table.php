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
        Schema::create('course_offerings', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Course
            |--------------------------------------------------------------------------
            |
            | The actual course being offered.
            |
            */

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Section
            |--------------------------------------------------------------------------
            |
            | Determines the department, program, section,
            | academic year and semester.
            |
            */

            $table->foreignId('section_id')
                ->constrained('sections')
                ->cascadeOnUpdate()
                ->restrictOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Teacher
            |--------------------------------------------------------------------------
            |
            | The teacher assigned to this course offering.
            |
            */

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Academic Year
            |--------------------------------------------------------------------------
            |
            | Stored here as the offering period.
            |
            | Example:
            | 2026/2027
            |
            */

            $table->string('academic_year', 20);


            /*
            |--------------------------------------------------------------------------
            | Semester
            |--------------------------------------------------------------------------
            |
            | Example:
            | Semester I
            | Semester II
            | Semester III
            |
            */

            $table->string('semester', 30);


            $table->timestamps();


            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Offering
            |--------------------------------------------------------------------------
            |
            | The same course cannot be assigned to the same
            | section, teacher, academic year and semester twice.
            |
            */

            $table->unique([
                'course_id',
                'section_id',
                'teacher_id',
                'academic_year',
                'semester',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_offerings');
    }
};