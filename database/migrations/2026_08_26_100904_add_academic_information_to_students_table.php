<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('department_id')
                ->nullable()
                ->after('phone')
                ->constrained('departments')
                ->nullOnDelete();

            $table->string('program_level')
                ->nullable()
                ->after('department_id');

            $table->string('study_mode')
                ->nullable()
                ->after('program_level');

            $table->string('status')
                ->default('Active')
                ->after('study_mode');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'department_id',
                'program_level',
                'study_mode',
                'status',
            ]);
        });
    }
};