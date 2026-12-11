@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- ============================================================
        HEADER
    ============================================================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                Course Offering Management
            </h2>

            <p class="text-muted mb-0">
                Manage courses offered to sections by academic year,
                semester, and teacher.
            </p>
        </div>

        <div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary me-2">
                Dashboard
            </a>

            <a href="{{ route('course-offerings.create') }}"
               class="btn btn-success">
                + Add Course Offering
            </a>

        </div>

    </div>


    {{-- ============================================================
        SUCCESS MESSAGE
    ============================================================= --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    
{{-- ============================================================
    ERROR MESSAGE
============================================================= --}}
@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif



    {{-- ============================================================
        VALIDATION ERRORS
    ============================================================= --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please check the following:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ============================================================
        COURSE OFFERING TABLE
    ============================================================= --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-success text-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <strong>
                    Course Offering List
                </strong>

                <span class="badge bg-light text-success">
                    {{ $offerings->count() }} Offerings
                </span>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th style="width: 70px;">
                                ID
                            </th>

                            <th>
                                Course
                            </th>

                            <th>
                                Department
                            </th>

                            <th>
                                Program
                            </th>

                            <th>
                                Section
                            </th>

                            <th>
                                Teacher
                            </th>

                            <th>
                                Academic Year
                            </th>

                            <th>
                                Semester
                            </th>

                            <th style="width: 150px;">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @forelse($offerings as $offering)

                        <tr>

                            {{-- ID --}}
                            <td>
                                {{ $offering->id }}
                            </td>


                            {{-- Course --}}
                            <td>

                                @if($offering->course)

                                    <div class="fw-semibold">
                                        {{ $offering->course->course_code }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $offering->course->course_name }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Department --}}
                            <td>

                                @if($offering->section?->department)

                                    <div class="fw-semibold">
                                        {{ $offering->section->department->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $offering->section->department->code }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Program --}}
                            <td>

                                @if($offering->section?->program)

                                    <div class="fw-semibold">
                                        {{ $offering->section->program->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $offering->section->program->code }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Section --}}
                            <td>

                                @if($offering->section)

                                    <span class="badge bg-dark">
                                        {{ $offering->section->name }}
                                    </span>

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Teacher --}}
                            <td>

                                @if($offering->teacher)

                                    {{ $offering->teacher->name }}

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- Academic Year --}}
                            <td>

                                <span class="badge bg-secondary">
                                    {{ $offering->academic_year }}
                                </span>

                            </td>


                            {{-- Semester --}}
                            <td>

                                <span class="badge bg-info text-dark">
                                    {{ $offering->semester }}
                                </span>

                            </td>


                            {{-- Actions --}}
                            <td>

                                <a href="{{ route('course-offerings.edit', $offering->id) }}"
                                   class="btn btn-sm btn-warning">

                                    Edit

                                </a>


                                <form action="{{ route('course-offerings.destroy', $offering->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this course offering?');">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center text-muted py-4">

                                <div class="mb-2">
                                    No Course Offerings Found
                                </div>

                                <a href="{{ route('course-offerings.create') }}"
                                   class="btn btn-sm btn-success">

                                    + Add First Course Offering

                                </a>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection