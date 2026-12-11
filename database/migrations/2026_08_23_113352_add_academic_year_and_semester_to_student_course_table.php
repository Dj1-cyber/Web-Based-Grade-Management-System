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
            | Academic Year
            |--------------------------------------------------------------------------
            */

            $table->string('academic_year', 20)
                ->nullable()
                ->after('course_id');


            /*
            |--------------------------------------------------------------------------
            | Semester
            |--------------------------------------------------------------------------
            */

            $table->string('semester', 30)
                ->nullable()
                ->after('academic_year');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_course', function (Blueprint $table) {

            $table->dropColumn([
                'academic_year',
                'semester',
            ]);

        });
    }
};