<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index(Request $request)
    {

        /*
        |--------------------------------------------------------------------------
        | Academic Filter
        |--------------------------------------------------------------------------
        */

        $selectedAcademicYear = $request->academic_year ?? date('Y');

        $selectedSemester = $request->semester ?? 'Semester II';


        /*
        |--------------------------------------------------------------------------
        | Filter Options
        |--------------------------------------------------------------------------
        */
$academicYears = \App\Models\CourseOffering::select('academic_year')
    ->distinct()
    ->orderBy('academic_year', 'desc')
    ->pluck('academic_year');

$semesters = \App\Models\CourseOffering::select('semester')
    ->distinct()
    ->orderBy('semester')
    ->pluck('semester');



        /*
        |--------------------------------------------------------------------------
        | Basic Statistics
        |--------------------------------------------------------------------------
        */


        $students = Student::count();

        $teachers = Teacher::count();

        $totalCourses = Course::count();



        $gradeQuery = Grade::query()
            ->where('academic_year',$selectedAcademicYear)
            ->where('semester',$selectedSemester);



        $grades = $gradeQuery->count();



        /*
        |--------------------------------------------------------------------------
        | Recent Records
        |--------------------------------------------------------------------------
        */


        $recentStudents = Student::latest()
            ->take(5)
            ->get();



        $recentGrades = Grade::with([
                'student',
                'course'
            ])
            ->latest()
            ->take(5)
            ->get();



        /*
        |--------------------------------------------------------------------------
        | GPA Statistics
        |--------------------------------------------------------------------------
        */


        $studentList = Student::with([

            'grades' => function($query) use (
                $selectedAcademicYear,
                $selectedSemester
            ){

                $query->where(
                    'academic_year',
                    $selectedAcademicYear
                )
                ->where(
                    'semester',
                    $selectedSemester
                );

            },

            'grades.course'

        ])->get();



        $highestGPA = 0;

        $lowestGPA = null;

        $totalGPA = 0;

        $studentCountWithGrades = 0;

        $topStudent = null;



        foreach($studentList as $student){


            if($student->grades->count()==0){

                continue;

            }


            $gpa = $student->calculateGPA(
                $selectedAcademicYear,
                $selectedSemester
            );


            $studentCountWithGrades++;


            $totalGPA += $gpa;



            if($gpa > $highestGPA){

                $highestGPA = $gpa;

                $topStudent = $student;

            }



            if(
                $lowestGPA === null ||
                $gpa < $lowestGPA
            ){

                $lowestGPA = $gpa;

            }

        }



        $averageGPA = $studentCountWithGrades > 0

            ? round(
                $totalGPA / $studentCountWithGrades,
                2
            )

            : 0;



        $highestGPA = round(
            $highestGPA,
            2
        );


        $lowestGPA = $lowestGPA !== null

            ? round($lowestGPA,2)

            : 0;
        /*
        |--------------------------------------------------------------------------
        | Overview Chart
        |--------------------------------------------------------------------------
        */

        $overviewChart = [

            'labels' => [
                'Students',
                'Teachers',
                'Courses',
                'Grades'
            ],

            'values' => [

                $students,
                $teachers,
                $totalCourses,
                $grades

            ]

        ];



        /*
        |--------------------------------------------------------------------------
        | Grade Distribution Chart
        |--------------------------------------------------------------------------
        */


        $gradeDistribution = Grade::select(
                'grade',
                DB::raw('COUNT(*) as total')
            )
            ->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->groupBy('grade')
            ->get();



        $gradeChart = [

            'labels' => [],

            'values' => []

        ];



        $gradeOrder = [

            'A+',
            'A',
            'A-',
            'B+',
            'B',
            'B-',
            'C+',
            'C',
            'C-',
            'D',
            'F'

        ];



        foreach($gradeOrder as $letter){


            $record = $gradeDistribution
                ->where('grade',$letter)
                ->first();



            $gradeChart['labels'][] = $letter;


            $gradeChart['values'][] = $record

                ? (int)$record->total

                : 0;

        }
        /*
        |--------------------------------------------------------------------------
        | GPA Distribution
        |--------------------------------------------------------------------------
        */


        $gpaRanges = [

            '0.00 - 1.99'=>0,

            '2.00 - 2.99'=>0,

            '3.00 - 3.49'=>0,

            '3.50 - 4.00'=>0

        ];



        foreach($studentList as $student){


            if($student->grades->count()==0){

                continue;

            }


            $gpa = $student->calculateGPA(
                $selectedAcademicYear,
                $selectedSemester
            );



            if($gpa < 2){

                $gpaRanges['0.00 - 1.99']++;

            }

            elseif($gpa < 3){

                $gpaRanges['2.00 - 2.99']++;

            }

            elseif($gpa < 3.5){

                $gpaRanges['3.00 - 3.49']++;

            }

            else{

                $gpaRanges['3.50 - 4.00']++;

            }

        }



        $gpaChart = [

            'labels'=>array_keys($gpaRanges),

            'values'=>array_values($gpaRanges)

        ];
        /*
        |--------------------------------------------------------------------------
        | Approval Statistics
        |--------------------------------------------------------------------------
        */


        $pendingGrades = Grade::where(
                'status',
                'pending'
            )
            ->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->count();



        $approvedGrades = Grade::where(
                'status',
                'approved'
            )
            ->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->count();
   /*
        |--------------------------------------------------------------------------
        | KPI Statistics
        |--------------------------------------------------------------------------
        */


        $averageScore = Grade::where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->avg('score');



        $averageScore = round(
            $averageScore ?? 0,
            2
        );



        $passedGrades = Grade::where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->where(
                'score',
                '>',
                40
            )
            ->count();



        $passRate = $grades > 0

            ? round(
                ($passedGrades/$grades)*100,
                2
            )

            : 0;



        /*
        |--------------------------------------------------------------------------
        | Top Students
        |--------------------------------------------------------------------------
        */


        $topStudents = $studentList
            ->filter(function($student){

                return $student->grades->count()>0;

            })
            ->sortByDesc(function($student)
            use(
                $selectedAcademicYear,
                $selectedSemester
            ){

                return $student->calculateGPA(
                    $selectedAcademicYear,
                    $selectedSemester
                );

            })
            ->take(5)
            ->values();

/*
|--------------------------------------------------------------------------
| Top Courses by Enrollment
|--------------------------------------------------------------------------
*/

$topCourses = Course::withCount([
        'students as enrollment_count' => function ($query) use (
            $selectedAcademicYear,
            $selectedSemester
        ) {
            $query->wherePivot(
                'academic_year',
                $selectedAcademicYear
            )
            ->wherePivot(
                'semester',
                $selectedSemester
            );
        }
    ])
    ->with([
        'grades' => function ($query) use (
            $selectedAcademicYear,
            $selectedSemester
        ) {
            $query->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            );
        }
    ])
    ->get()
    ->map(function ($course) {

        $course->average_score = round(
            $course->grades->avg('score') ?? 0,
            2
        );

        return $course;
    })
    ->sortByDesc('enrollment_count')
    ->take(5)
    ->values();

    /*
|--------------------------------------------------------------------------
| Enrollment Trends
|--------------------------------------------------------------------------
*/

$enrollmentTrends = DB::table('student_course')
    ->select(
        'academic_year',
        'semester',
        DB::raw('COUNT(*) as total')
    )
    ->whereNotNull('academic_year')
    ->whereNotNull('semester')
    ->groupBy(
        'academic_year',
        'semester'
    )
    ->orderBy(
        'academic_year'
    )
    ->orderBy(
        'semester'
    )
    ->get();


$enrollmentTrendLabels = [];

$enrollmentTrendValues = [];


foreach ($enrollmentTrends as $trend) {

    $enrollmentTrendLabels[] =
        $trend->academic_year .
        ' - ' .
        $trend->semester;

    $enrollmentTrendValues[] =
        (int) $trend->total;
}
   /*
        |--------------------------------------------------------------------------
        | Recent Activities
        |--------------------------------------------------------------------------
        */


        $recentActivities = collect();



        foreach($recentStudents as $student){


            $recentActivities->push([

                'icon' => 'bi-person-plus-fill',

                'color' => 'success',

                'title' => 'New Student Registered',

                'description' =>
                    $student->name .
                    ' (' .
                    $student->student_id .
                    ')',

                'time'=>$student->created_at

            ]);

        }




        foreach($recentGrades as $grade){


            $recentActivities->push([

                'icon'=>'bi-award-fill',

                'color'=>'primary',

                'title'=>'Grade Submitted',

                'description'=>
                    $grade->student->name .
                    ' - ' .
                    $grade->course->course_name,

                'time'=>$grade->created_at

            ]);

        }



        $recentActivities = $recentActivities

            ->sortByDesc('time')

            ->take(8)

            ->values();
        /*
        |--------------------------------------------------------------------------
        | Notifications
        |--------------------------------------------------------------------------
        */


        $notifications = [];



        if($pendingGrades > 0){


            $notifications[]=[

                'type'=>'warning',

                'icon'=>'bi-exclamation-triangle-fill',

                'message'=>
                    $pendingGrades .
                    ' grades are waiting for approval.'

            ];

        }



        if($students == 0){


            $notifications[]=[

                'type'=>'info',

                'icon'=>'bi-info-circle-fill',

                'message'=>
                    'No students registered yet.'

            ];

        }

        /*
        |--------------------------------------------------------------------------
        | Academic Calendar Widget
        |--------------------------------------------------------------------------
        */


        $currentAcademicYear = date('Y');


        $currentSemester = $selectedSemester;



        $registrationStatus = 'Open';



        $gradeSubmissionStatus = $pendingGrades > 0

            ? 'Pending Approval'

            : 'Completed';





        /*
        |--------------------------------------------------------------------------
        | Shared Dashboard Data
        |--------------------------------------------------------------------------
        */


        $data = compact(

            'students',

            'teachers',

            'totalCourses',

            'grades',


            'recentStudents',

            'recentGrades',


            'highestGPA',

            'lowestGPA',

            'averageGPA',

            'topStudent',

            'studentCountWithGrades',

            'overviewChart',

            'gradeDistribution',

            'gradeChart',

            'gpaRanges',

            'gpaChart',


            'selectedAcademicYear',

            'selectedSemester',

            'academicYears',

            'semesters',


            'pendingGrades',

            'approvedGrades',


            'averageScore',

            'passRate',

            'passedGrades',


            'topStudents',

            'topCourses',

            'enrollmentTrendLabels',
            'enrollmentTrendValues',

            'recentActivities',

            'notifications',


            'currentAcademicYear',

            'currentSemester',

            'registrationStatus',

            'gradeSubmissionStatus'

        );





        /*
        |--------------------------------------------------------------------------
        | Role Based Dashboard Redirect
        |--------------------------------------------------------------------------
        */


        $user = auth()->user();



        if($user->isAdmin()){


            return view(
                'dashboard.admin',
                $data
            );

        }



        if($user->isRegistrar()){


            return view(
                'dashboard.registrar',
                $data
            );

        }

/*
|--------------------------------------------------------------------------
| TEACHER DASHBOARD
|--------------------------------------------------------------------------
*/

if ($user->isTeacher()) {

    $teacher = $user->teacher;

    /*
    |--------------------------------------------------------------------------
    | Assigned Course Offerings
    |--------------------------------------------------------------------------
    */

    $courseOfferings = $teacher
        ? $teacher->courseOfferings()
            ->with([
                'course',
                'section.department',
                'section.program',
            ])
            ->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->get()
        : collect();


    /*
    |--------------------------------------------------------------------------
    | Assigned Courses
    |--------------------------------------------------------------------------
    */

    $courses = $courseOfferings
        ->pluck('course')
        ->filter()
        ->unique('id')
        ->sortBy('course_name')
        ->values();


    $assignedCourses = $courseOfferings->count();


    /*
    |--------------------------------------------------------------------------
    | Assigned Course IDs
    |--------------------------------------------------------------------------
    */

    $courseIds = $courseOfferings
        ->pluck('course_id')
        ->unique()
        ->values();


    /*
    |--------------------------------------------------------------------------
    | Submitted Grades
    |--------------------------------------------------------------------------
    */

    $submittedGrades = Grade::whereIn(
            'course_id',
            $courseIds
        )
        ->where(
            'academic_year',
            $selectedAcademicYear
        )
        ->where(
            'semester',
            $selectedSemester
        )
        ->count();


    /*
    |--------------------------------------------------------------------------
    | Total Students
    |--------------------------------------------------------------------------
    */

    $totalStudents = Grade::whereIn(
            'course_id',
            $courseIds
        )
        ->where(
            'academic_year',
            $selectedAcademicYear
        )
        ->where(
            'semester',
            $selectedSemester
        )
        ->distinct('student_id')
        ->count('student_id');


    /*
    |--------------------------------------------------------------------------
    | Pending Grades
    |--------------------------------------------------------------------------
    */

    $pendingGrades = Grade::whereIn(
            'course_id',
            $courseIds
        )
        ->where(
            'academic_year',
            $selectedAcademicYear
        )
        ->where(
            'semester',
            $selectedSemester
        )
        ->where(
            'status',
            'pending'
        )
        ->count();


    /*
    |--------------------------------------------------------------------------
    | Approved Grades
    |--------------------------------------------------------------------------
    */

    $approvedGrades = Grade::whereIn(
            'course_id',
            $courseIds
        )
        ->where(
            'academic_year',
            $selectedAcademicYear
        )
        ->where(
            'semester',
            $selectedSemester
        )
        ->where(
            'status',
            'approved'
        )
        ->count();


    /*
    |--------------------------------------------------------------------------
    | Recent Grades
    |--------------------------------------------------------------------------
    */

    $recentGrades = Grade::with([
            'student',
            'course'
        ])
        ->whereIn(
            'course_id',
            $courseIds
        )
        ->where(
            'academic_year',
            $selectedAcademicYear
        )
        ->where(
            'semester',
            $selectedSemester
        )
        ->latest()
        ->take(10)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | TEACHER COURSE OVERVIEW CHART
    | Students Per Course
    |--------------------------------------------------------------------------
    */

    $teacherCourseLabels = [];

    $teacherCourseValues = [];

    foreach ($courses as $course) {

        $teacherCourseLabels[] =
            $course->course_code;


        $courseStudentCount = Grade::where(
                'course_id',
                $course->id
            )
            ->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->distinct('student_id')
            ->count('student_id');


        $teacherCourseValues[] =
            $courseStudentCount;
    }


    /*
    |--------------------------------------------------------------------------
    | TEACHER GRADE DISTRIBUTION CHART
    |--------------------------------------------------------------------------
    */

    $teacherGradeDistribution = Grade::select(
            'grade',
            DB::raw('COUNT(*) as total')
        )
        ->whereIn(
            'course_id',
            $courseIds
        )
        ->where(
            'academic_year',
            $selectedAcademicYear
        )
        ->where(
            'semester',
            $selectedSemester
        )
        ->groupBy('grade')
        ->get()
        ->keyBy('grade');


    /*
    |--------------------------------------------------------------------------
    | Grade Order
    |--------------------------------------------------------------------------
    */

    $teacherGradeOrder = [
        'A+',
        'A',
        'A-',
        'B+',
        'B',
        'B-',
        'C+',
        'C',
        'C-',
        'D',
        'F',
    ];


    /*
    |--------------------------------------------------------------------------
    | Teacher Grade Chart Data
    |--------------------------------------------------------------------------
    */

    $teacherGradeLabels =
        $teacherGradeOrder;

    $teacherGradeValues = [];

    foreach ($teacherGradeOrder as $letter) {

        $teacherGradeValues[] =
            isset($teacherGradeDistribution[$letter])
                ? (int) $teacherGradeDistribution[$letter]->total
                : 0;
    }


    /*
    |--------------------------------------------------------------------------
    | TEACHER DASHBOARD VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'dashboard.teacher',
        array_merge(
            $data,
            [

                'courseOfferings' =>
                    $courseOfferings,

                'courses' =>
                    $courses,

                'assignedCourses' =>
                    $assignedCourses,

                'submittedGrades' =>
                    $submittedGrades,

                'totalStudents' =>
                    $totalStudents,

                'pendingGrades' =>
                    $pendingGrades,

                'approvedGrades' =>
                    $approvedGrades,

                'recentGrades' =>
                    $recentGrades,

                'teacherCourseLabels' =>
                    $teacherCourseLabels,

                'teacherCourseValues' =>
                    $teacherCourseValues,

                'teacherGradeLabels' =>
                    $teacherGradeLabels,

                'teacherGradeValues' =>
                    $teacherGradeValues,

            ]
        )
    );
}


/*
|--------------------------------------------------------------------------
| STUDENT DASHBOARD
|--------------------------------------------------------------------------
*/

if ($user->isStudent()) {

    // Student code kee isa amma jiru asitti itti fufa.


            $student = $user->student;



            $cgpa = 0;

            $currentGPA = 0;

            $totalStudentCourses = 0;

            $totalCredits = 0;

            $semesterSummary = collect();



            if($student){


                $student->load(
                    'grades.course'
                );



                $cgpa =
                    $student->calculateCGPA();



                $currentGPA =
                    $student->calculateGPA(
                        $selectedAcademicYear,
                        $selectedSemester
                    );



                $totalStudentCourses =
                    $student->grades->count();



                $totalCredits =
                    $student->grades->sum(function($grade){


                        return
                        $grade->course->credit_hours ?? 0;
                    });

                        // =====================================================
    // CURRENT SEMESTER GRADES
    // =====================================================
    $currentSemesterGrades =
        $student->grades
            ->where(
                'academic_year',
                $selectedAcademicYear
            )
            ->where(
                'semester',
                $selectedSemester
            )
            ->sortBy('course_id');


// =========================================================
// MY COURSES
// Current Academic Year + Semester
// =========================================================

$myCourses = $student->courses()
    ->wherePivot(
        'academic_year',
        $selectedAcademicYear
    )
    ->wherePivot(
        'semester',
        $selectedSemester
    )
    ->orderBy('course_code')
    ->get();
    // =====================================================
    // RECENT GRADES
    // =====================================================
                $recentGrades = $student->grades
                    ->sortByDesc('created_at')
                    ->take(10);

                $semesterSummary =
                    $student->grades

                    ->groupBy(function($grade){


                        return
                        $grade->academic_year .
                        '-' .
                        $grade->semester;


                    })

                    ->map(function($grades){


                        $credits = 0;

                        $points = 0;



                        foreach($grades as $grade){


                            $credit =
                                $grade->course->credit_hours ?? 0;



                            $credits += $credit;



                            $points +=
                                $grade->grade_point *
                                $credit;


                        }



                        return [


                            'academic_year'=>
                                $grades->first()->academic_year,


                            'semester'=>
                                $grades->first()->semester,


                            'gpa'=>

                            $credits > 0

                            ? round(
                                $points/$credits,
                                2
                            )

                            :0

                        ];



                    })

                    ->values();
// =========================================================
// GPA TREND CHART DATA
// =========================================================

$gpaLabels = $semesterSummary
    ->map(function ($summary) {

        return $summary['academic_year']
            . ' - '
            . $summary['semester'];

    })
    ->values()
    ->toArray();


$gpaValues = $semesterSummary
    ->map(function ($summary) {

        return (float) $summary['gpa'];

    })
    ->values()
    ->toArray();


// =========================================================
// GRADE DISTRIBUTION CHART DATA
// =========================================================

$gradeDistribution = $student->grades
    ->groupBy('grade')
    ->map(function ($grades) {

        return $grades->count();

    });


// =========================================================
// ENSURE ALL REQUIRED VARIABLES EXIST
// =========================================================

$gpaLabels = $gpaLabels ?? [];

$gpaValues = $gpaValues ?? [];

$gradeDistribution =
    $gradeDistribution ?? collect();

  }
// ===============================
// Chart Data
// ===============================

// --------------------------------------------------
// GPA TREND CHART
// --------------------------------------------------

$gpaLabels = $semesterSummary
    ->map(function ($item) {

        return $item['academic_year']
            . ' - '
            . $item['semester'];

    })
    ->values();

$gpaValues = $semesterSummary
    ->map(function ($item) {

        return round((float) $item['gpa'], 2);

    })
    ->values();


// --------------------------------------------------
// GRADE DISTRIBUTION CHART
// --------------------------------------------------

$gradeOrder = [
    'A+',
    'A',
    'A-',
    'B+',
    'B',
    'B-',
    'C+',
    'C',
    'C-',
    'D',
    'F',
];


// Default value = 0
$gradeDistribution = collect();

foreach ($gradeOrder as $letter) {

    $gradeDistribution->put($letter, 0);

}


// Student exists → calculate distribution
if ($student) {

    $studentGradeDistribution = $student->grades
        ->groupBy('grade')
        ->map(function ($grades) {

            return $grades->count();

        });

    foreach ($gradeOrder as $letter) {

        $gradeDistribution->put(
            $letter,
            (int) ($studentGradeDistribution->get($letter) ?? 0)
        );

    }

}
            return view(
                'dashboard.student',
                array_merge(
                    $data,
                    [

                        'student'=>$student,

                        'cgpa'=>$cgpa,

                        'currentGPA'=>$currentGPA,

                        'totalCourses'=>$totalStudentCourses,

                        'totalCredits'=>$totalCredits,

                        'currentSemesterGrades' => $currentSemesterGrades,

                        'myCourses' => $myCourses,

                        'recentGrades'=>$recentGrades,

                        'semesterSummary'=>$semesterSummary,

                        'gpaLabels'=>$gpaLabels,

                        'gpaValues'=>$gpaValues,

                        'gradeDistribution'=>$gradeDistribution,

                    ]
                )
            );

        }



        abort(403);

    }
        /*
    |--------------------------------------------------------------------------
    | Dashboard PDF Export
    |--------------------------------------------------------------------------
    */

    public function exportPDF(Request $request)
    {


        $academicYear =
            $request->academic_year ?? date('Y');


        $semester =
            $request->semester ?? 'Semester II';



        $students = Student::count();


        $teachers = Teacher::count();


        $courses = Course::count();



        $grades = Grade::where(
                'academic_year',
                $academicYear
            )
            ->where(
                'semester',
                $semester
            )
            ->count();



        $averageScore = Grade::where(
                'academic_year',
                $academicYear
            )
            ->where(
                'semester',
                $semester
            )
            ->avg('score');



        $gradeDistribution = Grade::select(

                'grade',

                DB::raw('COUNT(*) as total')

            )

            ->where(
                'academic_year',
                $academicYear
            )

            ->where(
                'semester',
                $semester
            )

            ->groupBy('grade')

            ->get();




        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(

            'dashboard.pdf',

            compact(

                'academicYear',

                'semester',

                'students',

                'teachers',

                'courses',

                'grades',

                'averageScore',

                'gradeDistribution'

            )

        );



        return $pdf->download(
            'RVU_Dashboard_Report.pdf'
        );


    }


}
