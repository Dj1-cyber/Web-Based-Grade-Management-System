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
        Schema::table('students', function (Blueprint $table) {
            // Remove the old global unique constraint
            $table->dropUnique('students_student_id_unique');

            // Make student_id unique within each department
            $table->unique(
                ['department_id', 'student_id'],
                'students_department_student_id_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Remove the department-based unique constraint
            $table->dropUnique('students_department_student_id_unique');

            // Restore the old global unique constraint
            $table->unique(
                'student_id',
                'students_student_id_unique'
            );
        });
    }
};