@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- ===========================
        PAGE HEADER
    ============================ --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-primary mb-1">
                Course Students
            </h2>

            <div class="text-muted">

                <span class="badge bg-dark">
                    {{ $course->course_code }}
                </span>

                {{ $course->course_name }}

            </div>

        </div>


        <div>

            <a href="{{ route('courses.index') }}"
               class="btn btn-secondary">

                ← Back to Courses

            </a>

        </div>

    </div>


    {{-- ===========================
        COURSE INFORMATION
    ============================ --}}

    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                Course Information
            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4">

                    <small class="text-muted">
                        Course Code
                    </small>

                    <h5 class="fw-bold">
                        {{ $course->course_code }}
                    </h5>

                </div>


                <div class="col-md-5">

                    <small class="text-muted">
                        Course Name
                    </small>

                    <h5 class="fw-bold">
                        {{ $course->course_name }}
                    </h5>

                </div>


                <div class="col-md-3">

                    <small class="text-muted">
                        Credit Hours
                    </small>

                    <h5 class="fw-bold">
                        {{ $course->credit_hours }}
                    </h5>

                </div>

            </div>

        </div>

    </div>


    {{-- ===========================
        STUDENT LIST
    ============================ --}}

    <div class="card shadow border-0">

        <div class="card-header bg-success text-white
                    d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Students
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

                                        No students found
                                        for this course.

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