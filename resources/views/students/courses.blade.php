@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-primary mb-1">
                Student Course Enrollment
            </h2>

            <p class="text-muted mb-0">
                Assign courses for a specific academic year and semester.
            </p>

        </div>

        <div>

            <a href="{{ route('students.index') }}"
               class="btn btn-secondary">

                ← Back to Students

            </a>

        </div>

    </div>


    {{-- =========================================================
        SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =========================================================
        VALIDATION ERRORS
    ========================================================== --}}

    @if($errors->any())

        <div class="alert alert-danger shadow-sm">

            <strong>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
        STUDENT INFORMATION
    ========================================================== --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                <i class="bi bi-person-circle me-2"></i>

                Student Information

            </h5>

        </div>


        <div class="card-body">

            <div class="row g-4">

                {{-- Student ID --}}

                <div class="col-md-4">

                    <small class="text-muted d-block mb-1">
                        Student ID
                    </small>

                    <span class="badge bg-dark fs-6">

                        {{ $student->student_id }}

                    </span>

                </div>


                {{-- Student Name --}}

                <div class="col-md-4">

                    <small class="text-muted d-block mb-1">
                        Student Name
                    </small>

                    <h5 class="fw-bold mb-0">

                        {{ $student->name }}

                    </h5>

                </div>


                {{-- Email --}}

                <div class="col-md-4">

                    <small class="text-muted d-block mb-1">
                        Email
                    </small>

                    <span class="text-muted">

                        {{ $student->email ?? '-' }}

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        ACADEMIC YEAR & SEMESTER FILTER
    ========================================================== --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                <i class="bi bi-funnel-fill me-2"></i>

                Academic Period

            </h5>

        </div>


        <div class="card-body">

            <form method="GET"
                  action="{{ route('students.courses', $student) }}">

                <div class="row g-3 align-items-end">

                    {{-- Academic Year --}}

                    <div class="col-md-5">

                        <label class="form-label fw-semibold">

                            Academic Year

                        </label>

                        <select name="academic_year"
                                class="form-select">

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

                        <select name="semester"
                                class="form-select">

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

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-search me-1"></i>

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

    <div class="alert alert-info shadow-sm">

        <div class="d-flex align-items-center gap-2">

            <i class="bi bi-calendar3 fs-5"></i>

            <div>

                <strong>
                    Enrollment Period:
                </strong>

                {{ $academicYear }}

                -

                {{ $semester }}

            </div>

        </div>

    </div>


    {{-- =========================================================
        COURSE ENROLLMENT FORM
    ========================================================== --}}

    <form method="POST"
          action="{{ route('students.courses.update', $student) }}">

        @csrf

        @method('PUT')


        {{-- Keep Academic Year --}}

        <input type="hidden"
               name="academic_year"
               value="{{ $academicYear }}">


        {{-- Keep Semester --}}

        <input type="hidden"
               name="semester"
               value="{{ $semester }}">


        <div class="card shadow border-0">

            {{-- =================================================
                CARD HEADER
            ================================================== --}}

            <div class="card-header bg-success text-white">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2">

                    <div>

                        <h5 class="mb-1">

                            <i class="bi bi-book-half me-2"></i>

                            Available Courses

                        </h5>

                        <small class="opacity-75">

                            Select courses for
                            {{ $academicYear }} -
                            {{ $semester }}

                        </small>

                    </div>


                    <div>

                        <span class="badge bg-light text-dark">

                            {{ $courses->count() }} Courses

                        </span>

                    </div>

                </div>

            </div>


            {{-- =================================================
                CARD BODY
            ================================================== --}}

            <div class="card-body">


                {{-- =============================================
                    SELECT ALL / DESELECT ALL
                ============================================== --}}

                <div class="d-flex justify-content-between
                            align-items-center mb-3 flex-wrap gap-2">

                    <div>

                        <strong>
                            Course Selection
                        </strong>

                        <div class="text-muted small">

                            Courses already enrolled for this
                            academic period are checked.

                        </div>

                    </div>


                    <div class="d-flex gap-2">

                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                id="selectAllCourses">

                            <i class="bi bi-check2-square me-1"></i>

                            Select All

                        </button>


                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                id="deselectAllCourses">

                            <i class="bi bi-square me-1"></i>

                            Deselect All

                        </button>

                    </div>

                </div>


                {{-- =============================================
                    COURSE LIST
                ============================================== --}}

                @if($courses->count() > 0)

                    <div class="row g-3">

                        @foreach($courses as $course)

                            @php

                                $isAssigned =
                                    in_array(
                                        $course->id,
                                        $enrolledCourseIds
                                    );

                            @endphp


                            <div class="col-xl-4 col-lg-6 col-md-6">

                                <div class="course-option border rounded-3 p-3 h-100
                                            {{ $isAssigned ? 'border-success bg-light' : '' }}">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input course-checkbox"
                                            type="checkbox"
                                            name="courses[]"
                                            value="{{ $course->id }}"
                                            id="course_{{ $course->id }}"
                                            {{ $isAssigned ? 'checked' : '' }}
                                        >


                                        <label
                                            class="form-check-label w-100"
                                            for="course_{{ $course->id }}"
                                        >

                                            <div class="d-flex
                                                        justify-content-between
                                                        align-items-start
                                                        gap-2">

                                                <div>

                                                    <div class="fw-bold">

                                                        {{ $course->course_code }}

                                                    </div>

                                                    <div class="text-muted small">

                                                        {{ $course->course_name }}

                                                    </div>

                                                </div>


                                                <span class="badge bg-primary">

                                                    {{ $course->credit_hours }}

                                                    Credit{{ $course->credit_hours != 1 ? 's' : '' }}

                                                </span>

                                            </div>


                                            @if($isAssigned)

                                                <div class="mt-2">

                                                    <span class="badge bg-success">

                                                        <i class="bi bi-check-circle me-1"></i>

                                                        Enrolled

                                                    </span>

                                                </div>

                                            @endif

                                        </label>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="text-center py-5">

                        <i class="bi bi-book fs-1 text-muted"></i>

                        <h5 class="mt-3 text-muted">

                            No courses available.

                        </h5>

                        <p class="text-muted mb-0">

                            Please create courses first.

                        </p>

                    </div>

                @endif

            </div>


            {{-- =================================================
                CARD FOOTER
            ================================================== --}}

            @if($courses->count() > 0)

                <div class="card-footer bg-white border-0 p-4">

                    <div class="d-flex justify-content-between
                                align-items-center flex-wrap gap-3">

                        <div class="text-muted">

                            <i class="bi bi-info-circle me-1"></i>

                            Selected:

                            <strong id="selectedCourseCount">
                                0
                            </strong>

                            course(s)

                        </div>


                        <div>

                            <a href="{{ route('students.index') }}"
                               class="btn btn-outline-secondary me-2">

                                Cancel

                            </a>


                            <button type="submit"
                                    class="btn btn-success">

                                <i class="bi bi-save me-1"></i>

                                Save Courses

                            </button>

                        </div>

                    </div>

                </div>

            @endif

        </div>

    </form>

</div>


{{-- =============================================================
    PAGE STYLES
============================================================= --}}

<style>

.course-option {

    transition:
        border-color 0.2s ease,
        background-color 0.2s ease,
        transform 0.2s ease,
        box-shadow 0.2s ease;

}


.course-option:hover {

    transform: translateY(-2px);

    box-shadow: 0 4px 12px rgba(0,0,0,0.08);

}


.course-option:has(.course-checkbox:checked) {

    border-color: #198754 !important;

    background-color: #f0fff7 !important;

}


.course-checkbox {

    cursor: pointer;

}


.course-option label {

    cursor: pointer;

}

</style>


{{-- =============================================================
    PAGE JAVASCRIPT
============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const checkboxes =
        document.querySelectorAll('.course-checkbox');

    const selectAllButton =
        document.getElementById('selectAllCourses');

    const deselectAllButton =
        document.getElementById('deselectAllCourses');

    const selectedCount =
        document.getElementById('selectedCourseCount');


    /*
    |--------------------------------------------------------------------------
    | Update Selected Course Count
    |--------------------------------------------------------------------------
    */

    function updateSelectedCount() {

        const checked =
            document.querySelectorAll(
                '.course-checkbox:checked'
            ).length;

        if (selectedCount) {

            selectedCount.textContent = checked;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Select All
    |--------------------------------------------------------------------------
    */

    if (selectAllButton) {

        selectAllButton.addEventListener('click', function () {

            checkboxes.forEach(function (checkbox) {

                checkbox.checked = true;

            });

            updateSelectedCount();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Deselect All
    |--------------------------------------------------------------------------
    */

    if (deselectAllButton) {

        deselectAllButton.addEventListener('click', function () {

            checkboxes.forEach(function (checkbox) {

                checkbox.checked = false;

            });

            updateSelectedCount();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Update Count When Checkbox Changes
    |--------------------------------------------------------------------------
    */

    checkboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            updateSelectedCount();

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Initial Count
    |--------------------------------------------------------------------------
    */

    updateSelectedCount();

});

</script>

@endsection