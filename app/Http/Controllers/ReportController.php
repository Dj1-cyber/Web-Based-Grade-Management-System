<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Grade;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Student Report
     */
    public function studentReport(Request $request)
    {
        $search = $request->search;

        $students = Student::query()
            ->when($search, function ($query) use ($search) {

                $query->where('student_id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");

            })
            ->orderBy('student_id')
            ->paginate(10)
            ->withQueryString();

        return view('reports.students', compact('students', 'search'));
    }

/**
 * Student Report PDF
 */
public function studentReportPDF()
{
    $students = Student::orderBy('student_id')->get();

    $pdf = Pdf::loadView(
        'reports.students_pdf',
        compact('students')
    );

    return $pdf->stream('student_report.pdf');
}
    /**
     * Teacher Report
     */
    public function teacherReport(Request $request)
    {
        $search = $request->search;

        $teachers = Teacher::query()
            ->when($search, function ($query) use ($search) {

                $query->where('teacher_id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");

            })
            ->orderBy('teacher_id')
            ->paginate(10)
            ->withQueryString();

        return view('reports.teachers', compact('teachers', 'search'));
    }

    /**
     * Teacher Report PDF
     */
    public function teacherReportPDF()
    {
        $teachers = Teacher::orderBy('teacher_id')->get();

        $pdf = Pdf::loadView(
            'reports.teachers_pdf',
            compact('teachers')
        );

        return $pdf->download('teacher_report.pdf');
    }

    /**
     * Course Report
     */
    public function courseReport(Request $request)
    {
        $search = $request->search;

        $courses = Course::query()
            ->when($search, function ($query) use ($search) {

                $query->where('course_code', 'like', "%{$search}%")
                    ->orWhere('course_name', 'like', "%{$search}%");

            })
            ->orderBy('course_code')
            ->paginate(10)
            ->withQueryString();

        return view('reports.courses', compact('courses', 'search'));
    }

    /**
     * Course Report PDF
     */
    public function courseReportPDF()
    {
        $courses = Course::orderBy('course_code')->get();

        $pdf = Pdf::loadView(
            'reports.courses_pdf',
            compact('courses')
        );

        return $pdf->download('course_report.pdf');
    }

/**
 * Grade Report
 */
public function gradeReport(Request $request)
{
    $search = $request->search;

    /*
    |--------------------------------------------------------------------------
    | Grade Query
    |--------------------------------------------------------------------------
    */

    $gradeQuery = Grade::with([
        'student',
        'course'
    ])
    ->when($search, function ($query) use ($search) {

        $query->where(function ($q) use ($search) {

            $q->whereHas('student', function ($studentQuery) use ($search) {

                $studentQuery
                    ->where('student_id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");

            })

            ->orWhereHas('course', function ($courseQuery) use ($search) {

                $courseQuery
                    ->where('course_code', 'like', "%{$search}%")
                    ->orWhere('course_name', 'like', "%{$search}%");

            })

            ->orWhere('academic_year', 'like', "%{$search}%")
            ->orWhere('semester', 'like', "%{$search}%")
            ->orWhere('grade', 'like', "%{$search}%")
            ->orWhere('status', 'like', "%{$search}%");

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Statistics
    |--------------------------------------------------------------------------
    */

    $totalGrades = Grade::count();


    $approvedGrades = Grade::where(
        'status',
        'approved'
    )->count();


    $pendingGrades = Grade::where(
        'status',
        'pending'
    )->count();


    $rejectedGrades = Grade::where(
        'status',
        'rejected'
    )->count();


    $averageScore = round(
        Grade::avg('score') ?? 0,
        2
    );


    /*
    |--------------------------------------------------------------------------
    | Paginated Grades
    |--------------------------------------------------------------------------
    */

    $grades = $gradeQuery
        ->latest()
        ->paginate(10)
        ->withQueryString();


    /*
    |--------------------------------------------------------------------------
    | Return View
    |--------------------------------------------------------------------------
    */

    return view(
        'reports.grades',
        compact(
            'grades',
            'search',
            'totalGrades',
            'approvedGrades',
            'pendingGrades',
            'rejectedGrades',
            'averageScore'
        )
    );
}

    /**
     * Grade Report PDF
     */
    public function gradeReportPDF()
    {
        $grades = Grade::with(['student', 'course'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'reports.grades_pdf',
            compact('grades')
        );

        return $pdf->download('grade_report.pdf');
    }
}