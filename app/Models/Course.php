<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Student;
use App\Models\CourseOffering;

class Course extends Model
{
    protected $fillable = [
        'course_code',
        'course_name',
        'credit_hours',
    ];

    /*
    |--------------------------------------------------------------------------
    | Course belongs to many Teachers
    |--------------------------------------------------------------------------
    */
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Course has many Grades
    |--------------------------------------------------------------------------
    */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    /*
|--------------------------------------------------------------------------
| Course has many Course Offerings
|--------------------------------------------------------------------------
*/

public function offerings()
{
    return $this->hasMany(
        CourseOffering::class
    );
}

    /*
    |--------------------------------------------------------------------------
    | Course belongs to many Students
    |--------------------------------------------------------------------------
    */
    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_course',
            'course_id',
            'student_id'
        )
        ->withPivot([
            'academic_year',
            'semester',
        ]);
    }
}