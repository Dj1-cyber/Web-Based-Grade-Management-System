@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- ===========================
        PAGE HEADER
    ============================ --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-success mb-0">
                Teacher Dashboard
            </h2>

            <small class="text-muted">
                Welcome,
                {{ auth()->user()->name }}
            </small>

        </div>

        <div>

            <span class="badge bg-success fs-6">
                Teacher Portal
            </span>

        </div>

    </div>

    {{-- ===========================
    ACADEMIC FILTER
============================ --}}

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white border-0">

        <div class="d-flex align-items-center gap-2">

            <i class="bi bi-funnel-fill text-success"></i>

            <h5 class="mb-0 fw-bold">
                Academic Filter
            </h5>

        </div>

        <small class="text-muted">
            Select academic year and semester to view filtered dashboard data.
        </small>

    </div>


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

                    <select name="academic_year"
                            id="academic_year"
                            class="form-select">

                        @foreach($academicYears as $year)

                            <option value="{{ $year }}"
                                {{ (string)$selectedAcademicYear === (string)$year ? 'selected' : '' }}>

                                {{ $year }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Semester --}}
                <div class="col-md-5">

                    <label for="semester"
                           class="form-label fw-semibold">

                        Semester

                    </label>

                    <select name="semester"
                            id="semester"
                            class="form-select">

                        @foreach($semesters as $semester)

                            <option value="{{ $semester }}"
                                {{ $selectedSemester === $semester ? 'selected' : '' }}>

                                {{ $semester }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Apply --}}
                <div class="col-md-2">

                    <button type="submit"
                            class="btn btn-success w-100">

                        <i class="bi bi-funnel-fill me-1"></i>

                        Apply

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


    {{-- ===========================
        STATISTICS
    ============================ --}}

    <div class="row">

        {{-- Assigned Courses --}}
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-primary text-white h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">
                        Assigned Courses
                    </h6>

                    <h2 class="fw-bold">
                        {{ $assignedCourses }}
                    </h2>

                    <small>
                        Courses You Teach
                    </small>

                </div>

            </div>

        </div>


{{-- Pending Grades --}}
<div class="col-xl-3 col-md-6 mb-4">

   <div class="card border-0 shadow bg-danger text-white h-100">

        <div class="card-body">

            <h6 class="text-uppercase">
                Pending Grades
            </h6>

            <h2 class="fw-bold">
                {{ $pendingGrades }}
            </h2>

            <small>
                Waiting for Approval
            </small>

        </div>

    </div>

</div>


        {{-- Total Students --}}
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-warning text-dark h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">
                        Total Students
                    </h6>

                    <h2 class="fw-bold">
                        {{ $totalStudents }}
                    </h2>

                    <small>
                        Students in Assigned Courses
                    </small>

                </div>

            </div>

        </div>


        {{-- Approved Grades --}}
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-0 shadow bg-info text-white h-100">

                <div class="card-body">

                    <h6 class="text-uppercase">
                        Approved Grades
                    </h6>

                    <h2 class="fw-bold">
                        {{ $approvedGrades }}
                    </h2>

                    <small>
                        Successfully Approved
                    </small>

                </div>

            </div>

        </div>

    </div>
        {{-- ===========================
        TEACHER INFORMATION
    ============================ --}}

    <div class="row">

        <div class="col-lg-12 mb-4">

            <div class="card border-0 shadow">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">
                        Teacher Information
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">

                            <table class="table">

                                <tr>

                                    <th width="180">
                                        Name
                                    </th>

                                    <td>
                                        {{ auth()->user()->name }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Email
                                    </th>

                                    <td>
                                        {{ auth()->user()->email }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Role
                                    </th>

                                    <td>
                                        Teacher
                                    </td>

                                </tr>

                            </table>

                        </div>


                        <div class="col-md-6">

                            <div class="alert alert-success mb-0">

                                <h5>
                                    Responsibilities
                                </h5>

                                <ul class="mb-0">

                                    <li>
                                        Manage assigned courses
                                    </li>

                                    <li>
                                        Submit student grades
                                    </li>

                                    <li>
                                        Review submitted grades
                                    </li>

                                    <li>
                                        Track approval status
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
        {{-- ===========================
        QUICK NAVIGATION
    ============================ --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                Quick Navigation
            </h5>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-lg-4 col-md-6">

                    <a href="{{ route('courses.index') }}"
                       class="btn btn-warning text-dark w-100 py-3">

                        📚 My Courses

                    </a>

                </div>


                <div class="col-lg-4 col-md-6">

                    <a href="{{ route('grades.index') }}"
                       class="btn btn-danger w-100 py-3">

                        📝 Manage Grades

                    </a>

                </div>


                <div class="col-lg-4 col-md-6">

                    <a href="{{ route('grades.pending') }}"
                       class="btn btn-info w-100 py-3">

                        ⏳ Pending Approval

                    </a>

                </div>

            </div>

        </div>

    </div>


        {{-- ===========================
            RECENTLY SUBMITTED GRADES
        ============================ --}}

        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">
                        Recently Submitted Grades
                    </h5>

                </div>

                <div class="card-body">

                    <table class="table table-striped table-hover">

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

                                            'A+', 'A' => 'success',

                                            'A-' => 'primary',

                                            'B+', 'B', 'B-' => 'info',

                                            'C+', 'C', 'C-' => 'warning',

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
                                    class="text-center text-muted">

                                    No Grades Submitted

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
        DASHBOARD CHARTS
    ============================ --}}

    <div class="row">

        {{-- ===========================
            COURSE OVERVIEW
            STUDENTS PER COURSE
        ============================ --}}

        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        Course Overview
                    </h5>

                    <small>
                        Students per Course
                    </small>

                </div>

                <div class="card-body">

                    <div class="chart-container">

                        <canvas id="overviewChart"></canvas>

                    </div>

                </div>

            </div>

        </div>


        {{-- ===========================
            GRADE DISTRIBUTION
        ============================ --}}

        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">
                        Grade Distribution
                    </h5>

                </div>

                <div class="card-body">

                    <div class="chart-container">

                        <canvas id="gradeChart"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>
        {{-- ===========================
        GRADE SUBMISSION SUMMARY
    ============================ --}}

    <div class="row">

        <div class="col-lg-12 mb-4">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">

                    <h5 class="mb-0">
                        Grade Submission Summary
                    </h5>

                </div>

                <div class="card-body">

                    <div class="chart-container chart-container-large">

                        <canvas id="submissionChart"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>
        {{-- ===========================
        FOOTER
    ============================ --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body text-center">

            <h6 class="text-success mb-1">
                Rift Valley University
            </h6>

            <small class="text-muted">
                Teacher Academic Management Portal
            </small>

        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {


    // =====================================================
    // COURSE OVERVIEW
    // STUDENTS PER COURSE
    // =====================================================

    const overviewCanvas =
        document.getElementById('overviewChart');

    if (
        overviewCanvas &&
        typeof Chart !== 'undefined'
    ) {

        const courseLabels =
            @json($teacherCourseLabels ?? []);

        const courseValues =
            @json($teacherCourseValues ?? []);


        new Chart(overviewCanvas, {

            type: 'bar',

            data: {

                labels: courseLabels,

                datasets: [

                    {

                        label: 'Students',

                        data: courseValues,

                        borderWidth: 1,

                        borderRadius: 6

                    }

                ]

            },


            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        display: true,

                        position: 'top'

                    },


                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return ' Students: ' +
                                    context.raw;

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

                            text: 'Assigned Course'

                        }

                    }

                }

            }

        });

    }



    // =====================================================
    // GRADE DISTRIBUTION
    // =====================================================

    const gradeCanvas =
        document.getElementById('gradeChart');


    if (
        gradeCanvas &&
        typeof Chart !== 'undefined'
    ) {

        const gradeLabels =
            @json($teacherGradeLabels);

        const gradeValues =
            @json($teacherGradeValues);


        new Chart(gradeCanvas, {

            type: 'doughnut',

            data: {

                labels: gradeLabels,

                datasets: [

                    {

                        data: gradeValues,

                        borderWidth: 2,

                        hoverOffset: 8

                    }

                ]

            },


            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: '60%',


                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {

                            padding: 12,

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

                    }

                }

            }

        });

    }



    // =====================================================
    // GRADE SUBMISSION SUMMARY
    // =====================================================

    const submissionCanvas =
        document.getElementById('submissionChart');


    if (
        submissionCanvas &&
        typeof Chart !== 'undefined'
    ) {

        new Chart(submissionCanvas, {

            type: 'line',

            data: {

                labels: [

                    'Submitted',
                    'Pending',
                    'Approved'

                ],


                datasets: [

                    {

                        label: 'Grades',

                        data: [

                            {{ $submittedGrades }},

                            {{ $pendingGrades }},

                            {{ $approvedGrades }}

                        ],

                        borderWidth: 2,

                        fill: false,

                        tension: 0.3

                    }

                ]

            },


            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        display: true,

                        position: 'top'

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

                            text: 'Number of Grades'

                        }

                    }

                }

            }

        });

    }

});

</script>
<style>

    .chart-container {

        position: relative;

        height: 350px;

        width: 100%;

    }


    .chart-container-large {

        height: 300px;

    }

</style>


@endsection