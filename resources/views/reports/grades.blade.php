@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-danger mb-1">

                <i class="bi bi-journal-check me-2"></i>

                Grade Report

            </h2>

            <p class="text-muted mb-0">

                Academic grade records and performance overview

            </p>

        </div>


        <div class="d-flex gap-2">

            <a href="{{ route('reports.grades.pdf') }}"
               class="btn btn-danger">

                <i class="bi bi-file-earmark-pdf-fill me-1"></i>

                Download PDF

            </a>


            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary">

                <i class="bi bi-speedometer2 me-1"></i>

                Dashboard

            </a>

        </div>

    </div>



    {{-- =====================================================
        STATISTICS CARDS
    ====================================================== --}}

    <div class="row g-3 mb-4">


        {{-- TOTAL GRADES --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-danger bg-opacity-10
                                    p-3 me-3">

                            <i class="bi bi-journal-check
                                      text-danger fs-4"></i>

                        </div>


                        <div>

                            <div class="text-muted small">

                                Total Grades

                            </div>

                            <div class="fs-4 fw-bold">

                                {{ number_format($totalGrades) }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- APPROVED GRADES --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-success bg-opacity-10
                                    p-3 me-3">

                            <i class="bi bi-check-circle-fill
                                      text-success fs-4"></i>

                        </div>


                        <div>

                            <div class="text-muted small">

                                Approved Grades

                            </div>

                            <div class="fs-4 fw-bold text-success">

                                {{ number_format($approvedGrades) }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- PENDING GRADES --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-warning bg-opacity-10
                                    p-3 me-3">

                            <i class="bi bi-hourglass-split
                                      text-warning fs-4"></i>

                        </div>


                        <div>

                            <div class="text-muted small">

                                Pending Grades

                            </div>

                            <div class="fs-4 fw-bold text-warning">

                                {{ number_format($pendingGrades) }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- REJECTED GRADES --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-secondary bg-opacity-10
                                    p-3 me-3">

                            <i class="bi bi-x-circle-fill
                                      text-secondary fs-4"></i>

                        </div>


                        <div>

                            <div class="text-muted small">

                                Rejected Grades

                            </div>

                            <div class="fs-4 fw-bold text-secondary">

                                {{ number_format($rejectedGrades) }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
        AVERAGE SCORE
    ====================================================== --}}

    <div class="row mb-4">

        <div class="col-xl-4 col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="rounded-circle bg-primary bg-opacity-10
                                    p-3 me-3">

                            <i class="bi bi-graph-up-arrow
                                      text-primary fs-4"></i>

                        </div>


                        <div>

                            <div class="text-muted small">

                                Overall Average Score

                            </div>

                            <div class="fs-3 fw-bold text-primary">

                                {{ number_format($averageScore, 2) }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
        SEARCH
    ====================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form action="{{ route('reports.grades') }}"
                  method="GET">

                <div class="row g-3 align-items-end">


                    <div class="col-lg-10">

                        <label class="form-label fw-semibold">

                            Search Grade Records

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search text-danger"></i>

                            </span>

                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                class="form-control"
                                placeholder="Search Student, Course, Academic Year, Semester, Grade or Status">

                        </div>

                    </div>


                    <div class="col-lg-2">

                        <button
                            type="submit"
                            class="btn btn-danger w-100">

                            <i class="bi bi-search me-1"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>



    {{-- =====================================================
        GRADE REPORT TABLE
    ====================================================== --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-danger text-white py-3">

            <div class="d-flex justify-content-between
                        align-items-center">

                <div>

                    <h5 class="mb-0 fw-bold">

                        <i class="bi bi-journal-text me-2"></i>

                        Grade Records

                    </h5>

                    <small class="opacity-75">

                        Registered academic grade records

                    </small>

                </div>


                <span class="badge bg-white text-danger px-3 py-2">

                    {{ $grades->total() }} Records

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover
                              align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="px-3">
                                #
                            </th>

                            <th>
                                Student
                            </th>

                            <th>
                                Course
                            </th>

                            <th>
                                Academic Year
                            </th>

                            <th>
                                Semester
                            </th>

                            <th>
                                Score
                            </th>

                            <th>
                                Grade
                            </th>

                            <th>
                                Grade Point
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($grades as $grade)

                        <tr>


                            {{-- NUMBER --}}

                            <td class="px-3 fw-semibold">

                                {{ $grades->firstItem() + $loop->index }}

                            </td>



                            {{-- STUDENT --}}

                            <td>

                                <div class="fw-semibold">

                                    {{ $grade->student->name ?? 'N/A' }}

                                </div>

                                <small class="text-muted">

                                    {{ $grade->student->student_id ?? 'N/A' }}

                                </small>

                            </td>



                            {{-- COURSE --}}

                            <td>

                                <div class="fw-semibold">

                                    {{ $grade->course->course_code ?? 'N/A' }}

                                </div>

                                <small class="text-muted">

                                    {{ $grade->course->course_name ?? 'N/A' }}

                                </small>

                            </td>



                            {{-- ACADEMIC YEAR --}}

                            <td>

                                {{ $grade->academic_year }}

                            </td>



                            {{-- SEMESTER --}}

                            <td>

                                <span class="badge bg-light text-dark border">

                                    {{ $grade->semester }}

                                </span>

                            </td>



                            {{-- SCORE --}}

                            <td>

                                <span class="fw-bold">

                                    {{ number_format($grade->score, 2) }}

                                </span>

                            </td>



                            {{-- GRADE --}}

                            <td>

                                @php

                                    $gradeClass = match($grade->grade) {

                                        'A+', 'A', 'A-' =>
                                            'bg-success',

                                        'B+', 'B', 'B-' =>
                                            'bg-primary',

                                        'C+', 'C', 'C-' =>
                                            'bg-warning text-dark',

                                        'D' =>
                                            'bg-secondary',

                                        'F' =>
                                            'bg-danger',

                                        default =>
                                            'bg-dark',

                                    };

                                @endphp


                                <span class="badge {{ $gradeClass }} px-3">

                                    {{ $grade->grade }}

                                </span>

                            </td>



                            {{-- GRADE POINT --}}

                            <td>

                                <span class="fw-semibold">

                                    {{ number_format($grade->grade_point, 2) }}

                                </span>

                            </td>



                            {{-- STATUS --}}

                            <td>

                                @if($grade->status === 'approved')

                                    <span class="badge bg-success">

                                        <i class="bi bi-check-circle me-1"></i>

                                        Approved

                                    </span>

                                @elseif($grade->status === 'pending')

                                    <span class="badge bg-warning text-dark">

                                        <i class="bi bi-hourglass-split me-1"></i>

                                        Pending

                                    </span>

                                @elseif($grade->status === 'rejected')

                                    <span class="badge bg-danger">

                                        <i class="bi bi-x-circle me-1"></i>

                                        Rejected

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        {{ ucfirst($grade->status ?? 'Unknown') }}

                                    </span>

                                @endif

                            </td>


                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center py-5">

                                <div class="text-muted">

                                    <i class="bi bi-journal-x
                                              fs-1 d-block mb-3"></i>

                                    <h5 class="fw-semibold">

                                        No Grade Records Found

                                    </h5>

                                    <p class="mb-0">

                                        Try another search term.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- =================================================
            PAGINATION
        ================================================== --}}

        @if($grades->hasPages())

            <div class="card-footer bg-white border-0">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2">

                    <small class="text-muted">

                        Showing

                        <strong>
                            {{ $grades->firstItem() }}
                        </strong>

                        to

                        <strong>
                            {{ $grades->lastItem() }}
                        </strong>

                        of

                        <strong>
                            {{ $grades->total() }}
                        </strong>

                        records

                    </small>


                    <div>

                        {{ $grades->withQueryString()->links() }}

                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection