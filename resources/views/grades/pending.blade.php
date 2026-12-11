@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning fw-bold">
            Pending Grade Approvals
        </h2>

        <a href="{{ route('grades.index') }}" class="btn btn-secondary">
            ← Back to Grades
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            Pending Grades
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Academic Year</th>
                        <th>Semester</th>
                        <th>Score</th>
                        <th>Grade</th>
                        <th>Status</th>
                        <th width="220">Action</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($grades as $grade)

                    <tr>

                        <td>{{ $grade->student->name }}</td>

                        <td>{{ $grade->course->course_name }}</td>

                        <td>{{ $grade->academic_year }}</td>

                        <td>{{ $grade->semester }}</td>

                        <td>{{ $grade->score }}</td>

                        <td>{{ $grade->grade }}</td>

                        <td>
                            <span class="badge bg-warning">
                                {{ ucfirst($grade->status) }}
                            </span>
                        </td>

                        <td>

                            <form
                                action="{{ route('grades.approve', $grade) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('PATCH')

                                <button class="btn btn-success btn-sm">
                                    Approve
                                </button>

                            </form>


                            <form
                                action="{{ route('grades.reject', $grade) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('PATCH')

                                <button class="btn btn-danger btn-sm">
                                    Reject
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center text-muted">
                            No pending grades found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection