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
        Schema::table('programs', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Remove Old Unique Constraint
            |--------------------------------------------------------------------------
            |
            | Old constraint:
            | department_id + name
            |
            */

            $table->dropUnique([
                'department_id',
                'name',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Add New Unique Constraint
            |--------------------------------------------------------------------------
            |
            | A program is unique within a department based on:
            | department + name + program level + study mode
            |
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
        Schema::table('programs', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Remove New Unique Constraint
            |--------------------------------------------------------------------------
            */

            $table->dropUnique([
                'department_id',
                'name',
                'program_level',
                'study_mode',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Restore Old Unique Constraint
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'department_id',
                'name',
            ]);
        });
    }
};