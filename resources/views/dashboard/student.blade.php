@extends('layouts.app')

@section('content')
<style>

/* =========================================================
   STUDENT DASHBOARD - PROFESSIONAL UI POLISH
========================================================= */

/* ---------------------------------------------------------
   DASHBOARD GENERAL
--------------------------------------------------------- */

.student-dashboard {

    padding-bottom: 30px;

}


/* ---------------------------------------------------------
   ALL DASHBOARD CARDS
--------------------------------------------------------- */

.student-dashboard .card {

    border: 0;

    border-radius: 18px;

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;

}


/* ---------------------------------------------------------
   CARD HOVER
--------------------------------------------------------- */

.student-dashboard .card:hover {

    transform: translateY(-3px);

    box-shadow:
        0 12px 28px rgba(0, 0, 0, 0.08) !important;

}


/* ---------------------------------------------------------
   CARD HEADER
--------------------------------------------------------- */

.student-dashboard .card-header {

    border-top-left-radius: 18px !important;

    border-top-right-radius: 18px !important;

}


/* ---------------------------------------------------------
   TABLE WRAPPER
--------------------------------------------------------- */

.student-dashboard .table-responsive {

    border-radius: 14px;

}


/* ---------------------------------------------------------
   TABLE
--------------------------------------------------------- */

.student-dashboard table {

    margin-bottom: 0;

}


/* ---------------------------------------------------------
   TABLE HEADER
--------------------------------------------------------- */

.student-dashboard table thead th {

    font-size: 12px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 0.5px;

    color: #495057;

    white-space: nowrap;

    border-bottom-width: 1px;

}


/* ---------------------------------------------------------
   TABLE BODY
--------------------------------------------------------- */

.student-dashboard table tbody td {

    vertical-align: middle;

}


/* ---------------------------------------------------------
   TABLE ROW HOVER
--------------------------------------------------------- */

.student-dashboard table tbody tr {

    transition:
        background-color 0.2s ease,
        transform 0.2s ease;

}


.student-dashboard table tbody tr:hover {

    background-color: rgba(13, 110, 253, 0.045);

}


/* ---------------------------------------------------------
   GRADE BADGES
--------------------------------------------------------- */

.student-dashboard .badge {

    font-weight: 600;

    letter-spacing: 0.2px;

}


/* ---------------------------------------------------------
   CHART CARD
--------------------------------------------------------- */

.student-dashboard .chart-card {

    overflow: hidden;

}


/* ---------------------------------------------------------
   CHART CONTAINER
--------------------------------------------------------- */

.student-dashboard .chart-container {

    position: relative;

    width: 100%;

    height: 350px;

}


/* ---------------------------------------------------------
   CANVAS
--------------------------------------------------------- */

.student-dashboard canvas {

    max-width: 100%;

}


/* ---------------------------------------------------------
   QUICK NAVIGATION BUTTONS
--------------------------------------------------------- */

.student-dashboard .quick-nav-btn {

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;

}


.student-dashboard .quick-nav-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 8px 18px rgba(0, 0, 0, 0.10);

}


/* ---------------------------------------------------------
   SUMMARY CARDS
--------------------------------------------------------- */

.student-dashboard .summary-card {

    border-radius: 18px;

    overflow: hidden;

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;

}


.student-dashboard .summary-card:hover {

    transform: translateY(-4px);

    box-shadow:
        0 12px 24px rgba(0, 0, 0, 0.12);

}


/* ---------------------------------------------------------
   ICON BOX
--------------------------------------------------------- */

.student-dashboard .icon-box {

    flex-shrink: 0;

}


/* ---------------------------------------------------------
   SECTION SPACING
--------------------------------------------------------- */

.student-dashboard .dashboard-section {

    margin-bottom: 24px;

}


/* ---------------------------------------------------------
   MOBILE TABLE
--------------------------------------------------------- */

@media (max-width: 768px) {

    .student-dashboard {

        padding-left: 10px;

        padding-right: 10px;

    }


    .student-dashboard .chart-container {

        height: 300px;

    }


    .student-dashboard table {

        min-width: 650px;

    }


    .student-dashboard .table-responsive {

        overflow-x: auto;

        -webkit-overflow-scrolling: touch;

    }

}


/* ---------------------------------------------------------
   SMALL MOBILE
--------------------------------------------------------- */

@media (max-width: 576px) {

    .student-dashboard .chart-container {

        height: 270px;

    }


    .student-dashboard .card {

        border-radius: 14px;

    }


    .student-dashboard .card-header {

        padding: 16px !important;

    }


    .student-dashboard .card-body {

        padding: 16px !important;

    }

}

</style>

<div class="container-fluid student-dashboard">

    {{-- ===========================
        PAGE HEADER
    ============================ --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-primary">

                Student Dashboard

            </h2>

            <small class="text-muted">

                Welcome,
                {{ auth()->user()->name }}

            </small>

        </div>

        <div>

            <span class="badge bg-primary fs-6">

                Student Portal

            </span>

        </div>

    </div>


    {{-- ===========================
        STUDENT SUMMARY
    ============================ --}}

    <div class="row">

        <!-- Current CGPA -->

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card shadow border-0 bg-primary text-white h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">

                        Current CGPA

                    </h6>

                    <h2 class="fw-bold">

                        {{ number_format($cgpa,2) }}

                    </h2>

                    <small>

                        Overall Performance

                    </small>

                </div>

            </div>

        </div>

        <!-- Semester GPA -->

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card shadow border-0 bg-success text-white h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">

                        Current GPA

                    </h6>

                    <h2 class="fw-bold">

                        {{ number_format($currentGPA,2) }}

                    </h2>

                    <small>

                        Current Semester

                    </small>

                </div>

            </div>

        </div>

        <!-- Courses -->

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card shadow border-0 bg-warning text-dark h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">

                        Courses

                    </h6>

                    <h2 class="fw-bold">

                        {{ $totalCourses }}

                    </h2>

                    <small>

                        Registered Courses

                    </small>

                </div>

            </div>

        </div>

        <!-- Credits -->

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card shadow border-0 bg-info text-white h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">

                        Credits

                    </h6>

                    <h2 class="fw-bold">

                        {{ $totalCredits }}

                    </h2>

                    <small>

                        Completed Credits

                    </small>

                </div>

            </div>

        </div>

    </div>


    {{-- ===========================
        STUDENT PROFILE
    ============================ --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                Student Information

            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <table class="table">

                        <tr>

                            <th width="170">

                                Student ID

                            </th>

                            <td>

                                {{ $student->student_id }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Full Name

                            </th>

                            <td>

                                {{ $student->name }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Email

                            </th>

                            <td>

                                {{ $student->email }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Phone

                            </th>

                            <td>

                                {{ $student->phone }}

                            </td>

                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <div class="alert alert-primary">

                        <h5>

                            Academic Status

                        </h5>

                        <ul class="mb-0">

                            <li>

                                Current CGPA :
                                {{ number_format($cgpa,2) }}

                            </li>

                            <li>

                                Registered Courses :
                                {{ $totalCourses }}

                            </li>

                            <li>

                                Total Credits :
                                {{ $totalCredits }}

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>
        {{-- ===========================
        QUICK NAVIGATION
    ============================ --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                Quick Navigation

            </h5>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-lg-3 col-md-6">

                    <a href="{{ route('students.gpa', $student->id) }}"
                       class="btn btn-primary w-100 py-3">

                        📈 View GPA

                    </a>

                </div>

                <div class="col-lg-3 col-md-6">

                    <a href="{{ route('students.cgpa', $student->id) }}"
                       class="btn btn-success w-100 py-3">

                        🎓 View CGPA

                    </a>

                </div>

                <div class="col-lg-3 col-md-6">

                    <a href="{{ route('students.transcript', $student->id) }}"
                       class="btn btn-warning text-dark w-100 py-3">

                        📄 Transcript

                    </a>

                </div>

                <div class="col-lg-3 col-md-6">

                    <a href="{{ route('students.transcript.pdf', $student->id) }}"
                       class="btn btn-danger w-100 py-3">

                        ⬇ Download PDF

                    </a>

                </div>

            </div>

        </div>

    </div>

<div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

{{-- ===========================
    RECENT RESULTS + SEMESTER SUMMARY
============================ --}}

<div class="row g-4  mb-4">

    {{-- ===========================
        RECENT RESULTS
    ============================ --}}

    <div class="col-xl-6 col-lg-6">

        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

            {{-- ===========================
                CARD HEADER
            ============================ --}}

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">

                    {{-- Header Left --}}
                    <div class="d-flex align-items-center">

                        <div class="rounded-4 bg-primary bg-opacity-10
                                    text-primary d-flex align-items-center
                                    justify-content-center me-3 flex-shrink-0"
                             style="width:50px;height:50px;">

                            <i class="bi bi-journal-check fs-4"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold text-dark mb-1">
                                Recent Results
                            </h5>

                            <small class="text-muted">
                                Your latest academic performance
                            </small>

                        </div>

                    </div>


                    {{-- Result Count --}}
                    <div>

                        <span class="badge rounded-pill
                                     bg-primary bg-opacity-10
                                     text-primary
                                     px-3 py-2 fw-semibold">

                            <i class="bi bi-list-check me-1"></i>

                            {{ $recentGrades->count() }}

                            {{ $recentGrades->count() === 1 ? 'Result' : 'Results' }}

                        </span>

                    </div>

                </div>

            </div>


            {{-- ===========================
                CARD BODY
            ============================ --}}

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        {{-- ===========================
                            TABLE HEADER
                        ============================ --}}

                        <thead class="bg-light">

                        <tr>

                            <th class="border-0 px-4 py-3 text-muted
                                       small text-uppercase fw-semibold">

                                Course

                            </th>

                            <th class="border-0 py-3 text-muted
                                       small text-uppercase fw-semibold text-center">

                                Credit

                            </th>

                            <th class="border-0 py-3 text-muted
                                       small text-uppercase fw-semibold text-center">

                                Score

                            </th>

                            <th class="border-0 pe-4 py-3 text-muted
                                       small text-uppercase fw-semibold text-center">

                                Grade

                            </th>

                        </tr>

                        </thead>


                        {{-- ===========================
                            TABLE BODY
                        ============================ --}}

                        <tbody>

                        @forelse($recentGrades as $grade)

                            @php

                                $badge = match($grade->grade) {

                                    'A+', 'A' => 'success',

                                    'A-' => 'primary',

                                    'B+', 'B', 'B-' => 'info',

                                    'C+', 'C', 'C-' => 'warning',

                                    'D' => 'secondary',

                                    default => 'danger'

                                };

                            @endphp


                            {{-- ===========================
                                RESULT ROW
                            ============================ --}}

                            <tr>

                                {{-- Course --}}
                                <td class="px-4 py-3">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-3
                                                    bg-primary bg-opacity-10
                                                    text-primary
                                                    d-flex align-items-center
                                                    justify-content-center
                                                    me-3 flex-shrink-0"
                                             style="width:42px;height:42px;">

                                            <i class="bi bi-book fs-5"></i>

                                        </div>


                                        <div class="min-w-0">

                                            <div class="fw-semibold text-dark text-truncate"
                                                 style="max-width:180px;">

                                                {{ $grade->course->course_name ?? 'Unknown Course' }}

                                            </div>


                                            @if(!empty($grade->course->course_code))

                                                <small class="text-muted">

                                                    <i class="bi bi-hash me-1"></i>

                                                    {{ $grade->course->course_code }}

                                                </small>

                                            @else

                                                <small class="text-muted">
                                                    Course code unavailable
                                                </small>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Credit --}}
                                <td class="text-center">

                                    @if(isset($grade->course->credit_hours))

                                        <span class="fw-semibold text-dark">

                                            {{ $grade->course->credit_hours }}

                                        </span>

                                        <small class="text-muted">
                                            cr
                                        </small>

                                    @else

                                        <span class="text-muted">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Score --}}
                                <td class="text-center">

                                    @if(is_numeric($grade->score))

                                        <div class="fw-bold text-dark">

                                            {{ rtrim(rtrim(number_format((float) $grade->score, 2), '0'), '.') }}

                                        </div>

                                        <small class="text-muted">
                                            / 100
                                        </small>

                                    @else

                                        <span class="text-muted">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Grade --}}
                                <td class="text-center pe-4">

                                    @if(!empty($grade->grade))

                                        <span class="badge rounded-pill
                                                     bg-{{ $badge }}
                                                     px-3 py-2 fw-semibold">

                                            {{ $grade->grade }}

                                        </span>

                                    @else

                                        <span class="badge rounded-pill
                                                     bg-secondary
                                                     px-3 py-2">

                                            N/A

                                        </span>

                                    @endif

                                </td>

                            </tr>


                        @empty

                            {{-- Empty State --}}
                            <tr>

                                <td colspan="4" class="py-5 text-center">

                                    <div class="d-flex flex-column
                                                align-items-center
                                                justify-content-center">

                                        <div class="rounded-circle
                                                    bg-primary bg-opacity-10
                                                    text-primary
                                                    d-flex align-items-center
                                                    justify-content-center mb-3"
                                             style="width:70px;height:70px;">

                                            <i class="bi bi-journal-x fs-3"></i>

                                        </div>


                                        <h6 class="fw-bold text-dark mb-1">

                                            No Recent Results

                                        </h6>


                                        <p class="text-muted small mb-0">

                                            Your latest academic results will appear here.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    {{-- ===========================
        SEMESTER SUMMARY
    ============================ --}}

    <div class="col-xl-6 col-lg-6">

        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

            {{-- ===========================
                CARD HEADER
            ============================ --}}

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex align-items-center">

                    <div class="rounded-4 bg-info bg-opacity-10
                                text-info d-flex align-items-center
                                justify-content-center me-3 flex-shrink-0"
                         style="width:50px;height:50px;">

                        <i class="bi bi-bar-chart-line fs-4"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold text-dark mb-1">
                            Semester Summary
                        </h5>

                        <small class="text-muted">
                            GPA performance by semester
                        </small>

                    </div>

                </div>

            </div>


            {{-- ===========================
                CARD BODY
            ============================ --}}

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        {{-- ===========================
                            TABLE HEADER
                        ============================ --}}

                        <thead class="bg-light">

                        <tr>

                            <th class="border-0 px-4 py-3 text-muted
                                       small text-uppercase fw-semibold">

                                Year

                            </th>

                            <th class="border-0 py-3 text-muted
                                       small text-uppercase fw-semibold">

                                Semester

                            </th>

                            <th class="border-0 pe-4 py-3 text-muted
                                       small text-uppercase fw-semibold text-center">

                                GPA

                            </th>

                        </tr>

                        </thead>


                        {{-- ===========================
                            TABLE BODY
                        ============================ --}}

                        <tbody>

                        @forelse($semesterSummary as $item)

                            <tr>

                                {{-- Academic Year --}}
                                <td class="px-4 py-3">

                                    <span class="fw-semibold text-dark">

                                        {{ $item['academic_year'] }}

                                    </span>

                                </td>


                                {{-- Semester --}}
                                <td>

                                    <span class="badge rounded-pill
                                                bg-light text-dark
                                                border px-3 py-2">

                                        {{ $item['semester'] }}

                                    </span>

                                </td>


                                {{-- GPA --}}
                                <td class="text-center pe-4">

                                    @php

                                        $gpa = (float) $item['gpa'];

                                        if ($gpa >= 3.50) {

                                            $gpaBadge = 'success';

                                        } elseif ($gpa >= 3.00) {

                                            $gpaBadge = 'primary';

                                        } elseif ($gpa >= 2.00) {

                                            $gpaBadge = 'warning';

                                        } else {

                                            $gpaBadge = 'danger';

                                        }

                                    @endphp


                                    <span class="badge rounded-pill
                                                bg-{{ $gpaBadge }}
                                                px-3 py-2 fw-semibold">

                                        {{ number_format($gpa, 2) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            {{-- Empty State --}}
                            <tr>

                                <td colspan="3" class="py-5 text-center">

                                    <div class="d-flex flex-column
                                                align-items-center
                                                justify-content-center">

                                        <div class="rounded-circle
                                                    bg-info bg-opacity-10
                                                    text-info
                                                    d-flex align-items-center
                                                    justify-content-center mb-3"
                                             style="width:70px;height:70px;">

                                            <i class="bi bi-bar-chart fs-3"></i>

                                        </div>


                                        <h6 class="fw-bold text-dark mb-1">

                                            No Semester Summary

                                        </h6>


                                        <p class="text-muted small mb-0">

                                            Semester GPA information will appear here.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- ===========================
    CURRENT SEMESTER GRADES
============================ --}}

<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

    {{-- ===========================
        CARD HEADER
    ============================ --}}

    <div class="card-header bg-white border-0 p-4">

        <div class="d-flex align-items-center justify-content-between
                    gap-3 flex-wrap">

            <div class="d-flex align-items-center">

                <div class="rounded-4 bg-success bg-opacity-10
                            text-success d-flex align-items-center
                            justify-content-center me-3 flex-shrink-0"
                     style="width:50px;height:50px;">

                    <i class="bi bi-mortarboard-fill fs-4"></i>

                </div>

                <div>

                    <h5 class="fw-bold text-dark mb-1">

                        Current Semester Grades

                    </h5>

                    <small class="text-muted">

                        Your academic performance in the current semester

                    </small>

                </div>

            </div>


            {{-- Grade Count --}}

            <span class="badge rounded-pill
                         bg-success bg-opacity-10
                         text-success
                         px-3 py-2 fw-semibold">

                <i class="bi bi-journal-check me-1"></i>

                {{ $currentSemesterGrades->count() }}

                {{ $currentSemesterGrades->count() === 1 ? 'Course' : 'Courses' }}

            </span>

        </div>

    </div>


    {{-- ===========================
        CARD BODY
    ============================ --}}

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="bg-light">

                <tr>

                    <th class="border-0 px-4 py-3 text-muted
                               small text-uppercase fw-semibold">

                        Course

                    </th>

                    <th class="border-0 py-3 text-muted
                               small text-uppercase fw-semibold text-center">

                        Credit

                    </th>

                    <th class="border-0 py-3 text-muted
                               small text-uppercase fw-semibold text-center">

                        Score

                    </th>

                    <th class="border-0 py-3 text-muted
                               small text-uppercase fw-semibold text-center">

                        Grade

                    </th>

                    <th class="border-0 pe-4 py-3 text-muted
                               small text-uppercase fw-semibold text-center">

                        Grade Point

                    </th>

                </tr>

                </thead>


                <tbody>

                @forelse($currentSemesterGrades as $grade)

                    @php

                        $badge = match($grade->grade) {

                            'A+', 'A' => 'success',

                            'A-' => 'primary',

                            'B+', 'B', 'B-' => 'info',

                            'C+', 'C', 'C-' => 'warning',

                            'D' => 'secondary',

                            default => 'danger'

                        };

                    @endphp


                    <tr>

                        {{-- Course --}}

                        <td class="px-4 py-3">

                            <div class="d-flex align-items-center">

                                <div class="rounded-3
                                            bg-success bg-opacity-10
                                            text-success
                                            d-flex align-items-center
                                            justify-content-center
                                            me-3 flex-shrink-0"
                                     style="width:42px;height:42px;">

                                    <i class="bi bi-book fs-5"></i>

                                </div>


                                <div class="min-w-0">

                                    <div class="fw-semibold text-dark text-truncate"
                                         style="max-width:280px;">

                                        {{ $grade->course->course_name ?? 'Unknown Course' }}

                                    </div>


                                    @if(!empty($grade->course->course_code))

                                        <small class="text-muted">

                                            <i class="bi bi-hash me-1"></i>

                                            {{ $grade->course->course_code }}

                                        </small>

                                    @else

                                        <small class="text-muted">

                                            Course code unavailable

                                        </small>

                                    @endif

                                </div>

                            </div>

                        </td>


                        {{-- Credit --}}

                        <td class="text-center">

                            @if(isset($grade->course->credit_hours))

                                <span class="fw-semibold text-dark">

                                    {{ $grade->course->credit_hours }}

                                </span>

                                <small class="text-muted">

                                    cr

                                </small>

                            @else

                                <span class="text-muted">

                                    —

                                </span>

                            @endif

                        </td>


                        {{-- Score --}}

                        <td class="text-center">

                            @if(is_numeric($grade->score))

                                <div class="fw-bold text-dark">

                                    {{ rtrim(rtrim(number_format((float) $grade->score, 2), '0'), '.') }}

                                </div>

                                <small class="text-muted">

                                    / 100

                                </small>

                            @else

                                <span class="text-muted">

                                    —

                                </span>

                            @endif

                        </td>


                        {{-- Grade --}}

                        <td class="text-center">

                            @if(!empty($grade->grade))

                                <span class="badge rounded-pill
                                             bg-{{ $badge }}
                                             px-3 py-2 fw-semibold">

                                    {{ $grade->grade }}

                                </span>

                            @else

                                <span class="badge rounded-pill
                                             bg-secondary
                                             px-3 py-2">

                                    N/A

                                </span>

                            @endif

                        </td>


                        {{-- Grade Point --}}

                        <td class="text-center pe-4">

                            @if(is_numeric($grade->grade_point))

                                <span class="fw-bold text-dark">

                                    {{ number_format((float) $grade->grade_point, 2) }}

                                </span>

                            @else

                                <span class="text-muted">

                                    —

                                </span>

                            @endif

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td colspan="5" class="py-5 text-center">

                            <div class="d-flex flex-column
                                        align-items-center
                                        justify-content-center">

                                <div class="rounded-circle
                                            bg-success bg-opacity-10
                                            text-success
                                            d-flex align-items-center
                                            justify-content-center mb-3"
                                     style="width:70px;height:70px;">

                                    <i class="bi bi-journal-x fs-3"></i>

                                </div>


                                <h6 class="fw-bold text-dark mb-1">

                                    No Current Semester Grades

                                </h6>


                                <p class="text-muted small mb-0">

                                    Your current semester grades will appear here.

                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- ===========================
    MY COURSES
============================ --}}

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">

    {{-- ===========================
        CARD HEADER
    ============================ --}}

    <div class="card-header bg-white border-0 p-4">

        <div class="d-flex align-items-center justify-content-between
                    gap-3 flex-wrap">

            <div class="d-flex align-items-center">

                <div class="rounded-4 bg-primary bg-opacity-10
                            text-primary d-flex align-items-center
                            justify-content-center me-3 flex-shrink-0"
                     style="width:50px;height:50px;">

                    <i class="bi bi-book-half fs-4"></i>

                </div>

                <div>

                    <h5 class="fw-bold text-dark mb-1">
                        My Courses
                    </h5>

                    <small class="text-muted">
                        Courses included in your academic record
                    </small>

                </div>

            </div>


            {{-- Course Count --}}

            <span class="badge rounded-pill
                         bg-primary bg-opacity-10
                         text-primary
                         px-3 py-2 fw-semibold">

                <i class="bi bi-journal-bookmark-fill me-1"></i>

                {{ $myCourses->count() }}

                {{ $myCourses->count() === 1 ? 'Course' : 'Courses' }}

            </span>

        </div>

    </div>


    {{-- ===========================
        CARD BODY
    ============================ --}}

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="bg-light">

                    <tr>

                        <th class="border-0 px-4 py-3
                                   text-muted small
                                   text-uppercase fw-semibold">

                            Course

                        </th>

                        <th class="border-0 py-3
                                   text-muted small
                                   text-uppercase fw-semibold text-center">

                            Credit Hours

                        </th>

                        <th class="border-0 py-3
                                   text-muted small
                                   text-uppercase fw-semibold text-center">

                            Grade

                        </th>

                        <th class="border-0 py-3
                                   text-muted small
                                   text-uppercase fw-semibold text-center">

                            Grade Point

                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($myCourses as $grade)

                        @php

                            $badge = match($grade->grade) {

                                'A+', 'A' => 'success',

                                'A-' => 'primary',

                                'B+', 'B', 'B-' => 'info',

                                'C+', 'C', 'C-' => 'warning',

                                'D' => 'secondary',

                                default => 'danger'

                            };

                        @endphp


                        <tr>

                            {{-- Course --}}

                            <td class="px-4 py-3">

                                <div class="d-flex align-items-center">

                                    <div class="rounded-3
                                                bg-primary bg-opacity-10
                                                text-primary
                                                d-flex align-items-center
                                                justify-content-center
                                                me-3 flex-shrink-0"
                                         style="width:42px;height:42px;">

                                        <i class="bi bi-book fs-5"></i>

                                    </div>


                                    <div class="min-w-0">

                                        <div class="fw-semibold text-dark text-truncate"
                                             style="max-width:300px;">

                                            {{ $grade->course?->course_name ?? 'Unknown Course' }}

                                        </div>


                                        <small class="text-muted">

                                            <i class="bi bi-hash me-1"></i>

                                            {{ $grade->course?->course_code ?? '-' }}

                                        </small>

                                    </div>

                                </div>

                            </td>


                            {{-- Credit Hours --}}

                            <td class="text-center">

                                <span class="fw-semibold text-dark">

                                    {{ $grade->course->credit_hours ?? '—' }}

                                </span>

                                @if(isset($grade->course->credit_hours))

                                    <small class="text-muted">
                                        cr
                                    </small>

                                @endif

                            </td>


                            {{-- Grade --}}

                            <td class="text-center">

                                @if(!empty($grade->grade))

                                    <span class="badge rounded-pill
                                                 bg-{{ $badge }}
                                                 px-3 py-2 fw-semibold">

                                        {{ $grade->grade }}

                                    </span>

                                @else

                                    <span class="badge rounded-pill
                                                 bg-secondary
                                                 px-3 py-2">

                                        N/A

                                    </span>

                                @endif

                            </td>


                            {{-- Grade Point --}}

                            <td class="text-center">

                                @if(is_numeric($grade->grade_point))

                                    <span class="fw-bold text-dark">

                                        {{ number_format(
                                            (float) $grade->grade_point,
                                            2
                                        ) }}

                                    </span>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="4" class="py-5 text-center">

                                <div class="d-flex flex-column
                                            align-items-center
                                            justify-content-center">

                                    <div class="rounded-circle
                                                bg-primary bg-opacity-10
                                                text-primary
                                                d-flex align-items-center
                                                justify-content-center mb-3"
                                         style="width:70px;height:70px;">

                                        <i class="bi bi-journal-x fs-3"></i>

                                    </div>


                                    <h6 class="fw-bold text-dark mb-1">

                                        No Courses Available

                                    </h6>


                                    <p class="text-muted small mb-0">

                                        Your courses will appear here
                                        once academic records are available.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- ===========================
    PERFORMANCE CHARTS
=========================== --}}

<div class="row g-4">


    {{-- GPA TREND CHART --}}

    <div class="col-lg-8 col-md-12">


        <div class="card shadow-sm border-0 rounded-4 h-100">


            <div class="card-header bg-white border-0 pt-4 px-4">


                <h5 class="fw-bold text-primary mb-0">

                    <i class="bi bi-graph-up"></i>

                    GPA Trend

                </h5>


                <small class="text-muted">

                    Semester GPA Progress

                </small>


            </div>



            <div class="card-body px-4 pb-4">


                <div style="height:350px;">


                    <canvas id="gpaTrendChart"></canvas>


                </div>


            </div>


        </div>


    </div>





    {{-- GRADE DISTRIBUTION CHART --}}

    <div class="col-lg-4 col-md-12">


        <div class="card shadow-sm border-0 rounded-4 h-100">



            <div class="card-header bg-white border-0 pt-4 px-4">


                <h5 class="fw-bold text-success mb-0">


                    <i class="bi bi-pie-chart"></i>


                    Grade Distribution


                </h5>



                <small class="text-muted">


                    Overall Grade Performance


                </small>


            </div>




            <div class="card-body px-4 pb-4">


                <div style="height:350px;">


                    <canvas id="gradeDistributionChart"></canvas>


                </div>


            </div>



        </div>


    </div>



