@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">


{{-- =====================================================
     PAGE HEADER
====================================================== --}}

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold text-primary mb-0">
            Registrar Dashboard
        </h2>

        <small class="text-muted">
            Welcome,
            {{ auth()->user()->name }}
        </small>

    </div>

    <div>

        <span class="badge bg-success fs-6">
            Registrar Portal
        </span>

    </div>

</div>


{{-- ===========================
    ACADEMIC FILTER
=========================== --}}

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form method="GET"
              action="{{ route('dashboard') }}">

            <div class="row g-3 align-items-end">

                {{-- Academic Year --}}

                <div class="col-md-5">

                    <label for="academic_year"
                           class="form-label fw-semibold">

                        Academic Year

                    </label>

                    <select
                        name="academic_year"
                        id="academic_year"
                        class="form-select">

                        @forelse($academicYears as $year)

                            <option
                                value="{{ $year }}"
                                {{ (string) $selectedAcademicYear === (string) $year ? 'selected' : '' }}>

                                {{ $year }}

                            </option>

                        @empty

                            <option value="{{ date('Y') }}">

                                {{ date('Y') }}

                            </option>

                        @endforelse

                    </select>

                </div>


                {{-- Semester --}}

                <div class="col-md-5">

                    <label for="semester"
                           class="form-label fw-semibold">

                        Semester

                    </label>

                    <select
                        name="semester"
                        id="semester"
                        class="form-select">

                        @forelse($semesters as $semester)

                            <option
                                value="{{ $semester }}"
                                {{ $selectedSemester === $semester ? 'selected' : '' }}>

                                {{ $semester }}

                            </option>

                        @empty

                            <option value="Semester II">

                                Semester II

                            </option>

                        @endforelse

                    </select>

                </div>


                {{-- Apply Button --}}

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100">

                        <i class="bi bi-funnel-fill me-1"></i>

                        Apply Filter

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


{{-- =====================================================
     BASIC STATISTICS
====================================================== --}}

<div class="row">

    {{-- Students --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-lg bg-primary text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Total Students
                </h6>

                <h2 class="fw-bold">
                    {{ $students }}
                </h2>

                <small>
                    Registered Students
                </small>

            </div>

        </div>

    </div>


    {{-- Teachers --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-lg bg-success text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Total Teachers
                </h6>

                <h2 class="fw-bold">
                    {{ $teachers }}
                </h2>

                <small>
                    Active Teachers
                </small>

            </div>

        </div>

    </div>


    {{-- Courses --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-lg bg-warning text-dark h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Total Courses
                </h6>

                <h2 class="fw-bold">
                    {{ $totalCourses }}
                </h2>

                <small>
                    Available Courses
                </small>

            </div>

        </div>

    </div>


    {{-- Grades --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-lg bg-danger text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Total Grades
                </h6>

                <h2 class="fw-bold">
                    {{ $grades }}
                </h2>

                <small>
                    {{ $selectedAcademicYear }}
                    -
                    {{ $selectedSemester }}
                </small>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     GPA SUMMARY
====================================================== --}}

<div class="row">

    {{-- Highest GPA --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow bg-info text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Highest GPA
                </h6>

                <h2 class="fw-bold">
                    {{ number_format($highestGPA, 2) }}
                </h2>

                <small>
                    Best Performance
                </small>

            </div>

        </div>

    </div>


    {{-- Average GPA --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow bg-dark text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Average GPA
                </h6>

                <h2 class="fw-bold">
                    {{ number_format($averageGPA, 2) }}
                </h2>

                <small>
                    University Average
                </small>

            </div>

        </div>

    </div>


    {{-- Lowest GPA --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow bg-secondary text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Lowest GPA
                </h6>

                <h2 class="fw-bold">
                    {{ number_format($lowestGPA, 2) }}
                </h2>

                <small>
                    Lowest Performance
                </small>

            </div>

        </div>

    </div>


    {{-- Top Student --}}

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow bg-success text-white h-100">

            <div class="card-body">

                <h6 class="text-uppercase">
                    Top Student
                </h6>

                @if($topStudent)

                    <h5 class="fw-bold mb-1">
                        {{ $topStudent->name }}
                    </h5>

                    <p class="mb-2">
                        {{ $topStudent->student_id }}
                    </p>

                    <span class="badge bg-light text-success fs-6">

                        CGPA
                        {{ number_format($topStudent->calculateCGPA(), 2) }}

                    </span>

                @else

                    <p class="mb-0">
                        No Grade Data
                    </p>

                @endif

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     APPROVAL / KPI SUMMARY
====================================================== --}}

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Pending Approval
                        </small>

                        <h3 class="fw-bold text-warning mb-0">
                            {{ $pendingGrades }}
                        </h3>

                    </div>

                    <i class="bi bi-hourglass-split fs-1 text-warning"></i>

                </div>

            </div>

        </div>

    </div>


    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Approved Grades
                        </small>

                        <h3 class="fw-bold text-success mb-0">
                            {{ $approvedGrades }}
                        </h3>

                    </div>

                    <i class="bi bi-check-circle-fill fs-1 text-success"></i>

                </div>

            </div>

        </div>

    </div>


    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Average Score
                        </small>

                        <h3 class="fw-bold text-primary mb-0">
                            {{ number_format($averageScore, 2) }}
                        </h3>

                    </div>

                    <i class="bi bi-bar-chart-fill fs-1 text-primary"></i>

                </div>

            </div>

        </div>

    </div>


    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Pass Rate
                        </small>

                        <h3 class="fw-bold text-success mb-0">
                            {{ number_format($passRate, 2) }}%
                        </h3>

                    </div>

                    <i class="bi bi-graph-up-arrow fs-1 text-success"></i>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     QUICK NAVIGATION
====================================================== --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">
            <i class="bi bi-lightning-charge-fill me-2"></i>
            Quick Navigation
        </h5>

    </div>


    <div class="card-body">

        <div class="row g-3">

            <div class="col-lg-3 col-md-6">

                <a href="{{ route('students.index') }}"
                   class="btn btn-primary w-100 py-3">

                    <i class="bi bi-mortarboard-fill me-2"></i>
                    Students

                </a>

            </div>


            <div class="col-lg-3 col-md-6">

                <a href="{{ route('teachers.index') }}"
                   class="btn btn-success w-100 py-3">

                    <i class="bi bi-person-workspace me-2"></i>
                    Teachers

                </a>

            </div>


            <div class="col-lg-3 col-md-6">

                <a href="{{ route('courses.index') }}"
                   class="btn btn-warning text-dark w-100 py-3">

                    <i class="bi bi-book-fill me-2"></i>
                    Courses

                </a>

            </div>


            <div class="col-lg-3 col-md-6">

                <a href="{{ route('grades.index') }}"
                   class="btn btn-danger w-100 py-3">

                    <i class="bi bi-journal-check me-2"></i>
                    Grades

                </a>

            </div>


            <div class="col-lg-3 col-md-6">

                <a href="{{ route('grades.pending') }}"
                   class="btn btn-info w-100 py-3">

                    <i class="bi bi-patch-check-fill me-2"></i>
                    Grade Approval

                </a>

            </div>


            <div class="col-lg-3 col-md-6">

                <a href="{{ route('reports.students') }}"
                   class="btn btn-secondary w-100 py-3">

                    <i class="bi bi-bar-chart-fill me-2"></i>
                    Reports

                </a>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     RECENT DATA
====================================================== --}}

<div class="row">

    {{-- Recent Students --}}

    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0 h-100">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">
                    <i class="bi bi-people-fill me-2"></i>
                    Recent Students
                </h5>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover mb-0">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Name</th>

                            </tr>

                        </thead>


                        <tbody>

                        @forelse($recentStudents as $student)

                            <tr>

                                <td>
                                    {{ $student->student_id }}
                                </td>

                                <td>
                                    {{ $student->name }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2"
                                    class="text-center text-muted py-4">

                                    No Students Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    {{-- Recent Grades --}}

    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0 h-100">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">
                    <i class="bi bi-journal-check me-2"></i>
                    Recent Grades
                </h5>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover mb-0">

                        <thead>

                            <tr>

                                <th>Student</th>

                                <th>Course</th>

                                <th>Grade</th>

                            </tr>

                        </thead>


                        <tbody>

                        @forelse($recentGrades as $grade)

                            <tr>

                                <td>
                                    {{ $grade->student->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $grade->course->course_name ?? '-' }}
                                </td>

                                <td>

                                    @php

                                        $badge = match($grade->grade){

                                            'A+','A' => 'success',

                                            'A-' => 'primary',

                                            'B+','B','B-' => 'info',

                                            'C+','C','C-' => 'warning',

                                            'D' => 'secondary',

                                            default => 'danger'

                                        };

                                    @endphp


                                    <span class="badge bg-{{ $badge }}">

                                        {{ $grade->grade }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center text-muted py-4">

                                    No Grades Found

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


{{-- =====================================================
     CHARTS
====================================================== --}}

<div class="row">

    {{-- System Overview --}}

    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0 h-100">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">
                    <i class="bi bi-bar-chart-fill me-2"></i>
                    System Overview
                </h5>

            </div>


            <div class="card-body">

                <div style="height: 330px;">

                    <canvas id="overviewChart"></canvas>

                </div>

            </div>

        </div>

    </div>


    {{-- Grade Distribution --}}

    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0 h-100">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">
                    <i class="bi bi-pie-chart-fill me-2"></i>
                    Grade Distribution
                </h5>

            </div>


            <div class="card-body">

                <div style="height: 330px;">

                    <canvas id="gradeChart"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- GPA Distribution --}}

<div class="row">

    <div class="col-lg-12 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    GPA Distribution
                </h5>

            </div>


            <div class="card-body">

                <div style="height: 350px;">

                    <canvas id="gpaChart"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     FOOTER
====================================================== --}}

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body text-center">

        <h6 class="text-primary mb-1">

            Rift Valley University

        </h6>

        <small class="text-muted">

            Professional University Grade Management System

        </small>

    </div>

</div>
</div>

{{-- =========================================================
    CHART.JS
========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | CONTROLLER DATA
    |--------------------------------------------------------------------------
    */

    const overviewLabels = @json(
        $overviewChart['labels'] ?? []
    );

    const overviewValues = @json(
        $overviewChart['values'] ?? []
    );

    const gradeLabels = @json(
        $gradeChart['labels'] ?? []
    );

    const gradeValues = @json(
        $gradeChart['values'] ?? []
    );

    const gpaLabels = @json(
        $gpaChart['labels'] ?? []
    );

    const gpaValues = @json(
        $gpaChart['values'] ?? []
    );


    /*
    |--------------------------------------------------------------------------
    | SYSTEM OVERVIEW
    |--------------------------------------------------------------------------
    */

    const overviewCanvas =
        document.getElementById('overviewChart');

    if (overviewCanvas) {

        new Chart(
            overviewCanvas,
            {
                type: 'bar',

                data: {
                    labels: overviewLabels,

                    datasets: [{
                        label: 'Records',
                        data: overviewValues,
                        borderWidth: 1
                    }]
                },

                options: {
                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function (context) {

                                    return ' ' +
                                        Number(context.raw || 0)
                                            .toLocaleString() +
                                        ' records';

                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GRADE DISTRIBUTION
    |--------------------------------------------------------------------------
    */

    const gradeCanvas =
        document.getElementById('gradeChart');

    if (gradeCanvas) {

        new Chart(
            gradeCanvas,
            {
                type: 'doughnut',

                data: {
                    labels: gradeLabels,

                    datasets: [{
                        label: 'Grades',
                        data: gradeValues,
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },

                options: {
                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '65%',

                    plugins: {
                        legend: {
                            position: 'bottom',

                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        },

                        tooltip: {
                            callbacks: {
                                label: function (context) {

                                    const value =
                                        Number(
                                            context.raw || 0
                                        );

                                    return ' ' +
                                        context.label +
                                        ': ' +
                                        value;

                                }
                            }
                        }
                    }
                }
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GPA DISTRIBUTION
    |--------------------------------------------------------------------------
    */

    const gpaCanvas =
        document.getElementById('gpaChart');

    if (gpaCanvas) {

        new Chart(
            gpaCanvas,
            {
                type: 'bar',

                data: {
                    labels: gpaLabels,

                    datasets: [{
                        label: 'Students',
                        data: gpaValues,
                        borderWidth: 1
                    }]
                },

                options: {
                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: true
                        },

                        tooltip: {
                            callbacks: {
                                label: function (context) {

                                    return ' Students: ' +
                                        Number(
                                            context.raw || 0
                                        );

                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            },

                            title: {
                                display: true,
                                text: 'Number of Students'
                            }
                        },

                        x: {
                            title: {
                                display: true,
                                text: 'GPA Range'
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
