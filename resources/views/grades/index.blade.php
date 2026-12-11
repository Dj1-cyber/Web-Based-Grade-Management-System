@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-danger">
            Grade Management
        </h2>

        <div>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                Dashboard
            </a>

            <a href="{{ route('grades.create') }}" class="btn btn-danger">
                + Add Grade
            </a>

        </div>

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    <div class="card shadow">

        <div class="card-header bg-danger text-white">

            <strong>Grade List</strong>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                <tr>

                    <th>ID</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Academic Year</th>
                    <th>Semester</th>
                    <th>Score</th>
                    <th>Grade</th>
                    <th>Point</th>
                    <th>Status</th>
                    <th width="180">Actions</th>

                </tr>

                </thead>

                <tbody>

                @forelse($grades as $grade)

                    <tr>

                        <td>{{ $grade->id }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $grade->student->student_id }}
                            </span>
                        </td>

                        <td>{{ $grade->student->name }}</td>

                        <td>
                            <span class="badge bg-dark">
                                {{ $grade->course->course_code }}
                            </span>
                        </td>

                        <td>{{ $grade->course->course_name }}</td>

                        <td>{{ $grade->academic_year }}</td>

                        <td>{{ $grade->semester }}</td>

                        <td>{{ $grade->score }}</td>

                        <td>

                            @php

                                $color = match($grade->grade){

                                    'A+','A' => 'success',
                                    'A-'     => 'primary',
                                    'B+'     => 'info',
                                    'B'      => 'secondary',
                                    'B-'     => 'warning',
                                    'C+','C','C-' => 'dark',
                                    'D'      => 'warning',
                                    default  => 'danger',

                                };

                            @endphp

                            <span class="badge bg-{{ $color }}">
                                {{ $grade->grade }}
                            </span>

                        </td>

                        <td>{{ number_format($grade->grade_point,2) }}</td>

{{-- Grade Status --}}
<td>

    @php
        $statusColor = match($grade->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            'pending'  => 'warning',
            default    => 'secondary',
        };
    @endphp

    <span class="badge bg-{{ $statusColor }}">
        {{ ucfirst($grade->status) }}
    </span>

</td>

{{-- Actions --}}
<td>

<td>

    @if(auth()->user()->isAdmin() || auth()->user()->isTeacher())

        <a href="{{ route('grades.edit', $grade->id) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>

    @endif

    @if(auth()->user()->isAdmin())

        <form action="{{ route('grades.destroy', $grade->id) }}"
              method="POST"
              class="d-inline">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Delete this grade?')">

                Delete

            </button>

        </form>

    @endif

</td>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="12" class="text-center">

                            No Grades Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection