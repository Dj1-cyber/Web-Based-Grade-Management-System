@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

{{-- ===========================
    PAGE HEADER
============================ --}}

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold text-primary mb-1">
            Course Offering Details
        </h2>

        <div class="text-muted">

            <span class="badge bg-dark">
                {{ $courseOffering->course->course_code }}
            </span>

            {{ $courseOffering->course->course_name }}

        </div>

    </div>

    <div>

        <a href="{{ route('courses.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Courses

        </a>

    </div>

</div>


{{-- ===========================
    COURSE DETAILS
============================ --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">
            <i class="bi bi-book me-2"></i>
            Course Details
        </h5>

    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-4">

                <small class="text-muted">
                    Course Code
                </small>

                <h5 class="fw-bold mb-0">
                    {{ $courseOffering->course->course_code }}
                </h5>

            </div>


            <div class="col-md-5">

                <small class="text-muted">
                    Course Name
                </small>

                <h5 class="fw-bold mb-0">
                    {{ $courseOffering->course->course_name }}
                </h5>

            </div>


            <div class="col-md-3">

                <small class="text-muted">
                    Credit Hours
                </small>

                <h5 class="fw-bold mb-0">
                    {{ $courseOffering->course->credit_hours }}
                </h5>

            </div>

        </div>

    </div>

</div>


{{-- ===========================
    COURSE OFFERING INFORMATION
============================ --}}

<div class="card shadow border-0 mb-4">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            <i class="bi bi-info-circle me-2"></i>
            Course Offering

        </h5>

    </div>


    <div class="card-body">

        <div class="row g-4">

            {{-- Department --}}

            <div class="col-md-4">

                <small class="text-muted">
                    Department
                </small>

                <h6 class="fw-bold mb-0">
                    {{ $courseOffering->section->department->name ?? '-' }}
                </h6>

            </div>


            {{-- Program --}}

            <div class="col-md-4">

                <small class="text-muted">
                    Program
                </small>

                <h6 class="fw-bold mb-0">
                    {{ $courseOffering->section->program->name ?? '-' }}
                </h6>

            </div>


            {{-- Section --}}

            <div class="col-md-4">

                <small class="text-muted">
                    Section
                </small>

                <h6 class="fw-bold mb-0">

                    <span class="badge bg-primary">
                        {{ $courseOffering->section->name ?? '-' }}
                    </span>

                </h6>

            </div>


            {{-- Academic Year --}}

            <div class="col-md-4">

                <small class="text-muted">
                    Academic Year
                </small>

                <h6 class="fw-bold mb-0">
                    {{ $courseOffering->academic_year }}
                </h6>

            </div>


            {{-- Semester --}}

            <div class="col-md-4">

                <small class="text-muted">
                    Semester
                </small>

                <h6 class="fw-bold mb-0">

                    <span class="badge bg-success">
                        {{ $courseOffering->semester }}
                    </span>

                </h6>

            </div>


            {{-- Teacher --}}

            <div class="col-md-4">

                <small class="text-muted">
                    Teacher
                </small>

                <h6 class="fw-bold mb-0">

                    {{ $courseOffering->teacher->name ?? '-' }}

                    @if($courseOffering->teacher?->teacher_id)

                        <small class="text-muted">
                            ({{ $courseOffering->teacher->teacher_id }})
                        </small>

                    @endif

                </h6>

            </div>

        </div>

    </div>

</div>


{{-- ===========================
    REGISTERED STUDENTS
============================ --}}

<div class="card shadow border-0">

    <div class="card-header bg-success text-white
                d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="bi bi-people me-2"></i>
            Registered Students

        </h5>


        <span class="badge bg-light text-dark">

            {{ $students->count() }} Students

        </span>

    </div>


    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover
                          table-bordered align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th width="70">
                            #
                        </th>

                        <th>
                            Student ID
                        </th>

                        <th>
                            Student Name
                        </th>

                        <th>
                            Email
                        </th>

                    </tr>

                </thead>


                <tbody>

                @forelse($students as $index => $student)

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>


                        <td>

                            <span class="badge bg-dark">

                                {{ $student->student_id }}

                            </span>

                        </td>


                        <td class="fw-semibold">

                            {{ $student->name }}

                        </td>


                        <td>

                            {{ $student->email ?? '-' }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-5">

                            <div class="text-muted">

                                <i class="bi bi-people fs-1"></i>

                                <p class="mt-2 mb-0">

                                    No students registered
                                    for this course offering.

                                </p>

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

@endsection
