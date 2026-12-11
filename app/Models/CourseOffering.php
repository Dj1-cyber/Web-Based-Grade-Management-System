<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseOffering extends Model
{
    protected $fillable = [
        'course_id',
        'section_id',
        'teacher_id',
        'academic_year',
        'semester',
    ];

    /*
    |--------------------------------------------------------------------------
    | Course Offering belongs to Course
    |--------------------------------------------------------------------------
    */

    public function course(): BelongsTo
    {
        return $this->belongsTo(
            Course::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Course Offering belongs to Section
    |--------------------------------------------------------------------------
    */

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            Section::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Course Offering belongs to Teacher
    |--------------------------------------------------------------------------
    */

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(
            Teacher::class
        );
    }
}