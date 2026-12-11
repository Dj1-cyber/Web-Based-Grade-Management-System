<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display all courses
     */
/**
 * Display courses
 */
public function index()
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Teacher → Assigned Courses Only
    |--------------------------------------------------------------------------
    */

if ($user->isTeacher()) {

    $teacher = $user->teacher;

    $courses = $teacher
        ? $teacher->courses()
            ->orderBy('course_code')
            ->get()
        : collect();

} else {
        /*
        |--------------------------------------------------------------------------
        | Admin & Registrar → All Courses
        |--------------------------------------------------------------------------
        */

        $courses = Course::orderBy('course_code')
            ->get();
    }

    return view(
        'courses.index',
        compact('courses')
    );
}
/**
 * Display students enrolled in a course
 */
/**
 * Display students enrolled in a course
 */
public function students(Course $course)
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Teacher → Assigned Course Only
    |--------------------------------------------------------------------------
    */

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $allowed = $teacher->courses()
            ->where('courses.id', $course->id)
            ->exists();

        if (!$allowed) {
            abort(403, 'You are not assigned to this course.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Students who have a grade for this course
    |--------------------------------------------------------------------------
    */

    $students = Student::whereHas('grades', function ($query) use ($course) {

        $query->where('course_id', $course->id);

    })
    ->orderBy('name')
    ->get();

    return view(
        'courses.students',
        compact(
            'course',
            'students'
        )
    );
}


/**
 * Display course offering details
 */
public function viewOffering(Course $course)
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Teacher → Assigned Course Only
    |--------------------------------------------------------------------------
    */

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $allowed = $teacher->courses()
            ->where('courses.id', $course->id)
            ->exists();

        if (!$allowed) {
            abort(403, 'You are not assigned to this course.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Find Course Offering
    |--------------------------------------------------------------------------
    |
    | A course may have multiple offerings.
    |
    | For a Teacher, only the offering assigned to
    | the logged-in teacher is selected.
    |
    */

    $courseOfferingQuery = \App\Models\CourseOffering::with([
        'course',
        'section.department',
        'section.program',
        'teacher',
    ])
    ->where('course_id', $course->id);

    if ($user->isTeacher()) {

        $courseOfferingQuery->where(
            'teacher_id',
            $user->teacher->id
        );
    }

    $courseOffering = $courseOfferingQuery->first();

    /*
    |--------------------------------------------------------------------------
    | No Course Offering
    |--------------------------------------------------------------------------
    */

    if (!$courseOffering) {

        return redirect()
            ->route('courses.index')
            ->with(
                'warning',
                'No Course Offering is currently assigned to you for this course.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Registered Students
    |--------------------------------------------------------------------------
    |
    | Students registered for this exact:
    |
    | Course
    | Section
    | Academic Year
    | Semester
    |
    */

    $students = Student::whereHas('courses', function ($query) use ($courseOffering) {

        $query->where(
            'courses.id',
            $courseOffering->course_id
        )
        ->where(
            'student_course.academic_year',
            $courseOffering->academic_year
        )
        ->where(
            'student_course.semester',
            $courseOffering->semester
        );

    })
    ->orderBy('name')
    ->get();

    /*
    |--------------------------------------------------------------------------
    | Return View
    |--------------------------------------------------------------------------
    */

    return view(
        'courses.view-offering',
        compact(
            'courseOffering',
            'students'
        )
    );
}

/**
 * Show create form
 */
public function create()
{
    $user = auth()->user();

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    return view('courses.create');
}
/**
 * Store course
 */
public function store(Request $request)
{
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Only Admin & Registrar can create courses
    |--------------------------------------------------------------------------
    */

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    /*
    |--------------------------------------------------------------------------
    | Validate
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([
        'course_code'  => 'required|string|max:50|unique:courses,course_code',
        'course_name'  => 'required|string|max:255',
        'credit_hours' => 'required|integer|min:1',
    ]);

    /*
    |--------------------------------------------------------------------------
    | Create Course
    |--------------------------------------------------------------------------
    */

    Course::create($validated);

    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('courses.index')
        ->with(
            'success',
            'Course added successfully.'
        );
}
/**
 * Show edit form
 */
public function edit(Course $course)
{
    $user = auth()->user();

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    return view(
        'courses.edit',
        compact('course')
    );
}

/**
 * Update course
 */
public function update(Request $request, Course $course)
{
    $user = auth()->user();

    if (! $user->isAdmin() && ! $user->isRegistrar()) {
        abort(403, 'Unauthorized.');
    }

    $validated = $request->validate([
        'course_code'  => 'required|string|max:50|unique:courses,course_code,' . $course->id,
        'course_name'  => 'required|string|max:255',
        'credit_hours' => 'required|integer|min:1',
    ]);

    $course->update($validated);

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course updated successfully.');
}

/**
 * Delete course
 */
/**
 * Delete course
 */
public function destroy(Course $course)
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
    | Protect Existing Academic Records
    |--------------------------------------------------------------------------
    */

    $hasGrades = $course->grades()->exists();

    $hasOfferings = $course->offerings()->exists();

    $hasEnrollments = $course->students()->exists();

    $hasTeacherAssignments = $course->teachers()->exists();

    if (
        $hasGrades ||
        $hasOfferings ||
        $hasEnrollments ||
        $hasTeacherAssignments
    ) {
        return redirect()
            ->route('courses.index')
            ->with(
                'error',
                'This course cannot be deleted because it has existing grades, course offerings, student enrollments, or teacher assignments.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Course
    |--------------------------------------------------------------------------
    */

    $course->delete();

    return redirect()
        ->route('courses.index')
        ->with(
            'success',
            'Course deleted successfully.'
        );
}}