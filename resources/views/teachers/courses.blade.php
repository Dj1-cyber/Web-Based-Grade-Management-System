
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-book-half text-primary me-2"></i>
                Teacher Course Assignments
            </h2>

            <p class="text-muted mb-0">
                Courses assigned to {{ $teacher->name }}
            </p>
        </div>

        <a href="{{ route('teachers.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Teachers

        </a>
    </div>


    {{-- TEACHER INFORMATION --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <div class="row">

                <div class="col-md-4">
                    <small class="text-muted">Teacher Name</small>
                    <h5 class="fw-bold">{{ $teacher->name }}</h5>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Teacher ID</small>
                    <h5 class="fw-bold">{{ $teacher->teacher_id }}</h5>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Email</small>
                    <h5 class="fw-bold">{{ $teacher->email }}</h5>
                </div>

            </div>

        </div>
    </div>


    {{-- ASSIGNED COURSES --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">

                Assigned Courses

                <span class="badge bg-primary">
                    {{ $offerings->count() }}
                </span>

            </h5>

        </div>


        <div class="card-body">

            @if($offerings->isEmpty())

                <div class="alert alert-info mb-0">

                    <i class="bi bi-info-circle me-2"></i>

                    No courses have been assigned to this teacher yet.

                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Department</th>
                                <th>Program</th>
                                <th>Section</th>
                                <th>Academic Year</th>
                                <th>Semester</th>
                                <th class="text-center">Action</th>
                            </tr>

                        </thead>


                        <tbody>

                            @foreach($offerings as $offering)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    <td>
                                        {{ $offering->course->course_code ?? 'N/A' }}
                                    </td>


                                    <td>
                                        {{ $offering->course->course_name ?? 'N/A' }}
                                    </td>


                                    <td>
                                        {{ $offering->section->department->name ?? 'N/A' }}
                                    </td>


                                    <td>
                                        {{ $offering->section->program->name ?? 'N/A' }}
                                    </td>


                                    <td>
                                        {{ $offering->section->name ?? 'N/A' }}
                                    </td>


                                    <td>
                                        {{ $offering->academic_year }}
                                    </td>


                                    <td>
                                        {{ $offering->semester }}
                                    </td>


                                    {{-- EDIT ACTION --}}
                                    <td class="text-center">

                                        <a href="{{ route('course-offerings.edit', $offering->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit Course Assignment">

                                            <i class="bi bi-pencil-square"></i>

                                            Edit

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
