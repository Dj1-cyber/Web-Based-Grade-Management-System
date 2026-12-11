@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="d-flex justify-content-between align-items-center
                mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-warning mb-1">

                <i class="bi bi-book-fill me-2"></i>

                Course Report

            </h2>

            <p class="text-muted mb-0">

                Course information and enrollment overview

            </p>

        </div>


        <div class="d-flex gap-2 flex-wrap">

            <a
                href="{{ route('reports.courses.pdf') }}"
                class="btn btn-danger">

                <i class="bi bi-file-earmark-pdf-fill me-1"></i>

                Download PDF

            </a>


            <a
                href="{{ route('dashboard') }}"
                class="btn btn-secondary">

                <i class="bi bi-speedometer2 me-1"></i>

                Dashboard

            </a>

        </div>

    </div>



    {{-- =====================================================
        SUMMARY CARD
    ====================================================== --}}

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex align-items-center">

                    <div
                        class="rounded-circle bg-warning bg-opacity-10
                               p-3 me-3">

                        <i class="bi bi-book-half
                                  text-warning fs-3"></i>

                    </div>


                    <div>

                        <small class="text-muted">

                            Total Courses

                        </small>

                        <h3 class="fw-bold mb-0">

                            {{ $courses->total() }}

                        </h3>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
        SEARCH CARD
    ====================================================== --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <form
                action="{{ route('reports.courses') }}"
                method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-9">

                        <label class="form-label fw-semibold">

                            Search Courses

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search text-warning"></i>

                            </span>

                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                class="form-control"
                                placeholder="Search Course Code or Course Name">

                        </div>

                    </div>


                    <div class="col-lg-3">

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-warning flex-grow-1">

                                <i class="bi bi-search me-1"></i>

                                Search

                            </button>


                            @if($search)

                                <a
                                    href="{{ route('reports.courses') }}"
                                    class="btn btn-outline-secondary">

                                    <i class="bi bi-arrow-clockwise"></i>

                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>



    {{-- =====================================================
        COURSE REPORT TABLE
    ====================================================== --}}

    <div class="card border-0 shadow-sm">

        {{-- CARD HEADER --}}

        <div
            class="card-header bg-warning text-dark
                   d-flex justify-content-between
                   align-items-center flex-wrap gap-2">

            <div>

                <h5 class="mb-0 fw-bold">

                    <i class="bi bi-journal-bookmark-fill me-2"></i>

                    Course Report

                </h5>

                <small class="opacity-75">

                    Registered academic courses

                </small>

            </div>


            <span class="badge bg-dark">

                {{ $courses->total() }} Courses

            </span>

        </div>



        {{-- CARD BODY --}}

        <div class="card-body p-0">

            <div class="table-responsive">

                <table
                    class="table table-hover table-bordered
                           align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th
                                class="text-center"
                                style="width:60px;">

                                #

                            </th>

                            <th>

                                Course Code

                            </th>

                            <th>

                                Course Name

                            </th>

                            <th class="text-center">

                                Credit Hours

                            </th>

                            <th class="text-center">

                                Enrolled Students

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($courses as $course)

                        <tr>

                            {{-- NUMBER --}}

                            <td class="text-center fw-semibold">

                                {{ $courses->firstItem() + $loop->index }}

                            </td>


                            {{-- COURSE CODE --}}

                            <td>

                                <span
                                    class="fw-bold text-warning">

                                    {{ $course->course_code }}

                                </span>

                            </td>


                            {{-- COURSE NAME --}}

                            <td>

                                <div class="d-flex align-items-center">

                                    <div
                                        class="rounded-circle
                                               bg-warning
                                               bg-opacity-10
                                               d-flex
                                               align-items-center
                                               justify-content-center
                                               me-2"
                                        style="width:40px;height:40px;">

                                        <i
                                            class="bi bi-book-fill
                                                   text-warning">
                                        </i>

                                    </div>


                                    <div>

                                        <div class="fw-semibold">

                                            {{ $course->course_name }}

                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- CREDIT HOURS --}}

                            <td class="text-center">

                                <span
                                    class="badge bg-success rounded-pill px-3">

                                    {{ $course->credit_hours }}

                                </span>

                            </td>


                            {{-- ENROLLED STUDENTS --}}

                            <td class="text-center">

                                @if(method_exists($course, 'students'))

                                    <span
                                        class="badge bg-primary rounded-pill px-3">

                                        {{ $course->students()->count() }}

                                    </span>

                                @else

                                    <span
                                        class="badge bg-secondary">

                                        0

                                    </span>

                                @endif

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="text-center py-5">

                                <div class="mb-3">

                                    <i
                                        class="bi bi-book
                                               text-muted"
                                        style="font-size:3rem;">
                                    </i>

                                </div>


                                <h5 class="fw-semibold">

                                    No Courses Found

                                </h5>


                                <p class="text-muted mb-0">

                                    No course records match your search.

                                </p>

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

        @if($courses->hasPages())

            <div class="card-footer bg-white border-0 p-4">

                <div
                    class="d-flex justify-content-between
                           align-items-center flex-wrap gap-3">

                    <small class="text-muted">

                        Showing

                        <strong>
                            {{ $courses->firstItem() }}
                        </strong>

                        to

                        <strong>
                            {{ $courses->lastItem() }}
                        </strong>

                        of

                        <strong>
                            {{ $courses->total() }}
                        </strong>

                        courses

                    </small>


                    <div>

                        {{ $courses->withQueryString()->links() }}

                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection