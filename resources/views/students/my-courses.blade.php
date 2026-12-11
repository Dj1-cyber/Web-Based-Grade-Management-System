@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between
                align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-primary mb-1">

                <i class="bi bi-book-half me-2"></i>

                My Courses

            </h2>

            <p class="text-muted mb-0">

                View the courses assigned to you for the selected
                academic period.

            </p>

        </div>

    </div>


    {{-- =========================================================
        STUDENT INFORMATION
    ========================================================== --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <div class="d-flex align-items-center gap-3">

                        <div class="student-icon">

                            <i class="bi bi-person-fill"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">

                                {{ $student->name }}

                            </h5>

                            <div class="text-muted">

                                Student ID:

                                <strong>

                                    {{ $student->student_id }}

                                </strong>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <span class="badge bg-primary fs-6 px-3 py-2">

                        {{ $totalCourses }}

                        Course{{ $totalCourses != 1 ? 's' : '' }}

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        ACADEMIC PERIOD FILTER
    ========================================================== --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-dark text-white border-0">

            <h5 class="mb-0">

                <i class="bi bi-funnel-fill me-2"></i>

                Academic Period

            </h5>

        </div>


        <div class="card-body">

            <form method="GET"
                  action="{{ route('students.my-courses') }}">

                <div class="row g-3 align-items-end">

                    {{-- Academic Year --}}

                    <div class="col-md-5">

                        <label class="form-label fw-semibold">

                            Academic Year

                        </label>

                        <select
                            name="academic_year"
                            class="form-select"
                            required
                        >

                            <option value="2025"
                                {{ $academicYear == '2025' ? 'selected' : '' }}>

                                2025

                            </option>

                            <option value="2026"
                                {{ $academicYear == '2026' ? 'selected' : '' }}>

                                2026

                            </option>

                            <option value="2027"
                                {{ $academicYear == '2027' ? 'selected' : '' }}>

                                2027

                            </option>

                        </select>

                    </div>


                    {{-- Semester --}}

                    <div class="col-md-5">

                        <label class="form-label fw-semibold">

                            Semester

                        </label>

                        <select
                            name="semester"
                            class="form-select"
                            required
                        >

                            <option value="Semester I"
                                {{ $semester == 'Semester I' ? 'selected' : '' }}>

                                Semester I

                            </option>

                            <option value="Semester II"
                                {{ $semester == 'Semester II' ? 'selected' : '' }}>

                                Semester II

                            </option>

                        </select>

                    </div>


                    {{-- Filter Button --}}

                    <div class="col-md-2">

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >

                            <i class="bi bi-funnel me-1"></i>

                            Filter

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- =========================================================
        CURRENT ACADEMIC PERIOD
    ========================================================== --}}

    <div class="alert alert-info border-0 shadow-sm mb-4">

        <div class="d-flex align-items-center gap-2">

            <i class="bi bi-calendar3 fs-5"></i>

            <div>

                <strong>
                    Current Academic Period:
                </strong>

                {{ $academicYear }}

                -

                {{ $semester }}

            </div>

        </div>

    </div>


    {{-- =========================================================
        SUMMARY CARDS
    ========================================================== --}}

    <div class="row g-4 mb-4">


        {{-- TOTAL COURSES --}}

        <div class="col-xl-6 col-md-6">

            <div class="card summary-card
                        border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <div>

                            <div class="text-muted small fw-semibold">

                                TOTAL COURSES

                            </div>

                            <h2 class="fw-bold mb-0 mt-1">

                                {{ $totalCourses }}

                            </h2>

                        </div>


                        <div class="summary-icon courses-icon">

                            <i class="bi bi-book-fill"></i>

                        </div>

                    </div>

                    <div class="text-muted small mt-3">

                        Courses enrolled for this academic period.

                    </div>

                </div>

            </div>

        </div>


        {{-- TOTAL CREDITS --}}

        <div class="col-xl-6 col-md-6">

            <div class="card summary-card
                        border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <div>

                            <div class="text-muted small fw-semibold">

                                TOTAL CREDIT HOURS

                            </div>

                            <h2 class="fw-bold mb-0 mt-1">

                                {{ $totalCredits }}

                            </h2>

                        </div>


                        <div class="summary-icon credits-icon">

                            <i class="bi bi-award-fill"></i>

                        </div>

                    </div>

                    <div class="text-muted small mt-3">

                        Total credit hours for this academic period.

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        COURSE LIST HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between
                align-items-center mb-3 flex-wrap gap-2">

        <div>

            <h4 class="fw-bold mb-1">

                My Enrolled Courses

            </h4>

            <p class="text-muted mb-0">

                {{ $academicYear }} - {{ $semester }}

            </p>

        </div>


        @if($courses->count() > 0)

            <span class="badge bg-success px-3 py-2">

                <i class="bi bi-check-circle-fill me-1"></i>

                {{ $courses->count() }} Enrolled

            </span>

        @endif

    </div>


    {{-- =========================================================
        COURSE LIST
    ========================================================== --}}

    @if($courses->count() > 0)

        <div class="row g-4">

            @foreach($courses as $course)

                <div class="col-xl-4 col-lg-6 col-md-6">

                    <div class="card course-card
                                border-0 shadow-sm h-100">

                        <div class="card-body p-4">


                            {{-- Course Icon + Credits --}}

                            <div class="d-flex
                                        justify-content-between
                                        align-items-start
                                        mb-3">

                                <div class="course-icon">

                                    <i class="bi bi-book-fill"></i>

                                </div>


                                <span class="badge bg-primary">

                                    {{ $course->credit_hours }}

                                    Credit
                                    {{ $course->credit_hours != 1 ? 'Hours' : 'Hour' }}

                                </span>

                            </div>


                            {{-- Course Code --}}

                            <div class="text-primary
                                        fw-bold mb-1">

                                {{ $course->course_code }}

                            </div>


                            {{-- Course Name --}}

                            <h5 class="fw-bold mb-3">

                                {{ $course->course_name }}

                            </h5>


                            {{-- Course Information --}}

                            <div class="course-info">

                                <div class="d-flex
                                            align-items-center
                                            text-muted
                                            small">

                                    <i class="bi bi-check-circle-fill
                                              text-success me-2"></i>

                                    Enrolled Course

                                </div>


                                <div class="d-flex
                                            align-items-center
                                            text-muted
                                            small mt-2">

                                    <i class="bi bi-calendar3
                                              text-primary me-2"></i>

                                    {{ $academicYear }} -
                                    {{ $semester }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        {{-- =====================================================
            NO COURSES
        ====================================================== --}}

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <div class="empty-icon mb-3">

                    <i class="bi bi-book"></i>

                </div>


                <h5 class="fw-bold text-muted">

                    No Courses Enrolled

                </h5>


                <p class="text-muted mb-2">

                    You currently have no courses enrolled for:

                </p>


                <div class="fw-bold text-primary">

                    {{ $academicYear }} - {{ $semester }}

                </div>


                <p class="text-muted mt-3 mb-0">

                    Please contact the Registrar if you believe
                    this information is incorrect.

                </p>

            </div>

        </div>

    @endif

</div>


{{-- =============================================================
    PAGE STYLES
============================================================= --}}

<style>

.student-icon {

    width:55px;

    height:55px;

    border-radius:14px;

    background:#e7f0ff;

    color:#2563eb;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:24px;

}


.summary-card {

    border-radius:16px;

    transition:
        transform .25s ease,
        box-shadow .25s ease;

}


.summary-card:hover {

    transform:translateY(-3px);

    box-shadow:0 10px 25px rgba(0,0,0,.08) !important;

}


.summary-icon {

    width:52px;

    height:52px;

    border-radius:14px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:22px;

}


.courses-icon {

    background:#e7f0ff;

    color:#2563eb;

}


.credits-icon {

    background:#e8f8ef;

    color:#198754;

}


.course-card {

    border-radius:16px;

    transition:
        transform .25s ease,
        box-shadow .25s ease;

}


.course-card:hover {

    transform:translateY(-5px);

    box-shadow:0 12px 30px rgba(0,0,0,.10) !important;

}


.course-icon {

    width:48px;

    height:48px;

    border-radius:12px;

    background:#eef4ff;

    color:#2563eb;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:21px;

}


.course-info {

    border-top:1px solid #eee;

    padding-top:12px;

}


.empty-icon {

    width:70px;

    height:70px;

    border-radius:50%;

    background:#f1f3f5;

    color:#6c757d;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

    margin:auto;

}

</style>

@endsection