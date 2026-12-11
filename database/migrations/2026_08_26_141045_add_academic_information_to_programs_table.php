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
            | Academic Level
            |--------------------------------------------------------------------------
            */

            $table->enum('program_level', [
                'Diploma',
                'Degree',
                'Masters',
                'PhD',
            ])->after('code');


            /*
            |--------------------------------------------------------------------------
            | Study Mode
            |--------------------------------------------------------------------------
            */

            $table->enum('study_mode', [
                'Regular',
                'Weekend',
                'Distance',
            ])->after('program_level');


            /*
            |--------------------------------------------------------------------------
            | Duration
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('duration_years')
                ->after('study_mode');


            /*
            |--------------------------------------------------------------------------
            | Total Semesters
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('total_semesters')
                ->after('duration_years');


            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'Active',
                'Inactive',
            ])
            ->default('Active')
            ->after('total_semesters');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {

            $table->dropColumn([
                'program_level',
                'study_mode',
                'duration_years',
                'total_semesters',
                'status',
            ]);

        });
    }
};