</div>

{{-- ===========================
    CHART SCRIPTS
============================ --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // CHART DATA FROM LARAVEL
    // =========================================================

    const gpaLabels = @json($gpaLabels);
    const gpaValues = @json($gpaValues);

    const gradeLabels = @json(
        $gradeDistribution->keys()->values()
    );

    const gradeValues = @json(
        $gradeDistribution->values()->values()
    );


    // =========================================================
    // DATA NORMALIZATION
    // =========================================================

    const normalizedGpaValues = gpaValues.map(function (value) {

        const number = Number(value);

        if (Number.isNaN(number)) {
            return 0;
        }

        return Math.min(
            Math.max(number, 0),
            4
        );

    });


    const normalizedGradeValues = gradeValues.map(function (value) {

        const number = Number(value);

        return Number.isNaN(number)
            ? 0
            : Math.max(number, 0);

    });


    // =========================================================
    // CHECK CHART.JS
    // =========================================================

    if (typeof Chart === 'undefined') {

        console.error(
            'Chart.js failed to load.'
        );

        return;
    }


    // =========================================================
    // CHECK CHARTDATALABELS
    // =========================================================

    if (typeof ChartDataLabels === 'undefined') {

        console.error(
            'ChartDataLabels plugin failed to load.'
        );

        return;
    }


    // =========================================================
    // DOUGHNUT CENTER TEXT PLUGIN
    // =========================================================

    const doughnutCenterText = {

        id: 'doughnutCenterText',

        beforeDraw(chart) {

            if (chart.config.type !== 'doughnut') {
                return;
            }

            const meta = chart.getDatasetMeta(0);

            if (
                !meta ||
                !meta.data ||
                !meta.data.length
            ) {
                return;
            }

            const ctx = chart.ctx;

            const x = meta.data[0].x;
            const y = meta.data[0].y;


            // -------------------------------------------------
            // CALCULATE TOTAL GRADES
            // -------------------------------------------------

            const total =
                chart.data.datasets[0].data.reduce(
                    function (sum, value) {

                        const number = Number(value);

                        return sum + (
                            Number.isNaN(number)
                                ? 0
                                : number
                        );

                    },
                    0
                );


            ctx.save();

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';


            // -------------------------------------------------
            // TOTAL NUMBER
            // -------------------------------------------------

            ctx.font = 'bold 24px Arial';

            ctx.fillText(
                total,
                x,
                y - 10
            );


            // -------------------------------------------------
            // LABEL
            // -------------------------------------------------

            ctx.font = '14px Arial';

            ctx.fillText(
                'Total Grades',
                x,
                y + 20
            );


            ctx.restore();
        }

    };


    // =========================================================
    // REGISTER PLUGINS
    // =========================================================

    Chart.register(
        ChartDataLabels,
        doughnutCenterText
    );


    // =========================================================
    // GPA TREND LINE CHART
    // =========================================================

    const gpaTrendCanvas =
        document.getElementById(
            'gpaTrendChart'
        );


    if (!gpaTrendCanvas) {

        console.warn(
            'Canvas #gpaTrendChart was not found.'
        );

    } else {

        new Chart(
            gpaTrendCanvas,
            {

                type: 'line',

                data: {

                    labels: gpaLabels,

                    datasets: [

                        {

                            label: 'GPA',

                            data: normalizedGpaValues,

                            borderWidth: 3,

                            tension: 0.4,

                            fill: true,

                            pointRadius: 6,

                            pointHoverRadius: 9,

                            borderColor:
                                'rgba(13, 110, 253, 1)',

                            backgroundColor:
                                'rgba(13, 110, 253, 0.15)',

                            pointBackgroundColor:
                                'rgba(13, 110, 253, 1)'

                        }

                    ]

                },


                options: {

                    responsive: true,

                    maintainAspectRatio: false,


                    interaction: {

                        mode: 'index',

                        intersect: false

                    },


                    plugins: {

                        legend: {

                            display: true,

                            position: 'top'

                        },


                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    return 'GPA: ' +
                                        Number(
                                            context.raw
                                        ).toFixed(2);

                                }

                            }

                        },


                        datalabels: {

                            display: function (context) {

                                return (
                                    context.dataset.data.length > 0
                                );

                            },

                            anchor: 'end',

                            align: 'top',

                            formatter: function (value) {

                                return Number(value)
                                    .toFixed(2);

                            },

                            font: {

                                weight: 'bold',

                                size: 12

                            }

                        }

                    },


                    scales: {

                        y: {

                            beginAtZero: true,

                            min: 0,

                            max: 4,

                            ticks: {

                                stepSize: 0.5

                            },

                            title: {

                                display: true,

                                text: 'GPA'

                            }

                        },


                        x: {

                            title: {

                                display: true,

                                text: 'Semester'

                            }

                        }

                    }

                }

            }
        );

    }


    // =========================================================
    // GRADE DISTRIBUTION DOUGHNUT CHART
    // =========================================================

    const gradeDistributionCanvas =
        document.getElementById(
            'gradeDistributionChart'
        );


    if (!gradeDistributionCanvas) {

        console.warn(
            'Canvas #gradeDistributionChart was not found.'
        );

    } else {

        new Chart(
            gradeDistributionCanvas,
            {

                type: 'doughnut',


                data: {

                    labels: gradeLabels,

                    datasets: [

                        {

                            data: normalizedGradeValues,

                            borderWidth: 2,

                            hoverOffset: 10,

                            borderRadius: 5,

                            backgroundColor: [

                                '#198754', // A+

                                '#0d6efd', // A

                                '#6610f2', // A-

                                '#6f42c1', // B+

                                '#d63384', // B

                                '#fd7e14', // B-

                                '#ffc107', // C+

                                '#20c997', // C

                                '#0dcaf0', // C-

                                '#6c757d', // D

                                '#dc3545'  // F

                            ]

                        }

                    ]

                },


                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '70%',


                    plugins: {

                        legend: {

                            position: 'bottom',

                            labels: {

                                padding: 15,

                                usePointStyle: true

                            }

                        },


                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    return context.label +
                                        ': ' +
                                        context.raw;

                                }

                            }

                        },


                        datalabels: {

                            display: function (context) {

                                return Number(
                                    context.raw
                                ) > 0;

                            },

                            formatter: function (value) {

                                return value;

                            },

                            font: {

                                weight: 'bold',

                                size: 13

                            }

                        }

                    }

                }

            }

        );

    }

});

</script>


@endsection