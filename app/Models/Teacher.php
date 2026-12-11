<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseOffering;

class Teacher extends Model
{

    protected $fillable = [
        'user_id',
        'teacher_id',
        'name',
        'email',
        'phone',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Teacher Courses
    |--------------------------------------------------------------------------
    */

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Teacher Course Offerings
    |--------------------------------------------------------------------------
    */

    public function courseOfferings()
    {
        return $this->hasMany(
            CourseOffering::class
        );
    }

}