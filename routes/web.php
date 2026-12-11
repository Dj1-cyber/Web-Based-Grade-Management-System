<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TeacherAssignmentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\CourseOfferingController;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get(
        '/dashboard/pdf',
        [DashboardController::class, 'exportPDF']
    )->name('dashboard.pdf');


    /*
    |--------------------------------------------------------------------------
    | Student Management - Index
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::get(
            '/students',
            [StudentController::class, 'index']
        )->name('students.index');

    });


    /*
    |--------------------------------------------------------------------------
    | Student Course Enrollment
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::get(
            '/students/{student}/courses',
            [StudentController::class, 'courses']
        )->name('students.courses');

        Route::put(
            '/students/{student}/courses',
            [StudentController::class, 'updateCourses']
        )->name('students.courses.update');

        Route::get(
            '/course-enrollment',
            [StudentController::class, 'enrollment']
        )->name('students.enrollment');

    });


    /*
    |--------------------------------------------------------------------------
    | Student My Courses
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:student')->group(function () {

        Route::get(
            '/my-courses',
            [StudentController::class, 'myCourses']
        )->name('students.my-courses');

    });


    /*
    |--------------------------------------------------------------------------
    | Student Create / Store / Edit / Update
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::get(
            '/students/create',
            [StudentController::class, 'create']
        )->name('students.create');

        Route::post(
            '/students',
            [StudentController::class, 'store']
        )->name('students.store');

        Route::get(
            '/students/{student}/edit',
            [StudentController::class, 'edit']
        )->name('students.edit');

        Route::put(
            '/students/{student}',
            [StudentController::class, 'update']
        )->name('students.update');

    });


    /*
    |--------------------------------------------------------------------------
    | Student Delete
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::delete(
            '/students/{student}',
            [StudentController::class, 'destroy']
        )->name('students.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | Department Management
    |--------------------------------------------------------------------------
    |
    | Admin and Registrar can manage departments and programs.
    |
    */

    Route::middleware('role:admin,registrar')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Departments
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'departments',
            DepartmentController::class
        )->except([
            'show',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Department Programs
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/departments/{department}/programs',
            [ProgramController::class, 'index']
        )->name('departments.programs');


        /*
        |--------------------------------------------------------------------------
        | Department Programs JSON
        |--------------------------------------------------------------------------
        |
        | Used by Student Add/Edit:
        |
        | Department -> Academic Program
        |
        */

        Route::get(
            '/departments/{department}/programs/data',
            [StudentController::class, 'getProgramsByDepartment']
        )->name('departments.programs.data');


        /*
        |--------------------------------------------------------------------------
        | Create Program
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/departments/{department}/programs/create',
            [ProgramController::class, 'create']
        )->name('departments.programs.create');


        /*
        |--------------------------------------------------------------------------
        | Store Program
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/departments/{department}/programs',
            [ProgramController::class, 'store']
        )->name('departments.programs.store');


        /*
        |--------------------------------------------------------------------------
        | Edit Program
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/departments/{department}/programs/{program}/edit',
            [ProgramController::class, 'edit']
        )->name('departments.programs.edit');


        /*
        |--------------------------------------------------------------------------
        | Update Program
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/departments/{department}/programs/{program}',
            [ProgramController::class, 'update']
        )->name('departments.programs.update');


        /*
        |--------------------------------------------------------------------------
        | Delete Program
        |--------------------------------------------------------------------------
        */

        Route::delete(
            '/departments/{department}/programs/{program}',
            [ProgramController::class, 'destroy']
        )->name('departments.programs.destroy');

    });

        /*
    |--------------------------------------------------------------------------
    | Section Management
    |--------------------------------------------------------------------------
    |
    | Admin and Registrar can manage sections.
    |
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::resource(
            'sections',
            SectionController::class
        )->except([
            'show',
        ]);

    });


    /*
    |--------------------------------------------------------------------------
    | Teacher Assignment
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get(
            '/teacher-assignment',
            [TeacherAssignmentController::class, 'index']
        )->name('teacher.assignment.index');

        Route::post(
            '/teacher-assignment',
            [TeacherAssignmentController::class, 'store']
        )->name('teacher.assignment.store');

    });


    /*
    |--------------------------------------------------------------------------
    | Student Profile / Details
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar,student')->group(function () {

        Route::get(
            '/students/{student}',
            [StudentController::class, 'show']
        )->name('students.show');

    });


    /*
    |--------------------------------------------------------------------------
    | GPA / CGPA / Transcript
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar,student')->group(function () {

        Route::get(
            '/students/{student}/gpa',
            [StudentController::class, 'gpa']
        )->name('students.gpa');

        Route::get(
            '/students/{student}/gpa/pdf',
            [StudentController::class, 'gpaPDF']
        )->name('students.gpa.pdf');

        Route::get(
            '/students/{student}/cgpa',
            [StudentController::class, 'cgpa']
        )->name('students.cgpa');

        Route::get(
            '/students/{student}/cgpa/pdf',
            [StudentController::class, 'cgpaPDF']
        )->name('students.cgpa.pdf');

        Route::get(
            '/students/{student}/transcript',
            [StudentController::class, 'transcript']
        )->name('students.transcript');

        Route::get(
            '/students/{student}/transcript/pdf',
            [StudentController::class, 'transcriptPDF']
        )->name('students.transcript.pdf');

        Route::get(
            '/students/{student}/report/pdf',
            [StudentController::class, 'studentReportPDF']
        )->name('students.report.pdf');

    });


/*
|--------------------------------------------------------------------------
| Teacher Management
|--------------------------------------------------------------------------
|
| Admin and Registrar can manage teachers.
|
*/

Route::middleware('role:admin,registrar')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Teacher List
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/teachers',
        [TeacherController::class, 'index']
    )->name('teachers.index');

        /*
    |--------------------------------------------------------------------------
    | View Teacher Course Offerings
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/teachers/{teacher}/courses',
        [TeacherController::class, 'courses']
    )->name('teachers.courses');


    /*
    |--------------------------------------------------------------------------
    | Teacher Create / Store / Show / Edit / Update / Delete
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'teachers',
        TeacherController::class
    )->except([
        'index',
    ]);


    /*
    |--------------------------------------------------------------------------
    | Teacher Password Reset
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/teachers/{teacher}/reset-password',
        [TeacherController::class, 'resetPassword']
    )->name('teachers.reset-password');

});


    /*
    |--------------------------------------------------------------------------
    | Course Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar,teacher')->group(function () {

        Route::get(
            '/courses',
            [CourseController::class, 'index']
        )->name('courses.index');

        Route::get(
            '/courses/{course}/students',
            [CourseController::class, 'students']
        )->name('courses.students');

        Route::get(
        '/courses/{course}/view-offering',
        [CourseController::class, 'viewOffering']
    )->name('courses.view-offering');

    });


    Route::middleware('role:admin,registrar')->group(function () {

        Route::resource(
            'courses',
            CourseController::class
        )->except([
            'index',
            'destroy',
        ]);

    });


    Route::middleware('role:admin')->group(function () {

        Route::delete(
            '/courses/{course}',
            [CourseController::class, 'destroy']
        )->name('courses.destroy');

    });
        /*
/*
|--------------------------------------------------------------------------
| Course Offering Management
|--------------------------------------------------------------------------
|
| Admin and Registrar can manage course offerings.
|
*/

Route::middleware('role:admin,registrar')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Get Programs by Department
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/course-offerings/departments/{department}/programs',
        [CourseOfferingController::class, 'getProgramsByDepartment']
    )->name('course-offerings.programs.data');

    Route::get(
    '/programs/{program}/sections',
    [StudentController::class, 'getSectionsByProgram']
)->name('students.sections');


    /*
    |--------------------------------------------------------------------------
    | Get Sections by Program
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/course-offerings/programs/{program}/sections',
        [CourseOfferingController::class, 'getSectionsByProgram']
    )->name('course-offerings.sections.data');
    

        /*
    |--------------------------------------------------------------------------
    | Get Teachers By Course
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/course-offerings/courses/{course}/teachers',
        [CourseOfferingController::class, 'getTeachersByCourse']
    )->name('course-offerings.teachers.data');

    /*
    |--------------------------------------------------------------------------
    | Course Offering CRUD
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'course-offerings',
        CourseOfferingController::class
    )->except([
        'show',
    ]);

});


    /*
    |--------------------------------------------------------------------------
    | Grade Approval
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::get(
            '/grades/pending',
            [GradeController::class, 'pending']
        )->name('grades.pending');

        Route::patch(
            '/grades/{grade}/approve',
            [GradeController::class, 'approve']
        )->name('grades.approve');

        Route::patch(
            '/grades/{grade}/reject',
            [GradeController::class, 'reject']
        )->name('grades.reject');

    });


    /*
    |--------------------------------------------------------------------------
    | Grade Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar,teacher')->group(function () {

        Route::get(
            '/grades',
            [GradeController::class, 'index']
        )->name('grades.index');

        Route::get(
            '/students/{student}/grades',
            [GradeController::class, 'studentGrades']
        )->name('grades.student');

        Route::get(
            '/grades/students/{course}',
            [GradeController::class, 'getStudentsByCourse']
        )->name('grades.students.by.course');

    });


    /*
    |--------------------------------------------------------------------------
    | Grade Create / Store / Edit / Update
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,teacher')->group(function () {

        Route::resource(
            'grades',
            GradeController::class
        )->except([
            'index',
            'show',
            'destroy',
        ]);

    });


    /*
    |--------------------------------------------------------------------------
    | Grade Delete
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::delete(
            '/grades/{grade}',
            [GradeController::class, 'destroy']
        )->name('grades.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,registrar')->group(function () {

        Route::get(
            '/reports/students',
            [ReportController::class, 'studentReport']
        )->name('reports.students');

        Route::get(
            '/reports/students/pdf',
            [ReportController::class, 'studentReportPDF']
        )->name('reports.students.pdf');

        Route::get(
            '/reports/teachers',
            [ReportController::class, 'teacherReport']
        )->name('reports.teachers');

        Route::get(
            '/reports/teachers/pdf',
            [ReportController::class, 'teacherReportPDF']
        )->name('reports.teachers.pdf');

        Route::get(
            '/reports/courses',
            [ReportController::class, 'courseReport']
        )->name('reports.courses');

        Route::get(
            '/reports/courses/pdf',
            [ReportController::class, 'courseReportPDF']
        )->name('reports.courses.pdf');

        Route::get(
            '/reports/grades',
            [ReportController::class, 'gradeReport']
        )->name('reports.grades');

        Route::get(
            '/reports/grades/pdf',
            [ReportController::class, 'gradeReportPDF']
        )->name('reports.grades.pdf');

    });


    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'index']
    )->name('profile.index');

    Route::get(
        '/profile/edit',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::put(
        '/profile/update',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::get(
        '/profile/change-password',
        [ProfileController::class, 'changePasswordForm']
    )->name('profile.password.form');

    Route::put(
        '/profile/change-password',
        [ProfileController::class, 'changePassword']
    )->name('profile.password.update');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';