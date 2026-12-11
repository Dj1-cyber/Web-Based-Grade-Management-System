@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold text-primary mb-1">
                <i class="bi bi-people-fill me-2"></i>
                Student Management
            </h2>

            <p class="text-muted mb-0">
                Manage and view all students
            </p>

        </div>


        <div class="d-flex gap-2">

            <a href="{{ route('dashboard') }}"
               class="btn btn-dark">

                <i class="bi bi-house-door-fill me-1"></i>
                Dashboard

            </a>


            <a href="{{ route('students.create') }}"
               class="btn btn-primary">

                <i class="bi bi-person-plus-fill me-1"></i>
                Add Student

            </a>

        </div>

    </div>



    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show"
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
         SEARCH CARD
    ========================================================== --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('students.index') }}">

                <div class="row g-2 align-items-center">

                    <div class="col-md-7">

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search"></i>

                            </span>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Search by Student ID, Name, Email or Phone">

                        </div>

                    </div>


                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-success w-100">

                            <i class="bi bi-search me-1"></i>

                            Search

                        </button>

                    </div>


                    <div class="col-md-2">

                        <a href="{{ route('students.index') }}"
                           class="btn btn-secondary w-100">

                            <i class="bi bi-arrow-clockwise me-1"></i>

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>



    {{-- =========================================================
         STUDENT TABLE CARD
    ========================================================== --}}

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white border-0 py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-person-lines-fill me-2"></i>

                        Students

                    </h5>

                </div>


                <span class="badge bg-primary">

                    {{ $students->total() }} Students

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Student ID</th>

                            <th>Name</th>

                            <th>Department</th>

                            <th>Academic Program</th>

                            <th style="min-width: 300px;">Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($students as $student)

                        <tr>

                            {{-- ID --}}

                            <td>

                                {{ $student->id }}

                            </td>


                            {{-- Student ID --}}

                            <td>

                                <span class="fw-semibold">

                                    {{ $student->student_id }}

                                </span>

                            </td>


                            {{-- Name --}}

                            <td>

                                <strong>

                                    {{ $student->name }}

                                </strong>

                            </td>


                            {{-- Department --}}

                            <td>

                                {{ $student->department?->name ?? 'Not Assigned' }}

                            </td>


                            {{-- Academic Program --}}

                            <td>

                                {{ $student->program?->name ?? 'Not Assigned' }}

                            </td>


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

<td>

    <div class="d-flex align-items-center gap-2 flex-nowrap">

        {{-- =====================================================
             Views
        ====================================================== --}}

        <a href="{{ route('students.show', $student->id) }}"
           class="btn btn-sm btn-outline-info px-3"
           title="View Student Details">

            <i class="bi bi-eye me-1"></i>

            Views

        </a>


        {{-- =====================================================
             Edit
        ====================================================== --}}

        @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

            <a href="{{ route('students.edit', $student->id) }}"
               class="btn btn-sm btn-outline-primary px-3"
               title="Edit Student">

                <i class="bi bi-pencil-square me-1"></i>

                Edit

            </a>

        @endif


        {{-- =====================================================
             Delete
        ====================================================== --}}

@if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

                <form
                    action="{{ route('students.destroy', $student->id) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this student?');">

                    @csrf

                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-sm btn-outline-danger px-3"
                        title="Delete Student">

                        <i class="bi bi-trash3 me-1"></i>

                        Delete

                    </button>

                </form>

            @endif

            </div>

            </td>
            </tr>


                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center py-5">

                                <div class="text-muted">

                                    <i class="bi bi-people fs-1 d-block mb-2"></i>

                                    <h6 class="fw-semibold">

                                        No students found.

                                    </h6>

                                    <small>

                                        Try another search or add a new student.

                                    </small>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($students->hasPages())

            <div class="card-footer bg-white border-0">

                {{ $students->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection