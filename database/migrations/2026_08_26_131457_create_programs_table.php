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
        Schema::create('programs', function (Blueprint $table) {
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
            | Program Information
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('code')
                ->unique();


            /*
            |--------------------------------------------------------------------------
            | Academic Level
            |--------------------------------------------------------------------------
            */

            $table->enum('program_level', [
                'Diploma',
                'Degree',
                'Masters',
                'PhD',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Study Mode
            |--------------------------------------------------------------------------
            */

            $table->enum('study_mode', [
                'Regular',
                'Weekend',
                'Distance',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Duration
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('duration_years');


            /*
            |--------------------------------------------------------------------------
            | Total Semesters
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('total_semesters');


            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'Active',
                'Inactive',
            ])->default('Active');


            $table->timestamps();


            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Program Definition
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'department_id',
                'name',
                'program_level',
                'study_mode',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};