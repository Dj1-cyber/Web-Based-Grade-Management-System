@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="d-flex justify-content-between align-items-center
                mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-success mb-1">

                <i class="bi bi-person-workspace me-2"></i>

                Teacher Report

            </h2>

            <p class="text-muted mb-0">

                Teacher information and academic assignment overview

            </p>

        </div>


        <div class="d-flex gap-2 flex-wrap">

            <a
                href="{{ route('reports.teachers.pdf') }}"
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
                        class="rounded-circle bg-success bg-opacity-10
                               p-3 me-3">

                        <i class="bi bi-person-workspace
                                  text-success fs-3"></i>

                    </div>


                    <div>

                        <small class="text-muted">

                            Total Teachers

                        </small>

                        <h3 class="fw-bold mb-0">

                            {{ $teachers->total() }}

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
                action="{{ route('reports.teachers') }}"
                method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-9">

                        <label class="form-label fw-semibold">

                            Search Teachers

                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search text-success"></i>

                            </span>

                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                class="form-control"
                                placeholder="Search Teacher ID, Name, Email or Phone">

                        </div>

                    </div>


                    <div class="col-lg-3">

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-success flex-grow-1">

                                <i class="bi bi-search me-1"></i>

                                Search

                            </button>


                            @if($search)

                                <a
                                    href="{{ route('reports.teachers') }}"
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
        TEACHER REPORT TABLE
    ====================================================== --}}

    <div class="card border-0 shadow-sm">

        {{-- CARD HEADER --}}

        <div
            class="card-header bg-success text-white
                   d-flex justify-content-between
                   align-items-center flex-wrap gap-2">

            <div>

                <h5 class="mb-0 fw-bold">

                    <i class="bi bi-people-fill me-2"></i>

                    Teacher Report

                </h5>

                <small class="opacity-75">

                    Registered teachers

                </small>

            </div>


            <span class="badge bg-white text-success">

                {{ $teachers->total() }} Teachers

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

                            <th class="text-center" style="width:60px;">
                                #
                            </th>

                            <th>
                                Teacher ID
                            </th>

                            <th>
                                Name
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Phone
                            </th>

                            <th class="text-center">
                                Assigned Courses
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($teachers as $teacher)

                        <tr>

                            {{-- NUMBER --}}

                            <td class="text-center fw-semibold">

                                {{ $teachers->firstItem() + $loop->index }}

                            </td>


                            {{-- TEACHER ID --}}

                            <td>

                                <span class="fw-semibold text-success">

                                    {{ $teacher->teacher_id }}

                                </span>

                            </td>


                            {{-- NAME --}}

                            <td>

                                <div class="d-flex align-items-center">

                                    <div
                                        class="rounded-circle
                                               bg-success bg-opacity-10
                                               d-flex align-items-center
                                               justify-content-center
                                               me-2"
                                        style="width:40px;height:40px;">

                                        <i
                                            class="bi bi-person-fill
                                                   text-success">
                                        </i>

                                    </div>


                                    <div>

                                        <div class="fw-semibold">

                                            {{ $teacher->name }}

                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- EMAIL --}}

                            <td>

                                <span class="text-muted">

                                    {{ $teacher->email }}

                                </span>

                            </td>


                            {{-- PHONE --}}

                            <td>

                                {{ $teacher->phone }}

                            </td>


                            {{-- ASSIGNED COURSES --}}

                            <td class="text-center">

                                @if(method_exists($teacher, 'courses'))

                                    <span
                                        class="badge bg-primary rounded-pill px-3">

                                        {{ $teacher->courses()->count() }}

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
                                colspan="6"
                                class="text-center py-5">

                                <div class="mb-3">

                                    <i
                                        class="bi bi-person-x
                                               text-muted"
                                        style="font-size:3rem;">
                                    </i>

                                </div>


                                <h5 class="fw-semibold">

                                    No Teachers Found

                                </h5>


                                <p class="text-muted mb-0">

                                    No teacher records match your search.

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

        @if($teachers->hasPages())

            <div class="card-footer bg-white border-0 p-4">

                <div
                    class="d-flex justify-content-between
                           align-items-center flex-wrap gap-3">

                    <small class="text-muted">

                        Showing

                        <strong>
                            {{ $teachers->firstItem() }}
                        </strong>

                        to

                        <strong>
                            {{ $teachers->lastItem() }}
                        </strong>

                        of

                        <strong>
                            {{ $teachers->total() }}
                        </strong>

                        teachers

                    </small>


                    <div>

                        {{ $teachers->withQueryString()->links() }}

                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection