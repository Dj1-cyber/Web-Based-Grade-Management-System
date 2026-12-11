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
        Schema::create('sections', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Department
            |--------------------------------------------------------------------------
            */

            $table->foreignId('department_id')
                ->constrained('departments')
                ->cascadeOnUpdate()
                ->restrictOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Program
            |--------------------------------------------------------------------------
            */

            $table->foreignId('program_id')
                ->constrained('programs')
                ->cascadeOnUpdate()
                ->restrictOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Section Name
            |--------------------------------------------------------------------------
            |
            | Example:
            | A
            | B
            | C
            |
            */

            $table->string('name', 20);


            /*
            |--------------------------------------------------------------------------
            | Academic Year
            |--------------------------------------------------------------------------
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
            |
            */

            $table->string('semester', 30);


            $table->timestamps();


            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Section
            |--------------------------------------------------------------------------
            |
            | Same section name cannot be repeated
            | within the same program, academic year and semester.
            |
            */

            $table->unique([
                'program_id',
                'name',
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
        Schema::dropIfExists('sections');
    }
};