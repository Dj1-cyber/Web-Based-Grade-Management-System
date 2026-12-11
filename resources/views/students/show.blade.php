@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-primary mb-1">

                <i class="bi bi-person-vcard-fill me-2"></i>

                Student Details

            </h2>

            <p class="text-muted mb-0">

                View complete student information and academic details.

            </p>

        </div>


        <div class="d-flex gap-2 flex-wrap">

            {{-- Back button for Admin / Registrar --}}

            @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

                <a href="{{ route('students.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>

                    Back to Students

                </a>

            @else

                <a href="{{ route('dashboard') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>

                    Back to Dashboard

                </a>

            @endif


            {{-- Edit Student --}}

            @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

                <a href="{{ route('students.edit', $student->id) }}"
                   class="btn btn-primary">

                    <i class="bi bi-pencil-square me-1"></i>

                    Edit Student

                </a>

            @endif

        </div>

    </div>



    {{-- =========================================================
         STUDENT BASIC INFORMATION
    ========================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex align-items-center">

                <div
                    class="bg-primary bg-opacity-10
                           text-primary rounded-circle
                           d-flex align-items-center
                           justify-content-center me-3"
                    style="width:50px;height:50px;">

                    <i class="bi bi-person-fill fs-4"></i>

                </div>

                <div>

                    <h5 class="fw-bold mb-1">

                        Personal Information

                    </h5>

                    <small class="text-muted">

                        Basic information of the student.

                    </small>

                </div>

            </div>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">

                {{-- STUDENT ID --}}

                <div class="col-md-6 col-lg-3">

                    <label class="text-muted small fw-semibold">

                        Student ID

                    </label>

                    <div class="fw-bold">

                        {{ $student->student_id }}

                    </div>

                </div>


                {{-- NAME --}}

                <div class="col-md-6 col-lg-3">

                    <label class="text-muted small fw-semibold">

                        Full Name

                    </label>

                    <div class="fw-bold">

                        {{ $student->name }}

                    </div>

                </div>


                {{-- EMAIL --}}

                <div class="col-md-6 col-lg-3">

                    <label class="text-muted small fw-semibold">

                        Email Address

                    </label>

                    <div>

                        {{ $student->email }}

                    </div>

                </div>


                {{-- PHONE --}}

                <div class="col-md-6 col-lg-3">

                    <label class="text-muted small fw-semibold">

                        Phone Number

                    </label>

                    <div>

                        {{ $student->phone ?? 'Not Provided' }}

                    </div>

                </div>


                {{-- STATUS --}}

                <div class="col-md-6 col-lg-3">

                    <label class="text-muted small fw-semibold">

                        Student Status

                    </label>

                    <div>

                        @if($student->status === 'Active')

                            <span class="badge bg-success">

                                Active

                            </span>

                        @elseif($student->status === 'Inactive')

                            <span class="badge bg-secondary">

                                Inactive

                            </span>

                        @elseif($student->status === 'Graduated')

                            <span class="badge bg-primary">

                                Graduated

                            </span>

                        @elseif($student->status === 'Suspended')

                            <span class="badge bg-warning text-dark">

                                Suspended

                            </span>

                        @elseif($student->status === 'Withdrawn')

                            <span class="badge bg-danger">

                                Withdrawn

                            </span>

                        @else

                            <span class="badge bg-secondary">

                                {{ $student->status ?? 'Not Assigned' }}

                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         ACADEMIC INFORMATION
    ========================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex align-items-center">

                <div
                    class="bg-success bg-opacity-10
                           text-success rounded-circle
                           d-flex align-items-center
                           justify-content-center me-3"
                    style="width:50px;height:50px;">

                    <i class="bi bi-mortarboard-fill fs-4"></i>

                </div>

                <div>

                    <h5 class="fw-bold mb-1">

                        Academic Information

                    </h5>

                    <small class="text-muted">

                        Department and academic program information.

                    </small>

                </div>

            </div>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">

                {{-- DEPARTMENT --}}

                <div class="col-md-6 col-lg-4">

                    <label class="text-muted small fw-semibold">

                        Department

                    </label>

                    <div class="fw-semibold">

                        {{ $student->department?->name ?? 'Not Assigned' }}

                        @if($student->department?->code)

                            <span class="text-muted">

                                ({{ $student->department->code }})

                            </span>

                        @endif

                    </div>

                </div>


                {{-- ACADEMIC PROGRAM --}}

                <div class="col-md-6 col-lg-4">

                    <label class="text-muted small fw-semibold">

                        Academic Program

                    </label>

                    <div class="fw-semibold">

                        {{ $student->program?->name ?? 'Not Assigned' }}

                        @if($student->program?->code)

                            <span class="text-muted">

                                ({{ $student->program->code }})

                            </span>

                        @endif

                    </div>

                </div>


                {{-- PROGRAM LEVEL --}}

                <div class="col-md-6 col-lg-4">

                    <label class="text-muted small fw-semibold">

                        Program Level

                    </label>

                    <div>

                        {{ $student->program?->program_level
                            ?? $student->program_level
                            ?? 'Not Assigned' }}

                    </div>

                </div>


                {{-- STUDY MODE --}}

                <div class="col-md-6 col-lg-4">

                    <label class="text-muted small fw-semibold">

                        Study Mode

                    </label>

                    <div>

                        {{ $student->program?->study_mode
                            ?? $student->study_mode
                            ?? 'Not Assigned' }}

                    </div>

                </div>


                {{-- DURATION --}}

                <div class="col-md-6 col-lg-4">

                    <label class="text-muted small fw-semibold">

                        Duration

                    </label>

                    <div>

                        @if($student->program?->duration_years !== null)

                            {{ $student->program->duration_years }}

                            {{ $student->program->duration_years == 1
                                ? 'Year'
                                : 'Years' }}

                        @else

                            Not Assigned

                        @endif

                    </div>

                </div>


                {{-- TOTAL SEMESTERS --}}

                <div class="col-md-6 col-lg-4">

                    <label class="text-muted small fw-semibold">

                        Total Semesters

                    </label>

                    <div>

                        {{ $student->program?->total_semesters
                            ?? 'Not Assigned' }}

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         ACADEMIC SUMMARY
    ========================================================== --}}

    <div class="row g-4 mb-4">

        {{-- GPA --}}

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted fw-semibold">

                                GPA

                            </small>

                            <h3 class="fw-bold text-info mb-0 mt-2">

                                {{ number_format($gpa, 2) }}

                            </h3>

                        </div>

                        <div
                            class="bg-info bg-opacity-10
                                   text-info rounded-circle
                                   d-flex align-items-center
                                   justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="bi bi-bar-chart-fill fs-5"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- CGPA --}}

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted fw-semibold">

                                CGPA

                            </small>

                            <h3 class="fw-bold text-success mb-0 mt-2">

                                {{ number_format($cgpa, 2) }}

                            </h3>

                        </div>

                        <div
                            class="bg-success bg-opacity-10
                                   text-success rounded-circle
                                   d-flex align-items-center
                                   justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="bi bi-graph-up-arrow fs-5"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- TOTAL COURSES --}}

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted fw-semibold">

                                Total Courses

                            </small>

                            <h3 class="fw-bold text-primary mb-0 mt-2">

                                {{ $totalCourses }}

                            </h3>

                        </div>

                        <div
                            class="bg-primary bg-opacity-10
                                   text-primary rounded-circle
                                   d-flex align-items-center
                                   justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="bi bi-book-fill fs-5"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- TOTAL CREDITS --}}

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted fw-semibold">

                                Total Credits

                            </small>

                            <h3 class="fw-bold text-warning mb-0 mt-2">

                                {{ $totalCredits }}

                            </h3>

                        </div>

                        <div
                            class="bg-warning bg-opacity-10
                                   text-warning rounded-circle
                                   d-flex align-items-center
                                   justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="bi bi-award-fill fs-5"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         ENROLLED COURSES
    ========================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>

                    <h5 class="fw-bold mb-1">

                        <i class="bi bi-journal-bookmark-fill me-2"></i>

                        Enrolled Courses

                    </h5>

                    <small class="text-muted">

                        Courses currently associated with this student.

                    </small>

                </div>


                <span class="badge bg-primary">

                    {{ $totalCourses }} Courses

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            @if($courses->isNotEmpty())

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-dark">

                        <tr>

                            <th>#</th>

                            <th>Course Code</th>

                            <th>Course Name</th>

                            <th>Credit Hours</th>

                            <th>Academic Year</th>

                            <th>Semester</th>

                        </tr>

                        </thead>


                        <tbody>

                        @foreach($courses as $index => $course)

                            <tr>

                                <td>

                                    {{ $index + 1 }}

                                </td>


                                <td class="fw-semibold">

                                    {{ $course->course_code }}

                                </td>


                                <td>

                                    {{ $course->course_name }}

                                </td>


                                <td>

                                    {{ $course->credit_hours }}

                                </td>


                                <td>

                                    {{ $course->pivot->academic_year ?? '-' }}

                                </td>


                                <td>

                                    {{ $course->pivot->semester ?? '-' }}

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5 px-3">

                    <i class="bi bi-journal-x fs-1 text-muted"></i>

                    <h6 class="fw-semibold mt-3">

                        No Courses Enrolled

                    </h6>

                    <p class="text-muted mb-0">

                        This student has not been enrolled in any courses yet.

                    </p>

                </div>

            @endif

        </div>

    </div>



    {{-- =========================================================
         ACTIONS
    ========================================================== --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="d-flex justify-content-end gap-2 flex-wrap">

                {{-- Back --}}

                @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

                    <a href="{{ route('students.index') }}"
                       class="btn btn-light border">

                        <i class="bi bi-arrow-left me-1"></i>

                        Back to Students

                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-light border">

                        <i class="bi bi-arrow-left me-1"></i>

                        Back to Dashboard

                    </a>

                @endif


                {{-- GPA --}}

                <a href="{{ route('students.gpa', $student->id) }}"
                   class="btn btn-info">

                    <i class="bi bi-bar-chart-fill me-1"></i>

                    View GPA

                </a>


                {{-- CGPA --}}

                <a href="{{ route('students.cgpa', $student->id) }}"
                   class="btn btn-success">

                    <i class="bi bi-graph-up-arrow me-1"></i>

                    View CGPA

                </a>


                {{-- Transcript --}}

                <a href="{{ route('students.transcript', $student->id) }}"
                   class="btn btn-warning">

                    <i class="bi bi-file-earmark-text-fill me-1"></i>

                    View Transcript

                </a>


                {{-- Edit --}}

                @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

                    <a href="{{ route('students.edit', $student->id) }}"
                       class="btn btn-primary">

                        <i class="bi bi-pencil-square me-1"></i>

                        Edit Student

                    </a>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection