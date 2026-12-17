@extends('layouts.app')

@section('content')

<style>
    /* =========================================================
       ADMIN DASHBOARD
    ========================================================= */

    .admin-dashboard {
        background: #f5f7fb;
        min-height: calc(100vh - 70px);
    }

    .dashboard-card {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .06);
        overflow: hidden;
    }


    /* =========================================================
       TOPBAR
    ========================================================= */

    .dashboard-topbar {
        background: #fff;
        border-radius: 18px;
        padding: 14px 20px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .05);
    }

    .topbar-icon-btn {
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 10px;
        background: #f3f4f6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #374151;
    }

    .notification-dot {
        position: absolute;
        width: 8px;
        height: 8px;
        background: #dc3545;
        border-radius: 50%;
        top: 8px;
        right: 8px;
        border: 2px solid #fff;
    }

    .admin-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #0d6efd;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }


    /* =========================================================
       WELCOME HEADER
    ========================================================= */

    .welcome-card {
        background: linear-gradient(135deg, #0d6efd 0%, #1648a8 100%);
        color: #fff;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }

    .welcome-card::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        right: -80px;
        top: -100px;
    }

    .welcome-card::before {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.05);
        right: 90px;
        bottom: -90px;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
    }

    .system-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,255,255,.12);
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 12px;
    }

    .system-status-dot {
        width: 7px;
        height: 7px;
        background: #20c997;
        border-radius: 50%;
    }


    /* =========================================================
       KPI CARDS
    ========================================================= */

    .kpi-card {
        background: #fff;
        border: 0;
        border-radius: 17px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(15,23,42,.06);
        height: 100%;
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .kpi-number {
        font-size: 28px;
        font-weight: 800;
        color: #111827;
        line-height: 1;
    }

    .kpi-title {
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
    }

    .kpi-description {
        color: #9ca3af;
        font-size: 11px;
    }


    /* =========================================================
       SECTION HEADERS
    ========================================================= */

    .section-title {
        font-size: 16px;
        font-weight: 750;
        color: #111827;
        margin-bottom: 3px;
    }

    .section-subtitle {
        font-size: 11px;
        color: #9ca3af;
    }


    /* =========================================================
       QUICK ACTIONS
    ========================================================= */

    .quick-action {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px;
        border: 1px solid #eef0f4;
        border-radius: 13px;
        text-decoration: none;
        color: #374151;
        transition: all .2s ease;
        height: 100%;
        background: #fff;
    }

    .quick-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(15,23,42,.08);
        color: #0d6efd;
    }

    .quick-action-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .quick-action-title {
        font-size: 12px;
        font-weight: 700;
    }

    .quick-action-text {
        font-size: 10px;
        color: #9ca3af;
    }


    /* =========================================================
       TABLES
    ========================================================= */

    .dashboard-table {
        margin-bottom: 0;
    }

    .dashboard-table thead th {
        border: 0;
        background: #f8fafc;
        color: #6b7280;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 11px 13px;
    }

    .dashboard-table tbody td {
        padding: 12px 13px;
        border-color: #f1f3f5;
        font-size: 12px;
        vertical-align: middle;
    }

    .student-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #e9f2ff;
        color: #0d6efd;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
    }


    /* =========================================================
       MINI INFO CARDS
    ========================================================= */

    .overview-item {
        border: 1px solid #eef0f4;
        border-radius: 13px;
        padding: 14px;
        height: 100%;
        background: #fff;
    }

    .overview-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .overview-label {
        color: #9ca3af;
        font-size: 10px;
        font-weight: 600;
    }

    .overview-value {
        color: #111827;
        font-size: 18px;
        font-weight: 800;
    }


    /* =========================================================
       ACTIVITY
    ========================================================= */

    .activity-item {
        position: relative;
        display: flex;
        gap: 12px;
        padding: 12px 0;
    }

    .activity-icon {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-title {
        font-size: 12px;
        font-weight: 700;
        color: #374151;
    }

    .activity-description {
        font-size: 11px;
        color: #6b7280;
    }

    .activity-time {
        font-size: 10px;
        color: #9ca3af;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty-state {
        padding: 35px 15px;
        text-align: center;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 32px;
        display: block;
        margin-bottom: 9px;
    }


    /* =========================================================
       CHART AREA
    ========================================================= */

    .chart-container {
        position: relative;
        height: 285px;
    }

    .chart-container-small {
        position: relative;
        height: 250px;
    }


    /* =========================================================
       FOOTER
    ========================================================= */

    .dashboard-footer {
        background: #111827;
        color: #d1d5db;
        border-radius: 17px;
        padding: 20px;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 991.98px) {

        .chart-container,
        .chart-container-small {
            height: 250px;
        }
    }

    @media (max-width: 575.98px) {

        .welcome-card {
            padding: 20px !important;
        }

        .dashboard-topbar {
            padding: 12px;
        }

        .kpi-number {
            font-size: 24px;
        }
    }
</style>


<div class="admin-dashboard py-3 py-lg-4">

    <div class="container-fluid">

        {{-- =====================================================
             MAIN DASHBOARD CONTENT
             
             IMPORTANT:
             Sidebar is NOT included here.
             layouts.app already provides the main sidebar.
        ====================================================== --}}

        <div class="row">

            <div class="col-12">


                {{-- =================================================
                     TOP BAR
                ================================================== --}}

                <div class="dashboard-topbar mb-4">

                    <div class="d-flex align-items-center justify-content-between">

                        <div class="d-flex align-items-center gap-3">

                            <div>

                                <div class="fw-bold">
                                    Administrator Dashboard
                                </div>

                                <small class="text-muted">
                                    University Academic Management
                                </small>

                            </div>

                        </div>


                        <div class="d-flex align-items-center gap-2">

                            <div class="d-none d-md-block text-end me-2">

                                <div class="fw-semibold small">
                                    {{ auth()->user()->name }}
                                </div>

                                <div class="text-muted"
                                     style="font-size:10px;">
                                    Administrator
                                </div>

                            </div>


                            <button type="button"
                                    class="topbar-icon-btn position-relative">

                                <i class="bi bi-bell"></i>

                                @if(count($notifications) > 0)
                                    <span class="notification-dot"></span>
                                @endif

                            </button>


                            <div class="admin-avatar">

                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     WELCOME HEADER
                ================================================== --}}

                <div class="welcome-card p-4 mb-4">

                    <div class="welcome-content">

                        <div class="row align-items-center">

                            <div class="col-lg-8">

                                <div class="mb-2">

                                    <span class="system-status">

                                        <span class="system-status-dot"></span>

                                        System Online

                                    </span>

                                </div>


                                <h2 class="fw-bold mb-2">

                                    Welcome back,
                                    {{ auth()->user()->name }}

                                </h2>


                                <p class="mb-0 opacity-75">

                                    Manage university academic records,
                                    students, teachers, courses and grades
                                    from one central dashboard.

                                </p>

                            </div>


                            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                                <div class="small opacity-75">
                                    {{ now()->format('l') }}
                                </div>

                                <div class="fs-5 fw-bold">
                                    {{ now()->format('F d, Y') }}
                                </div>

                                <div class="mt-2">

                                    <span class="badge bg-light text-primary me-1">
                                        {{ $selectedAcademicYear }}
                                    </span>

                                    <span class="badge bg-light text-primary">
                                        {{ $selectedSemester }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     ACADEMIC FILTER
                ================================================== --}}

                <div class="dashboard-card bg-white mb-4">

                    <div class="card-body p-3">

                        <form method="GET"
                              action="{{ route('dashboard') }}">

                            <div class="row g-3 align-items-end">

                                <div class="col-lg-4 col-md-6">

                                    <label class="form-label small fw-semibold text-muted">

                                        <i class="bi bi-calendar3 me-1 text-primary"></i>

                                        Academic Year

                                    </label>


                                    <select name="academic_year"
                                            class="form-select">

                                        @forelse($academicYears as $year)

                                            <option value="{{ $year }}"
                                                {{ $selectedAcademicYear == $year ? 'selected' : '' }}>

                                                {{ $year }}

                                            </option>

                                        @empty

                                            <option value="{{ $selectedAcademicYear }}">
                                                {{ $selectedAcademicYear }}
                                            </option>

                                        @endforelse

                                    </select>

                                </div>


                                <div class="col-lg-4 col-md-6">

                                    <label class="form-label small fw-semibold text-muted">

                                        <i class="bi bi-book-half me-1 text-success"></i>

                                        Semester

                                    </label>


                                    <select name="semester"
                                            class="form-select">

                                        @forelse($semesters as $semester)

                                            <option value="{{ $semester }}"
                                                {{ $selectedSemester == $semester ? 'selected' : '' }}>

                                                {{ $semester }}

                                            </option>

                                        @empty

                                            <option value="{{ $selectedSemester }}">
                                                {{ $selectedSemester }}
                                            </option>

                                        @endforelse

                                    </select>

                                </div>


                                <div class="col-lg-4">

                                    <div class="d-flex gap-2 justify-content-lg-end">

                                        <button type="submit"
                                                class="btn btn-primary">

                                            <i class="bi bi-funnel-fill me-1"></i>

                                            Apply Filter

                                        </button>


                                        <a href="{{ route('dashboard') }}"
                                           class="btn btn-light border">

                                            <i class="bi bi-arrow-clockwise me-1"></i>

                                            Reset

                                        </a>


                                        @if(Route::has('dashboard.pdf'))

                                            <a href="{{ route('dashboard.pdf', [
                                                'academic_year' => $selectedAcademicYear,
                                                'semester' => $selectedSemester
                                            ]) }}"
                                               class="btn btn-outline-danger">

                                                <i class="bi bi-file-earmark-pdf"></i>

                                            </a>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>


                {{-- =================================================
                     KPI CARDS
                ================================================== --}}

                <div class="row g-3 mb-4">

                    {{-- Students --}}
                    <div class="col-xl col-md-6">

                        <div class="kpi-card">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <div class="kpi-title mb-2">
                                        Total Students
                                    </div>

                                    <div class="kpi-number">
                                        {{ number_format($students) }}
                                    </div>

                                    <div class="kpi-description mt-2">
                                        Registered students
                                    </div>

                                </div>


                                <div class="kpi-icon bg-primary-subtle text-primary">

                                    <i class="bi bi-people-fill"></i>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Teachers --}}
                    <div class="col-xl col-md-6">

                        <div class="kpi-card">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <div class="kpi-title mb-2">
                                        Total Teachers
                                    </div>

                                    <div class="kpi-number">
                                        {{ number_format($teachers) }}
                                    </div>

                                    <div class="kpi-description mt-2">
                                        Teaching staff
                                    </div>

                                </div>


                                <div class="kpi-icon bg-success-subtle text-success">

                                    <i class="bi bi-person-workspace"></i>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Courses --}}
                    <div class="col-xl col-md-6">

                        <div class="kpi-card">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <div class="kpi-title mb-2">
                                        Total Courses
                                    </div>

                                    <div class="kpi-number">
                                        {{ number_format($totalCourses) }}
                                    </div>

                                    <div class="kpi-description mt-2">
                                        Available courses
                                    </div>

                                </div>


                                <div class="kpi-icon bg-warning-subtle text-warning">

                                    <i class="bi bi-book-half"></i>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Grades --}}
                    <div class="col-xl col-md-6">

                        <div class="kpi-card">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <div class="kpi-title mb-2">
                                        Total Grades
                                    </div>

                                    <div class="kpi-number">
                                        {{ number_format($grades) }}
                                    </div>

                                    <div class="kpi-description mt-2">
                                        Current semester
                                    </div>

                                </div>


                                <div class="kpi-icon bg-danger-subtle text-danger">

                                    <i class="bi bi-award-fill"></i>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- GPA --}}
                    <div class="col-xl col-md-6">

                        <div class="kpi-card">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <div class="kpi-title mb-2">
                                        Average GPA
                                    </div>

                                    <div class="kpi-number">
                                        {{ number_format($averageGPA, 2) }}
                                    </div>

                                    <div class="kpi-description mt-2">
                                        Current semester
                                    </div>

                                </div>


                                <div class="kpi-icon bg-info-subtle text-info">

                                    <i class="bi bi-graph-up-arrow"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     QUICK ACTIONS
                ================================================== --}}

                <div class="dashboard-card bg-white mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div>

                                <div class="section-title">
                                    Quick Actions
                                </div>

                                <div class="section-subtitle">
                                    Frequently used administration tools
                                </div>

                            </div>

                            <i class="bi bi-lightning-charge-fill text-warning fs-4"></i>

                        </div>


                        <div class="row g-3">

                            <div class="col-xl-2 col-lg-4 col-md-6">

                                <a href="{{ route('students.create') }}"
                                   class="quick-action">

                                    <div class="quick-action-icon bg-primary-subtle text-primary">
                                        <i class="bi bi-person-plus-fill"></i>
                                    </div>

                                    <div>

                                        <div class="quick-action-title">
                                            Add Student
                                        </div>

                                        <div class="quick-action-text">
                                            Register student
                                        </div>

                                    </div>

                                </a>

                            </div>


                            <div class="col-xl-2 col-lg-4 col-md-6">

                                <a href="{{ route('teachers.create') }}"
                                   class="quick-action">

                                    <div class="quick-action-icon bg-success-subtle text-success">
                                        <i class="bi bi-person-plus"></i>
                                    </div>

                                    <div>

                                        <div class="quick-action-title">
                                            Add Teacher
                                        </div>

                                        <div class="quick-action-text">
                                            Register teacher
                                        </div>

                                    </div>

                                </a>

                            </div>


                            <div class="col-xl-2 col-lg-4 col-md-6">

                                <a href="{{ route('courses.create') }}"
                                   class="quick-action">

                                    <div class="quick-action-icon bg-warning-subtle text-warning">
                                        <i class="bi bi-journal-plus"></i>
                                    </div>

                                    <div>

                                        <div class="quick-action-title">
                                            Add Course
                                        </div>

                                        <div class="quick-action-text">
                                            Create course
                                        </div>

                                    </div>

                                </a>

                            </div>


                            <div class="col-xl-2 col-lg-4 col-md-6">

                                <a href="{{ route('grades.create') }}"
                                   class="quick-action">

                                    <div class="quick-action-icon bg-danger-subtle text-danger">
                                        <i class="bi bi-award-fill"></i>
                                    </div>

                                    <div>

                                        <div class="quick-action-title">
                                            Add Grade
                                        </div>

                                        <div class="quick-action-text">
                                            Record grade
                                        </div>

                                    </div>

                                </a>

                            </div>


                            @if(Route::has('course-offerings.index'))

                                <div class="col-xl-2 col-lg-4 col-md-6">

                                    <a href="{{ route('course-offerings.index') }}"
                                       class="quick-action">

                                        <div class="quick-action-icon bg-info-subtle text-info">
                                            <i class="bi bi-journal-check"></i>
                                        </div>

                                        <div>

                                            <div class="quick-action-title">
                                                Offerings
                                            </div>

                                            <div class="quick-action-text">
                                                Course offerings
                                            </div>

                                        </div>

                                    </a>

                                </div>

                            @endif


                            @if(Route::has('reports.students'))

                                <div class="col-xl-2 col-lg-4 col-md-6">

                                    <a href="{{ route('reports.students') }}"
                                       class="quick-action">

                                        <div class="quick-action-icon bg-dark-subtle text-dark">
                                            <i class="bi bi-file-earmark-bar-graph-fill"></i>
                                        </div>

                                        <div>

                                            <div class="quick-action-title">
                                                Reports
                                            </div>

                                            <div class="quick-action-text">
                                                View reports
                                            </div>

                                        </div>

                                    </a>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     SYSTEM OVERVIEW
                ================================================== --}}

                <div class="dashboard-card bg-white mb-4">

                    <div class="card-body p-4">

                        <div class="mb-3">

                            <div class="section-title">
                                System Overview
                            </div>

                            <div class="section-subtitle">
                                Current academic system status
                            </div>

                        </div>


                        <div class="row g-3">

                            <div class="col-xl-2 col-md-4 col-6">

                                <div class="overview-item">

                                    <div class="overview-icon bg-primary-subtle text-primary mb-2">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>

                                    <div class="overview-label">
                                        Academic Year
                                    </div>

                                    <div class="overview-value">
                                        {{ $selectedAcademicYear }}
                                    </div>

                                </div>

                            </div>


                            <div class="col-xl-2 col-md-4 col-6">

                                <div class="overview-item">

                                    <div class="overview-icon bg-success-subtle text-success mb-2">
                                        <i class="bi bi-calendar2-week"></i>
                                    </div>

                                    <div class="overview-label">
                                        Semester
                                    </div>

                                    <div class="overview-value"
                                         style="font-size:14px;">

                                        {{ $selectedSemester }}

                                    </div>

                                </div>

                            </div>


                            <div class="col-xl-2 col-md-4 col-6">

                                <div class="overview-item">

                                    <div class="overview-icon bg-warning-subtle text-warning mb-2">
                                        <i class="bi bi-building"></i>
                                    </div>

                                    <div class="overview-label">
                                        Departments
                                    </div>

                                    <div class="overview-value">
                                        {{ \App\Models\Department::count() }}
                                    </div>

                                </div>

                            </div>


                            <div class="col-xl-2 col-md-4 col-6">

                                <div class="overview-item">

                                    <div class="overview-icon bg-info-subtle text-info mb-2">
                                        <i class="bi bi-diagram-3"></i>
                                    </div>

                                    <div class="overview-label">
                                        Programs
                                    </div>

                                    <div class="overview-value">
                                        {{ \App\Models\Program::count() }}
                                    </div>

                                </div>

                            </div>


                            <div class="col-xl-2 col-md-4 col-6">

                                <div class="overview-item">

                                    <div class="overview-icon bg-danger-subtle text-danger mb-2">
                                        <i class="bi bi-collection"></i>
                                    </div>

                                    <div class="overview-label">
                                        Sections
                                    </div>

                                    <div class="overview-value">

                                        @if(class_exists(\App\Models\Section::class))

                                            {{ \App\Models\Section::count() }}

                                        @else

                                            0

                                        @endif

                                    </div>

                                </div>

                            </div>


                            <div class="col-xl-2 col-md-4 col-6">

                                <div class="overview-item">

                                    <div class="overview-icon bg-secondary-subtle text-secondary mb-2">
                                        <i class="bi bi-buildings"></i>
                                    </div>

                                    <div class="overview-label">
                                        Campuses
                                    </div>

                                    <div class="overview-value">
                                        1
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     RECENT STUDENTS / RECENT GRADES
                ================================================== --}}

                <div class="row g-4 mb-4">

                    {{-- Recent Students --}}

                    <div class="col-xl-6">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-0">

                                <div class="p-4 pb-3 d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="section-title">
                                            Recent Students
                                        </div>

                                        <div class="section-subtitle">
                                            Latest student registrations
                                        </div>

                                    </div>


                                    <a href="{{ route('students.index') }}"
                                       class="btn btn-sm btn-light border">

                                        View All

                                    </a>

                                </div>


                                <div class="table-responsive">

                                    <table class="table dashboard-table">

                                        <thead>

                                            <tr>
                                                <th>Student</th>
                                                <th>ID</th>
                                                <th>Date</th>
                                            </tr>

                                        </thead>


                                        <tbody>

                                            @forelse($recentStudents as $student)

                                                <tr>

                                                    <td>

                                                        <div class="d-flex align-items-center gap-2">

                                                            <div class="student-avatar">

                                                                {{ strtoupper(substr($student->name, 0, 1)) }}

                                                            </div>


                                                            <div>

                                                                <div class="fw-semibold">
                                                                    {{ $student->name }}
                                                                </div>

                                                                <small class="text-muted">
                                                                    Student
                                                                </small>

                                                            </div>

                                                        </div>

                                                    </td>


                                                    <td>

                                                        <span class="badge bg-primary-subtle text-primary">

                                                            {{ $student->student_id }}

                                                        </span>

                                                    </td>


                                                    <td>

                                                        <small class="text-muted">

                                                            {{ optional($student->created_at)->format('M d, Y') ?? '-' }}

                                                        </small>

                                                    </td>

                                                </tr>

                                            @empty

                                                <tr>

                                                    <td colspan="3">

                                                        <div class="empty-state">

                                                            <i class="bi bi-people"></i>

                                                            No students registered yet.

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


                    {{-- Recent Grades --}}

                    <div class="col-xl-6">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-0">

                                <div class="p-4 pb-3 d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="section-title">
                                            Recent Grades
                                        </div>

                                        <div class="section-subtitle">
                                            Latest academic grade records
                                        </div>

                                    </div>


                                    <a href="{{ route('grades.index') }}"
                                       class="btn btn-sm btn-light border">

                                        View All

                                    </a>

                                </div>


                                <div class="table-responsive">

                                    <table class="table dashboard-table">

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

                                                        <div class="fw-semibold">

                                                            {{ $grade->student->name ?? '-' }}

                                                        </div>

                                                    </td>


                                                    <td>

                                                        <small class="text-muted">

                                                            {{ $grade->course->course_code ?? '' }}

                                                        </small>

                                                        <div>

                                                            {{ $grade->course->course_name ?? '-' }}

                                                        </div>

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

                                                    <td colspan="3">

                                                        <div class="empty-state">

                                                            <i class="bi bi-award"></i>

                                                            No grades recorded for this semester.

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


                {{-- =================================================
                     CHARTS
                ================================================== --}}

                <div class="row g-4 mb-4">

                    {{-- System Overview Chart --}}

                    <div class="col-xl-7">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>

                                        <div class="section-title">
                                            System Overview
                                        </div>

                                        <div class="section-subtitle">
                                            Students, teachers, courses and grades
                                        </div>

                                    </div>


                                    <span class="badge bg-success-subtle text-success">
                                        Live
                                    </span>

                                </div>


                                <div class="chart-container">

                                    <canvas id="overviewChart"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Grade Distribution --}}

                    <div class="col-xl-5">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>

                                        <div class="section-title">
                                            Grade Distribution
                                        </div>

                                        <div class="section-subtitle">
                                            Current semester
                                        </div>

                                    </div>


                                    <i class="bi bi-pie-chart-fill text-success"></i>

                                </div>


                                <div class="chart-container-small">

                                    <canvas id="gradeChart"></canvas>

                                </div>


                                @if($grades == 0)

                                    <div class="text-center text-muted small mt-2">

                                        No grade data available for the selected semester.

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     GPA DISTRIBUTION
                ================================================== --}}

                <div class="dashboard-card bg-white mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div>

                                <div class="section-title">
                                    GPA Distribution
                                </div>

                                <div class="section-subtitle">
                                    Student performance across GPA ranges
                                </div>

                            </div>


                            <span class="badge bg-primary-subtle text-primary">

                                {{ $studentCountWithGrades ?? 0 }} Students

                            </span>

                        </div>


                        <div class="chart-container">

                            <canvas id="gpaChart"></canvas>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     ENROLLMENT TRENDS
                ================================================== --}}

                <div class="dashboard-card bg-white mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div>

                                <div class="section-title">
                                    Enrollment Trends
                                </div>

                                <div class="section-subtitle">
                                    Student enrollment activity over time
                                </div>

                            </div>


                            <span class="badge bg-info-subtle text-info">
                                Academic Trend
                            </span>

                        </div>


                        <div class="chart-container">

                            <canvas id="enrollmentChart"></canvas>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     GPA SUMMARY / APPROVAL
                ================================================== --}}

                <div class="row g-4 mb-4">

                    <div class="col-xl-8">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="section-title mb-1">
                                    Academic Performance Summary
                                </div>

                                <div class="section-subtitle mb-4">
                                    Current selected academic period
                                </div>


                                <div class="row g-3">

                                    <div class="col-md-4">

                                        <div class="overview-item">

                                            <div class="overview-icon bg-info-subtle text-info mb-2">
                                                <i class="bi bi-star-fill"></i>
                                            </div>

                                            <div class="overview-label">
                                                Highest GPA
                                            </div>

                                            <div class="overview-value">
                                                {{ number_format($highestGPA, 2) }}
                                            </div>

                                        </div>

                                    </div>


                                    <div class="col-md-4">

                                        <div class="overview-item">

                                            <div class="overview-icon bg-success-subtle text-success mb-2">
                                                <i class="bi bi-graph-up"></i>
                                            </div>

                                            <div class="overview-label">
                                                Average GPA
                                            </div>

                                            <div class="overview-value">
                                                {{ number_format($averageGPA, 2) }}
                                            </div>

                                        </div>

                                    </div>


                                    <div class="col-md-4">

                                        <div class="overview-item">

                                            <div class="overview-icon bg-secondary-subtle text-secondary mb-2">
                                                <i class="bi bi-graph-down"></i>
                                            </div>

                                            <div class="overview-label">
                                                Lowest GPA
                                            </div>

                                            <div class="overview-value">
                                                {{ number_format($lowestGPA, 2) }}
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-xl-4">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="section-title mb-1">
                                    Grade Approval
                                </div>

                                <div class="section-subtitle mb-4">
                                    Current semester status
                                </div>


                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-muted small">
                                        Approved
                                    </span>

                                    <strong class="text-success">
                                        {{ $approvedGrades }}
                                    </strong>

                                </div>


                                <div class="progress mb-3"
                                     style="height:8px;">

                                    <div class="progress-bar bg-success"
                                         style="width:
                                            {{ $grades > 0 ? ($approvedGrades / $grades) * 100 : 0 }}%">
                                    </div>

                                </div>


                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-muted small">
                                        Pending
                                    </span>

                                    <strong class="text-warning">
                                        {{ $pendingGrades }}
                                    </strong>

                                </div>


                                @if(Route::has('grades.pending'))

                                    <a href="{{ route('grades.pending') }}"
                                       class="btn btn-outline-primary btn-sm w-100">

                                        <i class="bi bi-check2-circle me-1"></i>

                                        Review Grades

                                    </a>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     TOP STUDENTS / TOP COURSES
                ================================================== --}}

                <div class="row g-4 mb-4">

                    {{-- Top Students --}}

                    <div class="col-xl-6">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-0">

                                <div class="p-4 pb-3">

                                    <div class="section-title">
                                        Top Performing Students
                                    </div>

                                    <div class="section-subtitle">
                                        Highest current-semester GPA
                                    </div>

                                </div>


                                <div class="table-responsive">

                                    <table class="table dashboard-table">

                                        <thead>

                                            <tr>
                                                <th>#</th>
                                                <th>Student</th>
                                                <th>ID</th>
                                                <th>GPA</th>
                                            </tr>

                                        </thead>


                                        <tbody>

                                            @forelse($topStudents as $student)

                                                <tr>

                                                    <td>

                                                        <span class="fw-bold text-primary">

                                                            {{ $loop->iteration }}

                                                        </span>

                                                    </td>


                                                    <td>

                                                        <div class="fw-semibold">

                                                            {{ $student->name }}

                                                        </div>

                                                    </td>


                                                    <td>

                                                        <small class="text-muted">

                                                            {{ $student->student_id }}

                                                        </small>

                                                    </td>


                                                    <td>

                                                        <span class="badge bg-success">

                                                            {{ number_format(
                                                                $student->calculateGPA(
                                                                    $selectedAcademicYear,
                                                                    $selectedSemester
                                                                ),
                                                                2
                                                            ) }}

                                                        </span>

                                                    </td>

                                                </tr>

                                            @empty

                                                <tr>

                                                    <td colspan="4">

                                                        <div class="empty-state">

                                                            <i class="bi bi-trophy"></i>

                                                            No GPA records available.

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


{{-- Top Courses --}}

<div class="col-xl-6">

    <div class="dashboard-card bg-white h-100">

        <div class="card-body p-0">

            <div class="p-4 pb-3">

                <div class="section-title">
                    Top Courses by Enrollment
                </div>

                <div class="section-subtitle">
                    Courses with the highest number of enrolled students
                </div>

            </div>


            <div class="table-responsive">

                <table class="table dashboard-table">

                    <thead>

                        <tr>
                            <th>Course</th>
                            <th>Students</th>
                            <th>Avg. Score</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($topCourses as $course)

                            <tr>

                                <td>

                                    <span class="fw-semibold">
                                        {{ $course->course_code }}
                                    </span>

                                    <div class="small text-muted">
                                        {{ $course->course_name }}
                                    </div>

                                </td>


                                <td>

                                    <span class="fw-semibold">
                                        {{ $course->enrollment_count }}
                                    </span>

                                </td>


                                <td>

                                    <span class="badge bg-primary">

                                        {{ number_format(
                                            $course->average_score,
                                            1
                                        ) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3">

                                    <div class="empty-state">

                                        <i class="bi bi-book"></i>

                                        No course enrollment data available.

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


                {{-- =================================================
                     RECENT ACTIVITIES / NOTIFICATIONS
                ================================================== --}}

                <div class="row g-4 mb-4">

                    {{-- Activities --}}

                    <div class="col-xl-8">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="section-title">
                                    Recent Activities
                                </div>

                                <div class="section-subtitle mb-2">
                                    Latest system activities
                                </div>


                                @forelse($recentActivities as $activity)

                                    <div class="activity-item">

                                        <div class="activity-icon bg-{{ $activity['color'] }}-subtle text-{{ $activity['color'] }}">

                                            <i class="bi {{ $activity['icon'] }}"></i>

                                        </div>


                                        <div class="flex-grow-1">

                                            <div class="activity-title">
                                                {{ $activity['title'] }}
                                            </div>

                                            <div class="activity-description">
                                                {{ $activity['description'] }}
                                            </div>

                                            <div class="activity-time">
                                                {{ $activity['time']->diffForHumans() }}
                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div class="empty-state">

                                        <i class="bi bi-clock-history"></i>

                                        No recent activities available.

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </div>


                    {{-- Notifications --}}

                    <div class="col-xl-4">

                        <div class="dashboard-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>

                                        <div class="section-title">
                                            Notifications
                                        </div>

                                        <div class="section-subtitle">
                                            System alerts
                                        </div>

                                    </div>

                                    <i class="bi bi-bell-fill text-warning"></i>

                                </div>


                                @forelse($notifications as $note)

                                    <div class="alert alert-{{ $note['type'] }} py-2 px-3 small">

                                        <i class="bi {{ $note['icon'] }} me-1"></i>

                                        {{ $note['message'] }}

                                    </div>

                                @empty

                                    <div class="alert alert-success small mb-0">

                                        <i class="bi bi-check-circle-fill me-1"></i>

                                        No new notifications.

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     ACADEMIC STATUS
                ================================================== --}}

                <div class="dashboard-card bg-white mb-4">

                    <div class="card-body p-4">

                        <div class="section-title mb-1">
                            Academic Status
                        </div>

                        <div class="section-subtitle mb-4">
                            Current academic cycle and registration status
                        </div>


                        <div class="row g-3">

                            <div class="col-md-3">

                                <div class="overview-item">

                                    <div class="overview-label">
                                        Academic Year
                                    </div>

                                    <div class="overview-value">
                                        {{ $currentAcademicYear }}
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-3">

                                <div class="overview-item">

                                    <div class="overview-label">
                                        Current Semester
                                    </div>

                                    <div class="overview-value"
                                         style="font-size:14px;">

                                        {{ $currentSemester }}

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-3">

                                <div class="overview-item">

                                    <div class="overview-label">
                                        Registration
                                    </div>

                                    <div class="mt-2">

                                        <span class="badge bg-success">

                                            {{ $registrationStatus }}

                                        </span>

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-3">

                                <div class="overview-item">

                                    <div class="overview-label">
                                        Grade Submission
                                    </div>

                                    <div class="mt-2">

                                        <span class="badge
                                            {{ $pendingGrades > 0
                                                ? 'bg-warning text-dark'
                                                : 'bg-success'
                                            }}">

                                            {{ $gradeSubmissionStatus }}

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     FOOTER
                ================================================== --}}

                <footer class="dashboard-footer">

                    <div class="row align-items-center">

                        <div class="col-md-7">

                           <div class="fw-bold mb-1">
                            Web-Based Grade Management System
                        </div>

                            <div class="small text-secondary">
                                Professional Web-Based Grade Management System
                            </div>

                        </div>


                        <div class="col-md-5 text-md-end mt-3 mt-md-0">

                            <div class="small text-secondary">
                                © {{ date('Y') }} Web-Based Grade Management System
                            </div>

                            <div class="small text-secondary">
                                Administrator Portal · v1.0
                            </div>

                        </div>

                    </div>

                </footer>

            </div>

        </div>

    </div>

</div>


{{-- =============================================================
     CHART.JS
============================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       EXISTING DATA — PRESERVED
    ========================================================= */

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


    /* =========================================================
       CHART DEFAULTS
    ========================================================= */

    Chart.defaults.font.family =
        "Segoe UI, Arial, sans-serif";

    Chart.defaults.font.size = 12;

    Chart.defaults.color = "#6b7280";

    Chart.defaults.plugins.legend.position = "bottom";

    Chart.defaults.plugins.legend.labels.usePointStyle = true;


    /* =========================================================
       SYSTEM OVERVIEW
    ========================================================= */

    const overviewCanvas =
        document.getElementById('overviewChart');

    if (overviewCanvas) {

        new Chart(
            overviewCanvas,
            {

                type: 'bar',

                data: {

                    labels: overviewLabels,

                    datasets: [

                        {

                            label: 'Records',

                            data: overviewValues,

                            backgroundColor: [

                                '#0d6efd',
                                '#198754',
                                '#ffc107',
                                '#dc3545'

                            ],

                            borderRadius: 8,

                            borderWidth: 0

                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            display: false
                        }

                    },

                    scales: {

                        x: {

                            grid: {
                                display: false
                            }

                        },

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


    /* =========================================================
       GRADE DISTRIBUTION
    ========================================================= */

    const gradeCanvas =
        document.getElementById('gradeChart');

    if (gradeCanvas) {

        const gradeTotal =
            gradeValues.reduce(
                (sum, value) =>
                    sum + Number(value),
                0
            );


        if (gradeTotal === 0) {

            new Chart(
                gradeCanvas,
                {

                    type: 'doughnut',

                    data: {

                        labels: ['No Grade Data'],

                        datasets: [

                            {

                                data: [1],

                                backgroundColor: [
                                    '#e9ecef'
                                ],

                                borderWidth: 0

                            }

                        ]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        cutout: '68%',

                        plugins: {

                            legend: {
                                display: false
                            },

                            tooltip: {
                                enabled: false
                            }

                        }

                    }

                }
            );

        } else {

            new Chart(
                gradeCanvas,
                {

                    type: 'doughnut',

                    data: {

                        labels: gradeLabels,

                        datasets: [

                            {

                                data: gradeValues,

                                backgroundColor: [

                                    '#198754',
                                    '#20c997',
                                    '#0dcaf0',
                                    '#0d6efd',
                                    '#6f42c1',
                                    '#6610f2',
                                    '#fd7e14',
                                    '#ffc107',
                                    '#ffca2c',
                                    '#6c757d',
                                    '#dc3545'

                                ],

                                borderWidth: 2,

                                borderColor: '#fff'

                            }

                        ]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        cutout: '65%',

                        plugins: {

                            legend: {

                                position: 'bottom',

                                labels: {

                                    boxWidth: 10,

                                    padding: 10

                                }

                            }

                        }

                    }

                }
            );

        }

    }


    /* =========================================================
       GPA DISTRIBUTION
    ========================================================= */

    const gpaCanvas =
        document.getElementById('gpaChart');

    if (gpaCanvas) {

        new Chart(
            gpaCanvas,
            {

                type: 'bar',

                data: {

                    labels: gpaLabels,

                    datasets: [

                        {

                            label: 'Students',

                            data: gpaValues,

                            backgroundColor: '#0d6efd',

                            borderRadius: 8,

                            borderWidth: 0,

                            maxBarThickness: 60

                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            display: false
                        }

                    },

                    scales: {

                        x: {

                            grid: {
                                display: false
                            }

                        },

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


/* =========================================================
   ENROLLMENT TRENDS

   Real enrollment data from student_course pivot table.
========================================================= */

const enrollmentCanvas =
    document.getElementById('enrollmentChart');

if (enrollmentCanvas) {

    new Chart(
        enrollmentCanvas,
        {

            type: 'line',

            data: {

                labels: @json($enrollmentTrendLabels),

                datasets: [

                    {

                        label: 'Student Enrollment',

                        data: @json($enrollmentTrendValues),

                        borderColor: '#0d6efd',

                        backgroundColor:
                            'rgba(13,110,253,.10)',

                        fill: true,

                        tension: .4,

                        pointRadius: 4,

                        pointHoverRadius: 7

                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    x: {

                        grid: {
                            display: false
                        }

                    },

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

});

</script>

@endsection