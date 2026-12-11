@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-primary mb-1">
                Course Enrollment
            </h2>

            <p class="text-muted mb-0">
                Select a student to manage course enrollment.
            </p>

        </div>

        <div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-dark">

                🏠 Dashboard

            </a>

        </div>

    </div>


    {{-- =========================================================
        SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =========================================================
        SEARCH
    ========================================================== --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                🔎 Find Student

            </h5>

        </div>


        <div class="card-body">

            <form method="GET"
                  action="{{ route('students.enrollment') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-8">

                        <label class="form-label fw-semibold">

                            Search Student

                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Search by Student ID, Name or Email">

                    </div>


                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-success w-100">

                            🔎 Search

                        </button>

                    </div>


                    <div class="col-md-2">

                        <a href="{{ route('students.enrollment') }}"
                           class="btn btn-secondary w-100">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- =========================================================
        STUDENT LIST
    ========================================================== --}}

    <div class="card shadow border-0">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                <div>

                    <h5 class="fw-bold mb-1">

                        Students

                    </h5>

                    <small class="text-muted">

                        Select a student to manage enrolled courses.

                    </small>

                </div>


                <span class="badge bg-primary fs-6">

                    {{ $students->total() }} Students

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            @if($students->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-dark">

                            <tr>

                                <th class="px-4">
                                    #
                                </th>

                                <th>
                                    Student ID
                                </th>

                                <th>
                                    Name
                                </th>

                                <th>
                                    Email
                                </th>

                                <th class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($students as $student)

                                <tr>

                                    <td class="px-4">

                                        {{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}

                                    </td>


                                    <td>

                                        <span class="badge bg-dark">

                                            {{ $student->student_id }}

                                        </span>

                                    </td>


                                    <td>

                                        <strong>

                                            {{ $student->name }}

                                        </strong>

                                    </td>


                                    <td>

                                        <span class="text-muted">

                                            {{ $student->email ?? '-' }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <a
                                            href="{{ route('students.courses', $student) }}"
                                            class="btn btn-sm btn-success">

                                            📚 Enroll Courses

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5">

                    <div class="mb-3">

                        <span style="font-size: 3rem;">
                            🎓
                        </span>

                    </div>

                    <h5 class="text-muted">

                        No students found.

                    </h5>

                    <p class="text-muted mb-0">

                        Try searching with another Student ID, name or email.

                    </p>

                </div>

            @endif

        </div>


        {{-- =====================================================
            PAGINATION
        ====================================================== --}}

        @if($students->hasPages())

            <div class="card-footer bg-white border-0 p-4">

                {{ $students->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection