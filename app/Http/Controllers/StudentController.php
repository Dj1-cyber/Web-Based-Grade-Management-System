<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Department;
use App\Models\Program;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;



class StudentController extends Controller
{
    // ==========================
    // Display all students
    // ==========================
    public function index(Request $request)
    {
        $search = $request->search;

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Teacher sees students from assigned courses only
        |--------------------------------------------------------------------------
        */

        if ($user->isTeacher()) {

            $teacher = $user->teacher;

            if ($teacher) {

                $courseIds = $teacher
                    ->courses()
                    ->pluck('courses.id');

                $students = Student::with([
                        'department',
                        'program',
                    ])
                    ->whereHas('grades', function ($query) use ($courseIds) {

                        $query->whereIn('course_id', $courseIds);

                    })
                    ->when($search, function ($query) use ($search) {

                        $query->where(function ($q) use ($search) {

                            $q->where('student_id', 'like', "%{$search}%")
                              ->orWhere('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%")
                              ->orWhere('phone', 'like', "%{$search}%");

                        });

                    })
                    ->orderBy('student_id')
                    ->paginate(10);

            } else {

                $students = collect();

            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | Admin & Registrar see all students
            |--------------------------------------------------------------------------
            */

            $students = Student::with([
                    'department',
                    'program',
                ])
                ->when($search, function ($query) use ($search) {

                    $query->where(function ($q) use ($search) {

                        $q->where('student_id', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%")
                          ->orWhere('phone', 'like', "%{$search}%");

                    });

                })
                ->orderBy('student_id')
                ->paginate(10);
        }

        return view('students.index', compact('students'));
    }


    // ==========================
    // Show create form
    // ==========================
  public function create()
{
    /*
    |--------------------------------------------------------------------------
    | Departments
    |--------------------------------------------------------------------------
    */

    $departments = Department::orderBy('name')->get();


    /*
    |--------------------------------------------------------------------------
    | Student Statuses
    |--------------------------------------------------------------------------
    */

    $statuses = [
        'Active',
        'Inactive',
        'Graduated',
        'Suspended',
        'Withdrawn',
    ];


    return view('students.create', compact(
        'departments',
        'statuses'
    ));
}

    // ==========================
    // Get Programs by Department
    // ==========================
    public function getProgramsByDepartment($department)
    {
        $programs = Program::where('department_id', $department)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'code',
                'program_level',
                'study_mode',
                'duration_years',
                'total_semesters',
            ]);

        return response()->json($programs);
    }
public function getSectionsByProgram($program)
{
    $sections = Section::where('program_id', $program)
        ->orderBy('name')
        ->get([
            'id',
            'name',
            'academic_year',
            'semester',
        ]);

    return response()->json($sections);
}


// ==========================
// Store new student
// ==========================
public function store(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | Validate Student Information
    |--------------------------------------------------------------------------
    |
    | Student ID is generated automatically.
    | Email is optional.
    |
    */

    $validated = $request->validate([

        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'email' => [
            'nullable',
            'email',
            'max:255',
            'unique:students,email',
            'unique:users,email',
        ],

        'phone' => [
            'required',
            'string',
            'max:20',
        ],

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

        'status' => [
            'required',
            'in:Active,Inactive,Graduated,Suspended,Withdrawn',
        ],

    ]);


    /*
    |--------------------------------------------------------------------------
    | Get Selected Program
    |--------------------------------------------------------------------------
    |
    | The selected program must belong to the selected department
    | and must be active.
    |
    */

    $program = Program::where('id', $validated['program_id'])
        ->where('department_id', $validated['department_id'])
        ->where('status', 'Active')
        ->firstOrFail();

    $section = Section::where('id', $request->section_id)
    ->where('program_id', $program->id)
    ->where('department_id', $request->department_id)
    ->firstOrFail();


    /*
    |--------------------------------------------------------------------------
    | Database Transaction
    |--------------------------------------------------------------------------
    |
    | User and Student must be created together.
    | If one operation fails, everything is rolled back.
    |
    */

    return DB::transaction(function () use ($validated, $program, $section) {


/*
|--------------------------------------------------------------------------
| Generate Department-Based Student ID Automatically
|--------------------------------------------------------------------------
|
| Student ID numbering starts separately for each department.
|
| Example:
|
| Department 1:
| RVU001
| RVU002
| RVU003
|
| Department 2:
| RVU001
| RVU002
|
*/

$department = $program->department;

$departmentCode = strtoupper(
    trim($department->code)
);


/*
|--------------------------------------------------------------------------
| Generate Next Student ID Within Department
|--------------------------------------------------------------------------
|
| Examples:
|
| Computer Science → CS_RVU001, CS_RVU002...
| MIS              → MIS_RVU001, MIS_RVU002...
| Health Sciences  → HS_RVU001, HS_RVU002...
|
*/

$lastStudent = Student::where(
        'department_id',
        $department->id
    )
    ->where(
        'student_id',
        'like',
        $departmentCode . '_RVU%'
    )
    ->get()
    ->map(function ($student) use ($departmentCode) {

        return (int) str_replace(
            $departmentCode . '_RVU',
            '',
            $student->student_id
        );

    })
    ->max();


$nextNumber = ($lastStudent ?? 0) + 1;

/*
|--------------------------------------------------------------------------
| Generate Department-Based Student ID
|--------------------------------------------------------------------------
|
| Examples:
|
| Computer Science → CS_RVU001
| MIS              → MIS_RVU001
| Health Sciences  → HS_RVU001
|
*/

do {

    $studentId =
        $departmentCode .
        '_RVU' .
        str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

    $nextNumber++;

} while (
    Student::where('student_id', $studentId)->exists()
);


/*
|--------------------------------------------------------------------------
| Generate Login Email
|--------------------------------------------------------------------------
|
| If the student provides a real email, use it.
|
| If no email is provided, generate a system email
| from the department-based Student ID.
|
| Example:
|
| CS_RVU001
| ↓
| cs_rvu001@student.local
|
*/

if (!empty($validated['email'])) {

    $studentEmail = strtolower(
        trim($validated['email'])
    );

} else {

    $studentEmail =
        strtolower($studentId) .
        '@student.local';

}

   /*
        |--------------------------------------------------------------------------
        | Create User Account
        |--------------------------------------------------------------------------
        |
        | Temporary password:
        |
        | password123
        |
        | This will be changed later through the student
        | password-change workflow.
        |
        */

        $user = User::create([

            'name' => $validated['name'],

            'email' => $studentEmail,

            'password' => Hash::make('password123'),

            'role' => 'student',

        ]);


        /*
        |--------------------------------------------------------------------------
        | Create Student
        |--------------------------------------------------------------------------
        */

        Student::create([

            'user_id' => $user->id,

            /*
            |--------------------------------------------------------------------------
            | Automatically Generated Student ID
            |--------------------------------------------------------------------------
            */

            'student_id' => $studentId,

            'name' => $validated['name'],

            /*
            |--------------------------------------------------------------------------
            | Real Email OR Generated System Email
            |--------------------------------------------------------------------------
            */

            'email' => $studentEmail,

            'phone' => $validated['phone'],

            'department_id' => $program->department_id,

            'program_id' => $program->id,
            'section_id' => $section->id,

            /*
            |--------------------------------------------------------------------------
            | Automatically Taken From Program
            |--------------------------------------------------------------------------
            */

            'program_level' => $program->program_level,

            'study_mode' => $program->study_mode,

            'status' => $validated['status'],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                "Student added successfully. Student ID: {$studentId} | Login Email: {$studentEmail} | Temporary Password: password123"
            );

    });
}
    // ==========================
    // Student Course Enrollment Selection
    // ==========================
    public function enrollment(Request $request)
    {
        $search = $request->search;

        $students = Student::when($search, function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('student_id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");

            });

        })
        ->orderBy('student_id')
        ->paginate(10);

        return view(
            'students.enrollment',
            compact('students')
        );
    }


    // ==========================
    // Show Student Course Enrollment
    // ==========================
    public function courses(Request $request, Student $student)
    {
        /*
        |--------------------------------------------------------------------------
        | Academic Year
        |--------------------------------------------------------------------------
        */

        $academicYear = $request->academic_year ?? '2026';


        /*
        |--------------------------------------------------------------------------
        | Semester
        |--------------------------------------------------------------------------
        */

        $semester = $request->semester ?? 'Semester II';


        /*
        |--------------------------------------------------------------------------
        | Available Courses
        |--------------------------------------------------------------------------
        */

        $courses = Course::orderBy('course_name')->get();


        /*
        |--------------------------------------------------------------------------
        | Already Enrolled Courses
        |--------------------------------------------------------------------------
        */

        $enrolledCourseIds = $student->courses()
            ->wherePivot('academic_year', $academicYear)
            ->wherePivot('semester', $semester)
            ->pluck('courses.id')
            ->toArray();


        return view(
            'students.courses',
            compact(
                'student',
                'courses',
                'academicYear',
                'semester',
                'enrolledCourseIds'
            )
        );
    }


    // ==========================
    // Save Student Course Enrollment
    // ==========================
    public function updateCourses(Request $request, Student $student)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Enrollment Information
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'academic_year' => [
                'required',
                'string',
                'max:20',
            ],

            'semester' => [
                'required',
                'string',
                'max:50',
            ],

            'courses' => [
                'nullable',
                'array',
            ],

            'courses.*' => [
                'exists:courses,id',
            ],

        ]);


        $academicYear = $validated['academic_year'];

        $semester = $validated['semester'];

        $courseIds = $validated['courses'] ?? [];


        /*
        |--------------------------------------------------------------------------
        | Remove Existing Enrollment
        |--------------------------------------------------------------------------
        */

        $student->courses()
            ->wherePivot('academic_year', $academicYear)
            ->wherePivot('semester', $semester)
            ->detach();


        /*
        |--------------------------------------------------------------------------
        | Create New Enrollment Records
        |--------------------------------------------------------------------------
        */

        foreach ($courseIds as $courseId) {

            $student->courses()->attach(
                $courseId,
                [
                    'academic_year' => $academicYear,
                    'semester' => $semester,
                ]
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('students.courses', [
                'student' => $student->id,
                'academic_year' => $academicYear,
                'semester' => $semester,
            ])
            ->with(
                'success',
                'Student courses updated successfully.'
            );
    }


    // ==========================
    // Student My Courses
    // ==========================
    public function myCourses(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Logged-in Student
        |--------------------------------------------------------------------------
        */

        $student = auth()->user()->student;

        if (!$student) {
            abort(403);
        }


        /*
        |--------------------------------------------------------------------------
        | Academic Year
        |--------------------------------------------------------------------------
        */

        $academicYear = $request->academic_year ?? '2026';


        /*
        |--------------------------------------------------------------------------
        | Semester
        |--------------------------------------------------------------------------
        */

        $semester = $request->semester ?? 'Semester II';


        /*
        |--------------------------------------------------------------------------
        | Get Student Courses
        |--------------------------------------------------------------------------
        */

        $courses = $student->courses()
            ->wherePivot('academic_year', $academicYear)
            ->wherePivot('semester', $semester)
            ->orderBy('course_name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Total Courses
        |--------------------------------------------------------------------------
        */

        $totalCourses = $courses->count();


        /*
        |--------------------------------------------------------------------------
        | Total Credit Hours
        |--------------------------------------------------------------------------
        */

        $totalCredits = $courses->sum('credit_hours');


        return view(
            'students.my-courses',
            compact(
                'student',
                'courses',
                'academicYear',
                'semester',
                'totalCourses',
                'totalCredits'
            )
        );
    }

    // ==========================
// Show Student Profile
// ==========================
public function show(Student $student)
{
    /*
    |--------------------------------------------------------------------------
    | Student Access Protection
    |--------------------------------------------------------------------------
    */

    if (auth()->user()->isStudent()) {

        if (
            auth()->user()->student == null ||
            auth()->user()->student->id != $student->id
        ) {
            abort(403);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Load Student Relationships
    |--------------------------------------------------------------------------
    */

    $student->load([
        'department',
        'program',
    ]);


    /*
    |--------------------------------------------------------------------------
    | Student Courses
    |--------------------------------------------------------------------------
    */

    $courses = $student->courses()
        ->orderBy('course_name')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Academic Summary
    |--------------------------------------------------------------------------
    */

    $totalCourses = $courses->count();

    $totalCredits = $courses->sum('credit_hours');

    $gpa = $student->calculateGPA();

    $cgpa = $student->calculateCGPA();


    /*
    |--------------------------------------------------------------------------
    | Return Profile View
    |--------------------------------------------------------------------------
    */

    return view(
        'students.show',
        compact(
            'student',
            'courses',
            'totalCourses',
            'totalCredits',
            'gpa',
            'cgpa'
        )
    );
}

// ==========================
// Show edit form
// ==========================
public function edit(Student $student)
{
    /*
    |--------------------------------------------------------------------------
    | Departments
    |--------------------------------------------------------------------------
    | Show all departments so that students who were previously
    | registered without a department can now be assigned one.
    |--------------------------------------------------------------------------
    */

    $departments = Department::orderBy('name')->get();


    /*
    |--------------------------------------------------------------------------
    | Student Statuses
    |--------------------------------------------------------------------------
    */

    $statuses = [
        'Active',
        'Inactive',
        'Graduated',
        'Suspended',
        'Withdrawn',
    ];


    /*
    |--------------------------------------------------------------------------
    | Current Program
    |--------------------------------------------------------------------------
    | If the student already has a department, load programs
    | belonging to that department.
    |
    | If department_id is NULL, programs will be loaded later
    | by JavaScript after the administrator selects a department.
    |--------------------------------------------------------------------------
    */

    $programs = collect();

    if ($student->department_id) {

        $programs = Program::where(
                'department_id',
                $student->department_id
            )
            ->where('status', 'Active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'code',
                'program_level',
                'study_mode',
                'duration_years',
                'total_semesters',
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Return Edit View
    |--------------------------------------------------------------------------
    */

    return view(
        'students.edit',
        compact(
            'student',
            'departments',
            'programs',
            'statuses'
        )
    );
}

    // ==========================
    // Update student
    // ==========================
    public function update(Request $request, Student $student)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Student Information
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'student_id' => [
                'required',
                'string',
                'max:50',
                'unique:students,student_id,' . $student->id,
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:students,email,' . $student->id,
                'unique:users,email,' . $student->user_id,
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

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

            'status' => [
                'required',
                'in:Active,Inactive,Graduated,Suspended,Withdrawn',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Get Selected Program
        |--------------------------------------------------------------------------
        |
        | Make sure the selected Program belongs to the
        | selected Department.
        |
        */

        $program = Program::where('id', $validated['program_id'])
            ->where('department_id', $validated['department_id'])
            ->where('status', 'Active')
            ->firstOrFail();
        $section = Section::where('id', $validated['section_id'])
            ->where('program_id', $program->id)
            ->where('department_id', $validated['department_id'])
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Update Student
        |--------------------------------------------------------------------------
        */

        $student->update([

            'student_id' => $validated['student_id'],

            'name' => $validated['name'],

            'email' => $validated['email'],

            'phone' => $validated['phone'],

            'department_id' => $program->department_id,

            'program_id' => $program->id,
            
            'section_id' => $section->id,

            /*
            |--------------------------------------------------------------------------
            | Automatically synchronized from Program
            |--------------------------------------------------------------------------
            */

            'program_level' => $program->program_level,

            'study_mode' => $program->study_mode,

            'status' => $validated['status'],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Keep User Account Synchronized
        |--------------------------------------------------------------------------
        */

        if ($student->user) {

            $student->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'Student updated successfully.'
            );
    }


    // ==========================
    // Display Student GPA
    // ==========================
    public function gpa(Student $student)
    {
        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }

        $grades = $student->grades()
            ->with('course')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->join(
                'courses',
                'grades.course_id',
                '=',
                'courses.id'
            )
            ->orderBy('courses.course_code')
            ->select('grades.*')
            ->get();

        $totalCredits = 0;
        $totalQualityPoints = 0;

        foreach ($grades as $grade) {

            $credit = $grade->course->credit_hours ?? 0;

            $point = match ($grade->grade) {
                'A+' => 4.00,
                'A'  => 4.00,
                'A-' => 3.75,
                'B+' => 3.50,
                'B'  => 3.00,
                'B-' => 2.75,
                'C+' => 2.50,
                'C'  => 2.00,
                'C-' => 1.75,
                'D'  => 1.00,
                default => 0.00,
            };

            $grade->grade_point = $point;

            $grade->quality_point =
                $point * $credit;

            $totalCredits += $credit;

            $totalQualityPoints +=
                $grade->quality_point;
        }

        $gpa = $totalCredits > 0
            ? round(
                $totalQualityPoints / $totalCredits,
                2
            )
            : 0.00;

        $summary = [
            'total_courses' => $grades->count(),
            'total_credits' => $totalCredits,
            'total_quality_points' =>
                round($totalQualityPoints, 2),
            'gpa' => $gpa,
        ];

        return view(
            'students.gpa',
            compact(
                'student',
                'grades',
                'summary',
                'gpa'
            )
        );
    }


    // ==========================
    // Delete student
    // ==========================
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'Student deleted successfully.'
            );
    }


    // ==========================
    // Display Student GPA PDF
    // ==========================
    public function gpaPDF(Student $student)
    {
        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }

        $grades = $student->grades()
            ->with('course')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        $totalCredits = 0;
        $totalGradePoints = 0;

        foreach ($grades as $grade) {

            $credit =
                $grade->course->credit_hours ?? 0;

            $point = match ($grade->grade) {
                'A+' => 4.00,
                'A'  => 4.00,
                'A-' => 3.75,
                'B+' => 3.50,
                'B'  => 3.00,
                'B-' => 2.75,
                'C+' => 2.50,
                'C'  => 2.00,
                'C-' => 1.75,
                'D'  => 1.00,
                default => 0.00,
            };

            $grade->grade_point = $point;

            $grade->quality_point =
                $point * $credit;

            $totalCredits += $credit;

            $totalGradePoints +=
                $grade->quality_point;
        }

        $gpa = $totalCredits > 0
            ? round(
                $totalGradePoints / $totalCredits,
                2
            )
            : 0.00;

        $summary = [
            'total_courses' => $grades->count(),
            'total_credits' => $totalCredits,
            'total_grade_points' =>
                round($totalGradePoints, 2),
            'gpa' => $gpa,
        ];

        $pdf = Pdf::loadView(
            'students.gpa_pdf',
            compact(
                'student',
                'grades',
                'summary',
                'gpa'
            )
        );

        return $pdf->download(
            'GPA_Report_' .
            $student->student_id .
            '.pdf'
        );
    }


    // ==========================
    // Display Student CGPA
    // ==========================
    public function cgpa(Student $student)
    {
        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }

        $grades = $student->grades()
            ->with('course')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        $semesterGroups = $grades->groupBy(function ($grade) {

            return $grade->academic_year .
                '-' .
                $grade->semester;

        });

        $summary = [];

        $grandCredits = 0;

        $grandQualityPoints = 0;

        foreach ($semesterGroups as $group) {

            $credits = 0;

            $qualityPoints = 0;

            foreach ($group as $grade) {

                $credit =
                    $grade->course->credit_hours ?? 0;

                $point = match ($grade->grade) {
                    'A+' => 4.00,
                    'A'  => 4.00,
                    'A-' => 3.75,
                    'B+' => 3.50,
                    'B'  => 3.00,
                    'B-' => 2.75,
                    'C+' => 2.50,
                    'C'  => 2.00,
                    'C-' => 1.75,
                    'D'  => 1.00,
                    default => 0.00,
                };

                $credits += $credit;

                $qualityPoints +=
                    $point * $credit;
            }

            $semester = $group->first();

            $summary[] = [
                'academic_year' =>
                    $semester->academic_year,

                'semester' =>
                    $semester->semester,

                'credits' =>
                    $credits,

                'gpa' =>
                    $credits > 0
                        ? round(
                            $qualityPoints /
                            $credits,
                            2
                        )
                        : 0,
            ];

            $grandCredits += $credits;

            $grandQualityPoints +=
                $qualityPoints;
        }

        $cgpa = $grandCredits > 0
            ? round(
                $grandQualityPoints /
                $grandCredits,
                2
            )
            : 0;

        return view(
            'students.cgpa',
            compact(
                'student',
                'summary',
                'cgpa'
            )
        );
    }


    // ==========================
    // Display Student Transcript
    // ==========================
    public function transcript(Student $student)
    {
        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }

        $grades = $student->transcript();

        $cgpa = $student->calculateCGPA();

        $summary = $student->semesterSummary();

        return view(
            'students.transcript',
            compact(
                'student',
                'grades',
                'cgpa',
                'summary'
            )
        );
    }


    // ==========================
    // Display Student CGPA PDF
    // ==========================
    public function cgpaPDF(Student $student)
    {
        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }

        $grades = $student->grades()
            ->with('course')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        $semesterGroups = $grades->groupBy(function ($grade) {

            return $grade->academic_year .
                '-' .
                $grade->semester;

        });

        $summary = [];

        $grandCredits = 0;

        $grandQualityPoints = 0;

        foreach ($semesterGroups as $group) {

            $credits = 0;

            $qualityPoints = 0;

            foreach ($group as $grade) {

                $credit =
                    $grade->course->credit_hours ?? 0;

                $point = match ($grade->grade) {
                    'A+' => 4.00,
                    'A'  => 4.00,
                    'A-' => 3.75,
                    'B+' => 3.50,
                    'B'  => 3.00,
                    'B-' => 2.75,
                    'C+' => 2.50,
                    'C'  => 2.00,
                    'C-' => 1.75,
                    'D'  => 1.00,
                    default => 0.00,
                };

                $credits += $credit;

                $qualityPoints +=
                    $point * $credit;
            }

            $semester = $group->first();

            $summary[] = [
                'academic_year' =>
                    $semester->academic_year,

                'semester' =>
                    $semester->semester,

                'credits' =>
                    $credits,

                'gpa' =>
                    $credits > 0
                        ? round(
                            $qualityPoints /
                            $credits,
                            2
                        )
                        : 0,
            ];

            $grandCredits += $credits;

            $grandQualityPoints +=
                $qualityPoints;
        }

        $cgpa = $grandCredits > 0
            ? round(
                $grandQualityPoints /
                $grandCredits,
                2
            )
            : 0;

        $pdf = Pdf::loadView(
            'students.cgpa_pdf',
            compact(
                'student',
                'summary',
                'cgpa'
            )
        );

        return $pdf->download(
            'CGPA_Report_' .
            $student->student_id .
            '.pdf'
        );
    }


    // ==========================
    // Download Transcript PDF
    // ==========================
    public function transcriptPDF(Student $student)
    {
        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }

        $grades = $student->transcript();

        $cgpa = $student->calculateCGPA();

        $summary = $student->semesterSummary();

        $pdf = Pdf::loadView(
            'students.transcript_pdf',
            compact(
                'student',
                'grades',
                'cgpa',
                'summary'
            )
        );

        return $pdf->download(
            'Transcript_' .
            $student->student_id .
            '.pdf'
        );
    }


    /**
     * Professional Student Academic Report PDF
     */
    public function studentReportPDF(Student $student)
    {
        /*
        |--------------------------------------------------------------------------
        | Student Access Protection
        |--------------------------------------------------------------------------
        */

        if (auth()->user()->isStudent()) {

            if (
                auth()->user()->student == null ||
                auth()->user()->student->id != $student->id
            ) {
                abort(403);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Get Student Grades
        |--------------------------------------------------------------------------
        */

        $grades = $student->grades()
            ->with('course')
            ->join(
                'courses',
                'grades.course_id',
                '=',
                'courses.id'
            )
            ->select('grades.*')
            ->orderBy('academic_year', 'asc')
            ->orderByRaw("
                CASE
                    WHEN semester = 'Semester I' THEN 1
                    WHEN semester = 'Semester II' THEN 2
                    ELSE 3
                END
            ")
            ->orderBy(
                'courses.course_code',
                'asc'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Total Credits
        |--------------------------------------------------------------------------
        */

        $totalCredits = 0;

        foreach ($grades as $grade) {

            $totalCredits +=
                $grade->course->credit_hours ?? 0;
        }


        /*
        |--------------------------------------------------------------------------
        | GPA
        |--------------------------------------------------------------------------
        */

        $gpa = $student->calculateGPA();


        /*
        |--------------------------------------------------------------------------
        | CGPA
        |--------------------------------------------------------------------------
        */

        $cgpa = $student->calculateCGPA();


        /*
        |--------------------------------------------------------------------------
        | Total Courses
        |--------------------------------------------------------------------------
        */

        $totalCourses = $grades->count();


        /*
        |--------------------------------------------------------------------------
        | Department
        |--------------------------------------------------------------------------
        */

        $departmentName =
            $student->department?->name;


        /*
        |--------------------------------------------------------------------------
        | Program
        |--------------------------------------------------------------------------
        */

        $programName =
            $student->program?->name;


        /*
        |--------------------------------------------------------------------------
        | Generate PDF
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView(
            'reports.students_pdf',
            compact(
                'student',
                'grades',
                'totalCourses',
                'totalCredits',
                'gpa',
                'cgpa',
                'departmentName',
                'programName'
            )
        );


        /*
        |--------------------------------------------------------------------------
        | PDF Settings
        |--------------------------------------------------------------------------
        */

        $pdf->setPaper(
            'A4',
            'portrait'
        );


        /*
        |--------------------------------------------------------------------------
        | Browser Preview
        |--------------------------------------------------------------------------
        */

        return $pdf->stream(
            'Student_Report_' .
            $student->student_id .
            '.pdf'
        );
    }
}