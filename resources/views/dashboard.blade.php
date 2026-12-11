@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">
                University Grade Management System Dashboard
            </h2>
            <small class="text-muted">
                Welcome to the Registrar Dashboard
            </small>
        </div>
    </div>

    {{-- ===========================
        BASIC STATISTICS
    ============================ --}}

    <div class="row">

        <!-- Total Students -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-lg bg-primary text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Total Students</h6>
                    <h2 class="fw-bold">{{ $students }}</h2>
                    <small>Registered Students</small>
                </div>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-lg bg-success text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Total Teachers</h6>
                    <h2 class="fw-bold">{{ $teachers }}</h2>
                    <small>Registered Teachers</small>
                </div>
            </div>
        </div>

        <!-- Total Courses -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-lg bg-warning text-dark h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Total Courses</h6>
                    <h2 class="fw-bold">{{ $courses }}</h2>
                    <small>Available Courses</small>
                </div>
            </div>
        </div>

        <!-- Total Grades -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-lg bg-danger text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Total Grades</h6>
                    <h2 class="fw-bold">{{ $grades }}</h2>
                    <small>Recorded Grades</small>
                </div>
            </div>
        </div>

    </div>

    {{-- ===========================
        GPA STATISTICS
    ============================ --}}

    <div class="row">

        <!-- Highest GPA -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow bg-info text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Highest GPA</h6>
                    <h2>{{ number_format($highestGPA,2) }}</h2>
                    <small>Best Academic Performance</small>
                </div>
            </div>
        </div>

        <!-- Lowest GPA -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow bg-secondary text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Lowest GPA</h6>
                    <h2>{{ number_format($lowestGPA,2) }}</h2>
                    <small>Current Lowest GPA</small>
                </div>
            </div>
        </div>

        <!-- Average GPA -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow bg-dark text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Average GPA</h6>
                    <h2>{{ number_format($averageGPA,2) }}</h2>
                    <small>Overall University GPA</small>
                </div>
            </div>
        </div>

        <!-- Top Student -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow bg-success text-white h-100">
                <div class="card-body">

                    <h6 class="text-uppercase">
                        Top Student
                    </h6>

                    @if($topStudent)

                        <h5 class="fw-bold">
                            {{ $topStudent->name }}
                        </h5>

                        <p class="mb-1">
                            {{ $topStudent->student_id }}
                        </p>

                        <span class="badge bg-light text-success fs-6">
                            CGPA :
                            {{ number_format($topStudent->calculateCGPA(),2) }}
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

    {{-- ===========================
        RECENT STUDENTS
    ============================ --}}

    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        Recent Students
                    </h5>

                </div>

                <div class="card-body">

                    <table class="table table-striped table-hover">

                        <thead>

                        <tr>

                            <th>Student ID</th>

                            <th>Name</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($recentStudents as $student)

                            <tr>

                                <td>{{ $student->student_id }}</td>

                                <td>{{ $student->name }}</td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2" class="text-center">

                                    No Students Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
                <!-- Recent Grades -->
        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">
                        Recent Grades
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

                                <td>{{ $grade->student->name ?? '-' }}</td>

                                <td>{{ $grade->course->course_name ?? '-' }}</td>

                                <td>

                                    @php
                                        $badge = match($grade->grade){
                                            'A+','A' => 'success',
                                            'A-'     => 'primary',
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

                                <td colspan="3" class="text-center">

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

    <!-- Quick Navigation -->

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                Quick Navigation
<div class="row g-3">

    {{-- Students --}}
    @if(auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar() ||
        auth()->user()->isTeacher())

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('students.index') }}"
           class="btn btn-primary w-100 py-3">
            👨‍🎓 Students
        </a>
    </div>

    @endif


    {{-- Teachers --}}
    @if(auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar())

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('teachers.index') }}"
           class="btn btn-success w-100 py-3">
            👨‍🏫 Teachers
        </a>
    </div>

    @endif


    {{-- Courses --}}
    @if(auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar() ||
        auth()->user()->isTeacher())

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('courses.index') }}"
           class="btn btn-warning text-dark w-100 py-3">
            📚 Courses
        </a>
    </div>

    @endif


    {{-- Grades --}}
    @if(auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar() ||
        auth()->user()->isTeacher())

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('grades.index') }}"
           class="btn btn-danger w-100 py-3">
            📝 Grades
        </a>
    </div>

    @endif


    {{-- Reports --}}
    @if(auth()->user()->isAdmin() ||
        auth()->user()->isRegistrar())

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('reports.students') }}"
           class="btn btn-dark w-100 py-3">
            📊 Reports
        </a>
    </div>

    @endif


    {{-- Grade Approval --}}
    @if(auth()->user()->isAdmin())

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('grades.pending') }}"
           class="btn btn-info w-100 py-3">
            ✅ Grade Approval
        </a>
    </div>

    @endif

