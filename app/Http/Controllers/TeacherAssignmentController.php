<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Course;
use Illuminate\Http\Request;

class TeacherAssignmentController extends Controller
{

    public function index()
    {
        $teachers = Teacher::all();

        $courses = Course::all();

        return view(
            'teacher_assignment.index',
            compact(
                'teachers',
                'courses'
            )
        );
    }



    public function store(Request $request)
    {

        $request->validate([

            'teacher_id' => 'required|exists:teachers,id',

            'courses' => 'required|array'

        ]);



        $teacher = Teacher::findOrFail(
            $request->teacher_id
        );



        $teacher->courses()->sync(
            $request->courses
        );



        return redirect()
            ->route('teacher.assignment.index')
            ->with(
                'success',
                'Courses assigned successfully.'
            );

    }

}