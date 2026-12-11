<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\CourseOffering;

class GradeController extends Controller
{
    // =========================================================
    // Display all grades
    // =========================================================
public function index(Request $request)
{
    $user = auth()->user();
    $selectedCourse = $request->query('course');

    $query = Grade::with(['student', 'course']);

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $offerings = $teacher->courseOfferings()->get();

        if ($selectedCourse) {
            if (!$offerings->contains('course_id', (int) $selectedCourse)) {
                abort(403, 'You are not assigned to this course.');
            }

            $query->where('course_id', $selectedCourse);
        }

        $query->where(function ($gradeQuery) use ($offerings) {

            foreach ($offerings as $offering) {

                $gradeQuery->orWhere(function ($q) use ($offering) {

                    $q->where('course_id', $offering->course_id)
                      ->where('academic_year', $offering->academic_year)
                      ->where('semester', $offering->semester)
                      ->whereHas('student', function ($studentQuery) use ($offering) {
                          $studentQuery->where(
                              'section_id',
                              $offering->section_id
                          );
                      });

                });

            }

            if ($offerings->isEmpty()) {
                $gradeQuery->whereRaw('1 = 0');
            }
        });

    } else {

        if ($selectedCourse) {
            $query->where('course_id', $selectedCourse);
        }
    }

    $grades = $query->latest()->get();

    return view('grades.index', compact(
        'grades',
        'selectedCourse'
    ));
}


    // =========================================================
    // Show create form
    // =========================================================
public function create(Request $request)
{
    $user = auth()->user();
    $selectedCourse = $request->query('course');

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $offerings = $teacher->courseOfferings()
            ->with('course')
            ->get();

        if (
            $selectedCourse &&
            !$offerings->contains('course_id', (int) $selectedCourse)
        ) {
            abort(403, 'You are not assigned to this course.');
        }

        $courses = $offerings
            ->pluck('course')
            ->filter()
            ->unique('id')
            ->sortBy('course_name')
            ->values();

        $sectionIds = $offerings
            ->pluck('section_id')
            ->unique()
            ->values();

        $students = Student::whereIn('section_id', $sectionIds)
            ->orderBy('name')
            ->get();

    } else {

        $courses = Course::orderBy('course_name')->get();

        $students = Student::orderBy('name')->get();
    }

    return view('grades.create', compact(
        'students',
        'courses',
        'selectedCourse'
    ));
}
    // =========================================================
    // Store new grade
    // =========================================================
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'student_id' =>
                'required|exists:students,id',

            'course_id' =>
                'required|exists:courses,id',

            'academic_year' =>
                'required|string|max:20',

            'semester' =>
                'required|string|max:20',

            'score' =>
                'required|numeric|min:0|max:100',

        ]);


      /*
|--------------------------------------------------------------------------
| Find Student
|--------------------------------------------------------------------------
*/

$student = Student::find($validated['student_id']);

if (!$student) {
    return back()
        ->withInput()
        ->with('error', 'Selected student was not found.');
}

/*
|--------------------------------------------------------------------------
| Teacher Course Offering Permission
|--------------------------------------------------------------------------
*/

if (auth()->user()->isTeacher()) {

    $teacher = auth()->user()->teacher;

    if (!$teacher) {
        abort(403, 'Unauthorized.');
    }

    $allowedOffering = $teacher->courseOfferings()
        ->where('course_id', $validated['course_id'])
        ->where('academic_year', $validated['academic_year'])
        ->where('semester', $validated['semester'])
        ->where('section_id', $student->section_id)
        ->exists();

    if (!$allowedOffering) {
        abort(403, 'You are not assigned to this course, section and academic period.');
    }
}


        /*
        |--------------------------------------------------------------------------
        | Student → Course → Academic Period Permission
        |--------------------------------------------------------------------------
        |
        | Student must be enrolled in:
        |
        | Course
        | + Academic Year
        | + Semester
        |
        */

        $studentEnrolled = $student
            ->courses()
            ->where(
                'courses.id',
                $validated['course_id']
            )
            ->wherePivot(
                'academic_year',
                $validated['academic_year']
            )
            ->wherePivot(
                'semester',
                $validated['semester']
            )
            ->exists();


        if (!$studentEnrolled) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'This student is not enrolled in the selected course for the selected academic year and semester.'
                );

        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Grade
        |--------------------------------------------------------------------------
        */

        $exists = Grade::where(
                'student_id',
                $validated['student_id']
            )
            ->where(
                'course_id',
                $validated['course_id']
            )
            ->where(
                'academic_year',
                $validated['academic_year']
            )
            ->where(
                'semester',
                $validated['semester']
            )
            ->exists();


        if ($exists) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Grade already exists for this student, course, academic year and semester.'
                );

        }


        /*
        |--------------------------------------------------------------------------
        | Calculate Letter Grade
        |--------------------------------------------------------------------------
        */

        $validated['grade'] =
            $this->calculateGrade(
                $validated['score']
            );


        /*
        |--------------------------------------------------------------------------
        | Calculate Grade Point
        |--------------------------------------------------------------------------
        */

        $validated['grade_point'] =
            $this->calculateGradePoint(
                $validated['grade']
            );


        /*
        |--------------------------------------------------------------------------
        | Default Status
        |--------------------------------------------------------------------------
        */

        $validated['status'] = 'pending';


        /*
        |--------------------------------------------------------------------------
        | Create Grade
        |--------------------------------------------------------------------------
        */

        Grade::create($validated);


        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('grades.index')
            ->with(
                'success',
                'Grade added successfully.'
            );
    }


    // =========================================================
    // Edit grade
    // =========================================================
    public function edit(Grade $grade)
    {
      /*
|--------------------------------------------------------------------------
| Permission Check
|--------------------------------------------------------------------------
*/

$this->ensureTeacherCanAccessGrade($grade);

/*
|--------------------------------------------------------------------------
| Students and Courses
|--------------------------------------------------------------------------
*/

if (auth()->user()->isTeacher()) {

    $teacher = auth()->user()->teacher;

    if (!$teacher) {
        abort(403, 'Unauthorized.');
    }

    $offerings = $teacher->courseOfferings()
        ->with('course')
        ->get();

    $sectionIds = $offerings
        ->pluck('section_id')
        ->unique()
        ->values();

    $students = Student::whereIn('section_id', $sectionIds)
        ->orderBy('name')
        ->get();

    $courses = $offerings
        ->pluck('course')
        ->filter()
        ->unique('id')
        ->sortBy('course_name')
        ->values();

} else {

    $students = Student::orderBy('name')->get();

    $courses = Course::orderBy('course_name')->get();
}

return view('grades.edit', compact(
    'grade',
    'students',
    'courses'
)); }
// =========================================================

// =========================================================
// Update grade
// =========================================================
public function update(
    Request $request,
    Grade $grade
) {

    /*
    |--------------------------------------------------------------------------
    | Existing Grade Permission
    |--------------------------------------------------------------------------
    | Teacher can only update grades belonging to their assigned
    | Course Offering, Section and academic period.
    */

    $this->ensureTeacherCanAccessGrade($grade);


    /*
    |--------------------------------------------------------------------------
    | Validate Request
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([

        'student_id' =>
            'required|exists:students,id',

        'course_id' =>
            'required|exists:courses,id',

        'academic_year' =>
            'required|string|max:20',

        'semester' =>
            'required|string|max:20',

        'score' =>
            'required|numeric|min:0|max:100',

    ]);


    /*
    |--------------------------------------------------------------------------
    | Find Selected Student
    |--------------------------------------------------------------------------
    */

    $student = Student::find(
        $validated['student_id']
    );


    if (!$student) {

        return back()
            ->withInput()
            ->with(
                'error',
                'Selected student was not found.'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | Teacher Course Offering Permission
    |--------------------------------------------------------------------------
    | Teacher must be assigned to the selected:
    | Course + Section + Academic Year + Semester.
    */

    if (auth()->user()->isTeacher()) {

        $teacher = auth()->user()->teacher;


        if (!$teacher) {

            abort(
                403,
                'Unauthorized.'
            );

        }


        $allowedOffering = $teacher
            ->courseOfferings()
            ->where(
                'course_id',
                $validated['course_id']
            )
            ->where(
                'section_id',
                $student->section_id
            )
            ->where(
                'academic_year',
                $validated['academic_year']
            )
            ->where(
                'semester',
                $validated['semester']
            )
            ->exists();


        if (!$allowedOffering) {

            abort(
                403,
                'You are not assigned to this course, section and academic period.'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Prevent Duplicate Grade During Update
    |--------------------------------------------------------------------------
    | Ignore the current grade record itself.
    */

    $duplicateGrade = Grade::where(
            'student_id',
            $validated['student_id']
        )
        ->where(
            'course_id',
            $validated['course_id']
        )
        ->where(
            'academic_year',
            $validated['academic_year']
        )
        ->where(
            'semester',
            $validated['semester']
        )
        ->where(
            'id',
            '!=',
            $grade->id
        )
        ->exists();


    if ($duplicateGrade) {

        return back()
            ->withInput()
            ->with(
                'error',
                'Another grade already exists for this student, course, academic year and semester.'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | Student → Course → Academic Period Permission Check
    |--------------------------------------------------------------------------
    | Student must be enrolled in the selected course,
    | academic year and semester.
    */

    $studentAssignedToCourse = $student
        ->courses()
        ->where(
            'courses.id',
            $validated['course_id']
        )
        ->wherePivot(
            'academic_year',
            $validated['academic_year']
        )
        ->wherePivot(
            'semester',
            $validated['semester']
        )
        ->exists();


    if (!$studentAssignedToCourse) {

        return back()
            ->withInput()
            ->with(
                'error',
                'This student is not enrolled in the selected course for the selected academic year and semester.'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | Calculate Letter Grade
    |--------------------------------------------------------------------------
    */

    $validated['grade'] =
        $this->calculateGrade(
            $validated['score']
        );


    /*
    |--------------------------------------------------------------------------
    | Calculate Grade Point
    |--------------------------------------------------------------------------
    */

    $validated['grade_point'] =
        $this->calculateGradePoint(
            $validated['grade']
        );


    /*
    |--------------------------------------------------------------------------
    | Reset Status
    |--------------------------------------------------------------------------
    | Updated grades must be approved again.
    */

    $validated['status'] = 'pending';


    /*
    |--------------------------------------------------------------------------
    | Update Grade
    |--------------------------------------------------------------------------
    */

    $grade->update(
        $validated
    );


    /*
    |--------------------------------------------------------------------------
    | Success
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('grades.index')
        ->with(
            'success',
            'Grade updated successfully.'
        );
}


    // =========================================================
    // Get Students By Course + Academic Period
    // =========================================================
public function getStudentsByCourse(
    Request $request,
    Course $course
) {
    $user = auth()->user();

    $academicYear = $request->query('academic_year', '2026');
    $semester = $request->query('semester', 'Semester II');

    $query = $course->students()
        ->wherePivot('academic_year', $academicYear)
        ->wherePivot('semester', $semester);

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $sectionIds = $teacher->courseOfferings()
            ->where('course_id', $course->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->pluck('section_id')
            ->unique()
            ->values();

        if ($sectionIds->isEmpty()) {
            abort(403, 'You are not assigned to this course and academic period.');
        }

        $query->whereIn('students.section_id', $sectionIds);
    }

    $students = $query
        ->orderBy('name')
        ->get();

    return response()->json($students);
}


    // =========================================================
    // Delete grade
    // =========================================================
    public function destroy(Grade $grade)
    {
        /*
        |--------------------------------------------------------------------------
        | Permission Check
        |--------------------------------------------------------------------------
        */

        $this->ensureTeacherCanAccessGrade($grade);


        /*
        |--------------------------------------------------------------------------
        | Delete
        |--------------------------------------------------------------------------
        */

        $grade->delete();


        return redirect()
            ->route('grades.index')
            ->with(
                'success',
                'Grade deleted successfully.'
            );
    }


    // =========================================================
    // Student Grade Report
    // =========================================================
   public function studentGrades(Student $student)
{
    $user = auth()->user();

    $query = $student->grades()
        ->with('course');

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $offerings = $teacher->courseOfferings()
            ->where('section_id', $student->section_id)
            ->get();

        $query->where(function ($gradeQuery) use ($offerings) {

            foreach ($offerings as $offering) {

                $gradeQuery->orWhere(function ($q) use ($offering) {

                    $q->where('course_id', $offering->course_id)
                      ->where('academic_year', $offering->academic_year)
                      ->where('semester', $offering->semester);

                });

            }

            if ($offerings->isEmpty()) {
                $gradeQuery->whereRaw('1 = 0');
            }
        });
    }

    $grades = $query
        ->orderBy('academic_year')
        ->orderBy('semester')
        ->get();

    return view('grades.student', compact(
        'student',
        'grades'
    ));
}

    // =========================================================
    // Pending Grades
    // =========================================================
    public function pending()
    {
        $grades = Grade::with([
                'student',
                'course'
            ])
            ->where(
                'status',
                'pending'
            )
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();


        return view(
            'grades.pending',
            compact('grades')
        );
    }


    // =========================================================
    // Approve Grade
    // =========================================================
    public function approve(Grade $grade)
    {
        $grade->update([
            'status' => 'approved',
        ]);


        return redirect()
            ->route('grades.pending')
            ->with(
                'success',
                'Grade approved successfully.'
            );
    }


    // =========================================================
    // Reject Grade
    // =========================================================
    public function reject(Grade $grade)
    {
        $grade->update([
            'status' => 'rejected',
        ]);


        return redirect()
            ->route('grades.pending')
            ->with(
                'success',
                'Grade rejected successfully.'
            );
    }


    // =========================================================
    // Calculate Letter Grade
    // =========================================================
    private function calculateGrade($score)
    {
        if ($score <= 40) {

            return 'F';

        } elseif ($score <= 45) {

            return 'D';

        } elseif ($score <= 50) {

            return 'C-';

        } elseif ($score <= 60) {

            return 'C';

        } elseif ($score <= 65) {

            return 'C+';

        } elseif ($score <= 70) {

            return 'B-';

        } elseif ($score <= 75) {

            return 'B';

        } elseif ($score <= 80) {

            return 'B+';

        } elseif ($score <= 85) {

            return 'A-';

        } elseif ($score <= 90) {

            return 'A';
        }

        return 'A+';
    }


    // =========================================================
    // Grade → Grade Point
    // =========================================================
    private function calculateGradePoint($grade)
    {
        return match ($grade) {

            'A+', 'A' => 4.00,

            'A-' => 3.75,

            'B+' => 3.50,

            'B' => 3.00,

            'B-' => 2.75,

            'C+' => 2.50,

            'C' => 2.00,

            'C-' => 1.75,

            'D' => 1.00,

            default => 0.00,

        };
    }


    // =========================================================
    // Teacher Grade Access Permission
    // =========================================================
private function ensureTeacherCanAccessGrade(
    Grade $grade
): void {

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Admin & Registrar
    |--------------------------------------------------------------------------
    */

    if (
        $user->isAdmin() ||
        $user->isRegistrar()
    ) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Teacher
    |--------------------------------------------------------------------------
    */

    if ($user->isTeacher()) {

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Unauthorized.');
        }

        $student = $grade->student;

        if (!$student) {
            abort(403, 'Student not found.');
        }

        $allowed = $teacher->courseOfferings()
            ->where('course_id', $grade->course_id)
            ->where('academic_year', $grade->academic_year)
            ->where('semester', $grade->semester)
            ->where('section_id', $student->section_id)
            ->exists();

        if (!$allowed) {
            abort(403, 'You are not authorized to access this grade.');
        }

        return;
    }

    abort(403, 'Unauthorized.');
}
            }