</div>

    </div>
    <div class="row">

    <!-- Overview Chart -->
    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">System Overview</h5>
            </div>

            <div class="card-body">
                <canvas id="overviewChart"></canvas>
            </div>

        </div>

    </div>

    <!-- Grade Distribution -->
    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Grade Distribution</h5>
            </div>

            <div class="card-body">
                <canvas id="gradeChart"></canvas>
            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-12 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">GPA Distribution</h5>
            </div>

            <div class="card-body">
                <canvas id="gpaChart"></canvas>
            </div>

        </div>

    </div>

</div>

    <!-- Dashboard Footer -->

    <div class="card border-0 shadow-sm">

        <div class="card-body text-center">

            <h6 class="mb-1 text-primary">

                University Grade Management System

            </h6>

            <small class="text-muted">

                Professional University Grade Management System

            </small>

        </div>

    </div>
<script>

document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // CHART DATA
    // =========================================================

    const gpaLabels = @json($gpaLabels ?? []);

    const gpaValues = @json($gpaValues ?? []);

    const gradeLabels = @json(
        isset($gradeDistribution)
            ? $gradeDistribution->keys()->values()
            : []
    );

    const gradeValues = @json(
        isset($gradeDistribution)
            ? $gradeDistribution->values()->values()
            : []
    );


    // =========================================================
    // DOUGHNUT CENTER TEXT PLUGIN
    // =========================================================

    const doughnutCenterText = {

        id: 'doughnutCenterText',

        beforeDraw(chart) {

            if (chart.config.type !== 'doughnut') {
                return;
            }

            const {
                ctx,
                chartArea: {
                    left,
                    right,
                    top,
                    bottom
                }
            } = chart;

            ctx.save();

            const centerX = (left + right) / 2;
            const centerY = (top + bottom) / 2;

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            // -----------------------------
            // TOTAL
            // -----------------------------

            const total = gradeValues.reduce(
                (sum, value) => sum + Number(value || 0),
                0
            );

            ctx.font = '700 26px Arial';
            ctx.fillStyle = '#212529';

            ctx.fillText(
                total,
                centerX,
                centerY - 8
            );


            // -----------------------------
            // LABEL
            // -----------------------------

            ctx.font = '500 12px Arial';
            ctx.fillStyle = '#6c757d';

            ctx.fillText(
                'Total Grades',
                centerX,
                centerY + 18
            );

            ctx.restore();
        }
    };


    // =========================================================
    // REGISTER DATALABELS + CENTER TEXT
    // =========================================================

    if (typeof ChartDataLabels !== 'undefined') {

        Chart.register(
            ChartDataLabels,
            doughnutCenterText
        );

    } else {

        Chart.register(
            doughnutCenterText
        );

    }


    // =========================================================
    // GPA TREND CHART
    // =========================================================

    const gpaCanvas = document.getElementById(
        'gpaTrendChart'
    );


    if (gpaCanvas) {

        new Chart(gpaCanvas, {

            type: 'line',

            data: {

                labels: gpaLabels,

                datasets: [{

                    label: 'GPA',

                    data: gpaValues,

                    fill: true,

                    tension: 0.35,

                    borderWidth: 3,

                    pointRadius: 5,

                    pointHoverRadius: 7

                }]

            },


            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {

                    intersect: false,

                    mode: 'index'

                },


                plugins: {

                    legend: {

                        display: true,

                        position: 'top',

                        labels: {

                            usePointStyle: true,

                            padding: 20

                        }

                    },


                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return ' GPA: ' +
                                    Number(
                                        context.parsed.y
                                    ).toFixed(2);

                            }

                        }

                    },


                    datalabels: {

                        display: true,

                        anchor: 'end',

                        align: 'top',

                        offset: 4,

                        formatter: function (value) {

                            return Number(value).toFixed(2);

                        },

                        font: {

                            weight: 'bold'

                        }

                    }

                },


                scales: {

                    y: {

                        beginAtZero: true,

                        suggestedMax: 4.0,

                        min: 0,

                        max: 4.0,

                        ticks: {

                            stepSize: 0.5,

                            callback: function (value) {

                                return Number(value).toFixed(1);

                            }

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

        });

    }


    // =========================================================
    // GRADE DISTRIBUTION DOUGHNUT CHART
    // =========================================================

    const gradeCanvas = document.getElementById(
        'gradeDistributionChart'
    );


    if (gradeCanvas) {

        new Chart(gradeCanvas, {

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

                cutout: '68%',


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

                    },


                    datalabels: {

                        display: true,

                        formatter: function (value) {

                            return value > 0
                                ? value
                                : '';

                        },

                        font: {

                            weight: 'bold',

                            size: 12

                        }

                    }

                }

            }

        });

    }

});

</script>