<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;


    protected $fillable = [
    'student_id',
    'course_id',
    'academic_year',
    'semester',
    'score',
    'grade',
    'grade_point',
    'status',
];



    /**
     * Grade belongs to a Student.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }



    /**
     * Grade belongs to a Course.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }



    /**
     * Get weighted grade points
     * (Grade Point × Credit Hours)
     */
    public function weightedPoint()
    {
        if (!$this->course) {
            return 0;
        }


        return $this->grade_point * $this->course->credit_hours;
    }
}