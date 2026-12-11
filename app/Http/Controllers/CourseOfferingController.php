<?php

namespace App\Http\Controllers;

use App\Models\CourseOffering;
use App\Models\Department;
use App\Models\Program;
use App\Models\Section;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseOfferingController extends Controller
{
    /**
     * Display a listing of course offerings.
     */
    public function index()
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Only Admin & Registrar
        |--------------------------------------------------------------------------
        */

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        /*
        |--------------------------------------------------------------------------
        | Load Course Offering Information
        |--------------------------------------------------------------------------
        |
        | We load:
        | Course
        | Section
        | Department
        | Program
        | Teacher
        |
        */

        $offerings = CourseOffering::with([
            'course',
            'section.department',
            'section.program',
            'teacher',
        ])
        ->orderBy('academic_year', 'desc')
        ->orderBy('semester')
        ->get();

        return view(
            'course_offerings.index',
            compact('offerings')
        );
    }

    /**
     * Show the form for creating a new course offering.
     */
public function create()
{
    $user = auth()->user();

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    $departments = Department::orderBy('name')
        ->get();

    $courses = Course::orderBy('course_code')
        ->get();

    return view(
        'course_offerings.create',
        compact(
            'departments',
            'courses'
        )
    );
}

        /**
     * Get programs by department.
     */
    public function getProgramsByDepartment($department)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $programs = Program::where('department_id', $department)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'code',
                'program_level',
                'study_mode',
            ]);

        return response()->json($programs);
    }

    /**
     * Get sections by program.
     */
    public function getSectionsByProgram($program)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isRegistrar()) {
            abort(403, 'Unauthorized.');
        }

        $sections = Section::where('program_id', $program)
            ->orderBy('academic_year', 'desc')
            ->orderBy('semester')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'academic_year',
                'semester',
                'department_id',
                'program_id',
            ]);

        return response()->json($sections);
    }

    /**
 * Get teachers assigned to a course.
 */
public function getTeachersByCourse($course)
{
    $user = auth()->user();

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    $teachers = Teacher::whereHas('courses', function ($query) use ($course) {
        $query->where('courses.id', $course);
    })
    ->orderBy('name')
    ->get([
        'id',
        'teacher_id',
        'name',
    ]);

    return response()->json($teachers);
}

/**
 * Store a newly created course offering.
 */
