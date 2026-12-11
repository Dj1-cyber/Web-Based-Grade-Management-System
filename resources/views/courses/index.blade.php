@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-warning">
            Course Management
        </h2>

        <div>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                Dashboard
            </a>

            <a href="{{ route('courses.create') }}" class="btn btn-warning text-dark">
                + Add Course
            </a>

        </div>

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    <div class="card shadow">

        <div class="card-header bg-warning text-dark">

            <strong>Course List</strong>

        </div>

        <div class="card-body">

            <table class="table table-hover table-bordered align-middle">

                <thead class="table-light">

                    <tr>

                        <th>ID</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Credit Hours</th>

                        @if(auth()->user()->isTeacher())
                            <th>Students</th>
                            <th>Views</th>
                        @endif

                          @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())
                        <th>Action</th>
                    @endif

                    </tr>

                </thead>

                <tbody>

                @forelse($courses as $course)

<tr>

    <td>{{ $course->id }}</td>

    <td>
        <span class="badge bg-dark">
            {{ $course->course_code }}
        </span>
    </td>

    <td>
        {{ $course->course_name }}
    </td>

    <td>
        <span class="badge bg-primary">
            {{ $course->credit_hours }}
        </span>
    </td>


    {{-- ===========================
        TEACHER → STUDENTS
    ============================ --}}

    @if(auth()->user()->isTeacher())

        <td>

            <a href="{{ route('courses.students', $course->id) }}"
               class="btn btn-sm btn-primary">

                Students

            </a>

        </td>

    @endif

    @if(auth()->user()->isTeacher())

    <td>

<a href="{{ route('courses.view-offering', $course->id) }}"
   class="btn btn-sm btn-outline-primary">

    <i class="bi bi-eye me-1"></i>
    Views

</a>

    </td>

@endif


    {{-- ===========================
        ADMIN / REGISTRAR → ACTION
    ============================ --}}

    @if(auth()->user()->isAdmin() || auth()->user()->isRegistrar())

        <td>

            <a href="{{ route('courses.edit', $course->id) }}"
               class="btn btn-sm btn-warning">

                Edit

            </a>

            <form action="{{ route('courses.destroy', $course->id) }}"
                  method="POST"
                  class="d-inline">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-sm btn-danger">

                    Delete

                </button>

            </form>

        </td>

    @endif

</tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center text-muted">

                            No Courses Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection