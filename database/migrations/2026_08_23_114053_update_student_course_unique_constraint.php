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
        Schema::table('student_course', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Remove Old Unique Constraint
            |--------------------------------------------------------------------------
            |
            | Old constraint was:
            |
            | student_id + course_id
            |
            | This would prevent the same student from taking
            | the same course in another academic year/semester.
            |
            */

            $table->dropUnique([
                'student_id',
                'course_id',
            ]);


            /*
            |--------------------------------------------------------------------------
            | New Unique Constraint
            |--------------------------------------------------------------------------
            |
            | A student can take the same course again in another
            | academic year or semester.
            |
            */

            $table->unique([
                'student_id',
                'course_id',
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
        Schema::table('student_course', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Remove New Unique Constraint
            |--------------------------------------------------------------------------
            */

            $table->dropUnique([
                'student_id',
                'course_id',
                'academic_year',
                'semester',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Restore Old Unique Constraint
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'student_id',
                'course_id',
            ]);
        });
    }
};