public function store(Request $request)
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Only Admin & Registrar
    |--------------------------------------------------------------------------
    */

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }


    /*
    |--------------------------------------------------------------------------
    | Validate Basic Information
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([
        'department_id' => [
            'required',
            'exists:departments,id',
        ],

        'program_id' => [
            'required',
            'exists:programs,id',
        ],

        'section_id' => [
            'required',
            'exists:sections,id',
        ],

        'course_id' => [
            'required',
            'exists:courses,id',
        ],

        'teacher_id' => [
            'required',
            'exists:teachers,id',
        ],
    ]);


    /*
    |--------------------------------------------------------------------------
    | Make Sure Program Belongs To Department
    |--------------------------------------------------------------------------
    */

    $program = Program::where('id', $validated['program_id'])
        ->where('department_id', $validated['department_id'])
        ->first();

    if (! $program) {

        return back()
            ->withInput()
            ->withErrors([
                'program_id' =>
                    'The selected program does not belong to the selected department.',
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Make Sure Section Belongs To Program
    |--------------------------------------------------------------------------
    */

    $section = Section::where('id', $validated['section_id'])
        ->where('program_id', $validated['program_id'])
        ->where('department_id', $validated['department_id'])
        ->first();

    if (! $section) {

        return back()
            ->withInput()
            ->withErrors([
                'section_id' =>
                    'The selected section does not belong to the selected program and department.',
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Get Academic Period From Section
    |--------------------------------------------------------------------------
    |
    | We do NOT allow the user to manually enter academic_year
    | and semester.
    |
    | They are automatically taken from the selected section.
    |
    */

    $academicYear = $section->academic_year;
    $semester = $section->semester;


    /*
    |--------------------------------------------------------------------------
    | Prevent Duplicate Course Offering
    |--------------------------------------------------------------------------
    |
    | The same course can be offered to the same section by
    | different teachers only if the database design allows it.
    |
    | For our academic structure, one course should normally have
    | one offering per section, academic year and semester.
    |
    */

    $exists = CourseOffering::where('course_id', $validated['course_id'])
        ->where('section_id', $validated['section_id'])
        ->where('academic_year', $academicYear)
        ->where('semester', $semester)
        ->exists();

    if ($exists) {

        return back()
            ->withInput()
            ->withErrors([
                'course_id' =>
                    'This course has already been offered to the selected section for this academic year and semester.',
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Create Course Offering
    |--------------------------------------------------------------------------
    */

    CourseOffering::create([
        'course_id' => $validated['course_id'],
        'section_id' => $validated['section_id'],
        'teacher_id' => $validated['teacher_id'],
        'academic_year' => $academicYear,
        'semester' => $semester,
    ]);


    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('course-offerings.index')
        ->with(
            'success',
            'Course offering created successfully.'
        );
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

/**
 * Show the form for editing the specified course offering.
 */
public function edit(CourseOffering $courseOffering)
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Only Admin & Registrar
    |--------------------------------------------------------------------------
    */

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }


    /*
    |--------------------------------------------------------------------------
    | Load Existing Course Offering
    |--------------------------------------------------------------------------
    |
    | We need the existing section so that:
    |
    | Department
    | Program
    | Section
    | Academic Year
    | Semester
    |
    | can be displayed correctly.
    |
    */

    $courseOffering->load([
        'course',
        'section.department',
        'section.program',
        'teacher',
    ]);


    /*
    |--------------------------------------------------------------------------
    | Departments
    |--------------------------------------------------------------------------
    */

    $departments = Department::orderBy('name')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Programs
    |--------------------------------------------------------------------------
    |
    | Load programs belonging to the current section's department.
    |
    */

    $programs = Program::where(
        'department_id',
        $courseOffering->section->department_id
    )
    ->where('status', 'Active')
    ->orderBy('name')
    ->get([
        'id',
        'name',
        'code',
        'program_level',
        'study_mode',
    ]);


    /*
    |--------------------------------------------------------------------------
    | Sections
    |--------------------------------------------------------------------------
    |
    | Load sections belonging to the current program.
    |
    */

    $sections = Section::where(
        'program_id',
        $courseOffering->section->program_id
    )
    ->orderBy('academic_year', 'desc')
    ->orderBy('semester')
    ->orderBy('name')
    ->get([
        'id',
        'name',
        'academic_year',
        'semester',
        'department_id',
        'program_id',
    ]);


    /*
    |--------------------------------------------------------------------------
    | Courses
    |--------------------------------------------------------------------------
    */

    $courses = Course::orderBy('course_code')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Teachers
    |--------------------------------------------------------------------------
    */

    $teachers = Teacher::orderBy('name')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Return Edit View
    |--------------------------------------------------------------------------
    */

    return view(
        'course_offerings.edit',
        compact(
            'courseOffering',
            'departments',
            'programs',
            'sections',
            'courses',
            'teachers'
        )
    );
}


public function update(Request $request, string $id)
{
    $user = auth()->user();

    // Only Admin and Registrar
    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    // Find existing offering
    $courseOffering = CourseOffering::findOrFail($id);

    // Validate information
    $validated = $request->validate([
        'department_id' => ['required', 'exists:departments,id'],
        'program_id' => ['required', 'exists:programs,id'],
        'section_id' => ['required', 'exists:sections,id'],
        'course_id' => ['required', 'exists:courses,id'],
        'teacher_id' => ['required', 'exists:teachers,id'],
    ]);

    // Verify program belongs to department
    $program = Program::where('id', $validated['program_id'])
        ->where('department_id', $validated['department_id'])
        ->first();

    if (! $program) {
        return back()->withInput()->withErrors([
            'program_id' => 'The selected program does not belong to the selected department.',
        ]);
    }

    // Verify section belongs to program and department
    $section = Section::where('id', $validated['section_id'])
        ->where('program_id', $validated['program_id'])
        ->where('department_id', $validated['department_id'])
        ->first();

    if (! $section) {
        return back()->withInput()->withErrors([
            'section_id' => 'The selected section does not belong to the selected program and department.',
        ]);
    }

    // Academic period comes from section
    $academicYear = $section->academic_year;
    $semester = $section->semester;

    /*
    |--------------------------------------------------------------------------
    | Protect Existing Grades and Enrollments
    |--------------------------------------------------------------------------
    */

    $academicDetailsChanged =
        $courseOffering->course_id != $validated['course_id'] ||
        $courseOffering->section_id != $validated['section_id'] ||
        $courseOffering->academic_year != $academicYear ||
        $courseOffering->semester != $semester;

    if ($academicDetailsChanged) {

        // Check existing grades
        $hasGrades = \App\Models\Grade::where(
            'course_id',
            $courseOffering->course_id
        )
            ->where('academic_year', $courseOffering->academic_year)
            ->where('semester', $courseOffering->semester)
            ->exists();

        // Check existing student enrollments
        $hasEnrollments = \Illuminate\Support\Facades\DB::table('student_course')
            ->where('course_id', $courseOffering->course_id)
            ->where('academic_year', $courseOffering->academic_year)
            ->where('semester', $courseOffering->semester)
            ->exists();

        if ($hasGrades || $hasEnrollments) {
            return back()
                ->withInput()
                ->withErrors([
                    'course_id' =>
                        'This course offering already has student enrollments or grades. You can change the teacher, but cannot change the course, section, or academic period.',
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Prevent Duplicate Course Offering
    |--------------------------------------------------------------------------
    */

    $exists = CourseOffering::where('course_id', $validated['course_id'])
        ->where('section_id', $validated['section_id'])
        ->where('academic_year', $academicYear)
        ->where('semester', $semester)
        ->where('id', '!=', $courseOffering->id)
        ->exists();

    if ($exists) {
        return back()->withInput()->withErrors([
            'course_id' =>
                'This course has already been offered to the selected section for this academic year and semester.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Course Offering
    |--------------------------------------------------------------------------
    */

    $courseOffering->update([
        'course_id' => $validated['course_id'],
        'section_id' => $validated['section_id'],
        'teacher_id' => $validated['teacher_id'],
        'academic_year' => $academicYear,
        'semester' => $semester,
    ]);

    return redirect()
        ->route('teachers.courses', $courseOffering->teacher_id)
        ->with('success', 'Course offering updated successfully.');
}


/**
 * Remove the specified course offering from storage.
 */

public function destroy(string $id)
{
    $user = auth()->user();

    // Only Admin and Registrar
    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    // Find Course Offering
    $courseOffering = CourseOffering::findOrFail($id);

    /*
    |--------------------------------------------------------------------------
    | Protect Existing Grades
    |--------------------------------------------------------------------------
    */

    $hasGrades = \App\Models\Grade::where(
        'course_id',
        $courseOffering->course_id
    )
        ->where('academic_year', $courseOffering->academic_year)
        ->where('semester', $courseOffering->semester)
        ->exists();

    /*
    |--------------------------------------------------------------------------
    | Protect Existing Enrollments
    |--------------------------------------------------------------------------
    */

    $hasEnrollments = \Illuminate\Support\Facades\DB::table('student_course')
        ->where('course_id', $courseOffering->course_id)
        ->where('academic_year', $courseOffering->academic_year)
        ->where('semester', $courseOffering->semester)
        ->exists();

    if ($hasGrades || $hasEnrollments) {
        return redirect()
            ->route('course-offerings.index')
            ->with(
                'error',
                'This course offering cannot be deleted because student enrollments or grades already exist.'
            );
    }

    // Delete only when no grades or enrollments exist
    $courseOffering->delete();

    return redirect()
        ->route('course-offerings.index')
        ->with(
            'success',
            'Course offering deleted successfully.'
        );
}
}