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
        /*
        |--------------------------------------------------------------------------
        | SQLite: Rebuild student_course table
        |--------------------------------------------------------------------------
        |
        | We need to replace the old unique constraint:
        |
        | student_id + course_id
        |
        | with:
        |
        | student_id + course_id + academic_year + semester
        |
        */

        Schema::create('student_course_new', function (Blueprint $table) {

            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            $table->string('academic_year')->nullable();

            $table->string('semester')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Prevent duplicate enrollment in same academic year + semester
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'student_id',
                'course_id',
                'academic_year',
                'semester',
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | Copy existing data
        |--------------------------------------------------------------------------
        */

        \DB::statement("
            INSERT INTO student_course_new
            (
                id,
                student_id,
                course_id,
                academic_year,
                semester,
                created_at,
                updated_at
            )
            SELECT
                id,
                student_id,
                course_id,
                academic_year,
                semester,
                created_at,
                updated_at
            FROM student_course
        ");


        /*
        |--------------------------------------------------------------------------
        | Remove old table
        |--------------------------------------------------------------------------
        */

        Schema::drop('student_course');


        /*
        |--------------------------------------------------------------------------
        | Rename new table
        |--------------------------------------------------------------------------
        */

        Schema::rename(
            'student_course_new',
            'student_course'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Rebuild table back to original structure
        |--------------------------------------------------------------------------
        */

        Schema::create('student_course_old', function (Blueprint $table) {

            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'student_id',
                'course_id',
            ]);
        });


        \DB::statement("
            INSERT INTO student_course_old
            (
                id,
                student_id,
                course_id,
                created_at,
                updated_at
            )
            SELECT
                id,
                student_id,
                course_id,
                created_at,
                updated_at
            FROM student_course
        ");


        Schema::drop('student_course');

        Schema::rename(
            'student_course_old',
            'student_course'
        );
    }
};