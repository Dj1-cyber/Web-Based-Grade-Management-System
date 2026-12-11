@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-building me-2"></i>
                Departments
            </h2>

            <p class="text-muted mb-0">
                Manage academic departments and their programs
            </p>
        </div>

        <a href="{{ route('departments.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-circle me-1"></i>

            Add Department

        </a>

    </div>


    {{-- SUCCESS MESSAGE --}}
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


    {{-- ERROR MESSAGE --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- VALIDATION ERRORS --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- DEPARTMENTS --}}
    @if($departments->count())

        @foreach($departments as $department)

            <div class="card border-0 shadow-sm mb-4">

                {{-- DEPARTMENT HEADER --}}
                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div>

                            <div class="d-flex align-items-center gap-2 mb-1">

                                <h4 class="fw-bold mb-0">

                                    <i class="bi bi-building-fill text-primary me-2"></i>

                                    {{ $department->name }}

                                </h4>

                                <span class="badge bg-primary-subtle text-primary">

                                    {{ $department->code }}

                                </span>

                            </div>

                            <small class="text-muted">

                                {{ $department->students_count }}
                                {{ $department->students_count == 1 ? 'Student' : 'Students' }}

                            </small>

                        </div>


                        {{-- DEPARTMENT ACTIONS --}}
                        <div>

                            <a href="{{ route('departments.edit', $department) }}"
                               class="btn btn-sm btn-outline-primary me-1">

                                <i class="bi bi-pencil-square me-1"></i>

                                Edit Department

                            </a>


                            @if($department->students_count == 0)

                                <form
                                    action="{{ route('departments.destroy', $department) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this department?');">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">

                                        <i class="bi bi-trash me-1"></i>

                                        Delete

                                    </button>

                                </form>

                            @else

                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        disabled
                                        title="Cannot delete a department with assigned students">

                                    <i class="bi bi-lock-fill me-1"></i>

                                    Delete

                                </button>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- PROGRAM SECTION --}}
                <div class="card-body px-4 pb-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <h5 class="fw-semibold mb-1">

                                <i class="bi bi-diagram-3-fill text-primary me-2"></i>

                                Programs

                            </h5>

                            <small class="text-muted">

                                Academic programs under this department

                            </small>

                        </div>


                        <a href="{{ route('departments.programs.create', $department) }}"
                           class="btn btn-sm btn-primary">

                            <i class="bi bi-plus-circle me-1"></i>

                            Add Program

                        </a>

                    </div>


                    {{-- PROGRAMS LIST --}}
                    @if($department->programs->count())

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">

                                    <tr>

                                        <th style="width: 70px;">
                                            #
                                        </th>

                                        <th>
                                            Program Name
                                        </th>

                                        <th>
                                            Code
                                        </th>

                                        <th class="text-end">
                                            Actions
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($department->programs as $program)

                                        <tr>

                                            <td>

                                                {{ $loop->iteration }}

                                            </td>

                                            <td>

                                                <div class="fw-semibold">

                                                    {{ $program->name }}

                                                </div>

                                            </td>

                                            <td>

                                                @if($program->code)

                                                    <span class="badge bg-primary-subtle text-primary">

                                                        {{ $program->code }}

                                                    </span>

                                                @else

                                                    <span class="text-muted">
                                                        —
                                                    </span>

                                                @endif

                                            </td>

                                            <td class="text-end">

                                                <a href="{{ route('departments.programs.edit', [$department, $program]) }}"
                                                   class="btn btn-sm btn-outline-primary me-1">

                                                    <i class="bi bi-pencil-square"></i>

                                                    Edit

                                                </a>


                                                <form
                                                    action="{{ route('departments.programs.destroy', [$department, $program]) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this program?');">

                                                    @csrf

                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger">

                                                        <i class="bi bi-trash"></i>

                                                        Delete

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        {{-- NO PROGRAM --}}
                        <div class="border rounded p-4 text-center bg-light">

                            <i class="bi bi-diagram-3 display-6 text-muted"></i>

                            <h6 class="fw-semibold mt-3 mb-1">

                                No Programs Yet

                            </h6>

                            <p class="text-muted mb-3">

                                No academic program has been added to
                                <strong>{{ $department->name }}</strong> yet.

                            </p>

                            <a href="{{ route('departments.programs.create', $department) }}"
                               class="btn btn-sm btn-primary">

                                <i class="bi bi-plus-circle me-1"></i>

                                Add First Program

                            </a>

                        </div>

                    @endif

                </div>

            </div>

        @endforeach


        {{-- PAGINATION --}}
        <div class="mt-4">

            {{ $departments->links() }}

        </div>


    @else

        {{-- NO DEPARTMENTS --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <i class="bi bi-building display-4 text-muted"></i>

                <h5 class="mt-3">
                    No Departments Found
                </h5>

                <p class="text-muted">
                    Start by creating your first department.
                </p>

                <a href="{{ route('departments.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-circle me-1"></i>

                    Add Department

                </a>

            </div>

        </div>

    @endif

</div>

@endsection