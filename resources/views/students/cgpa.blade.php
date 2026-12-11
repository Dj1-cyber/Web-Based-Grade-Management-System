@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="text-primary fw-bold">
        Student CGPA Report
    </h2>

    <div>

        <a href="{{ route('students.cgpa.pdf', $student->id) }}"
           class="btn btn-danger"
           target="_blank">
            Download PDF
        </a>

        @if(auth()->user()->isStudent())

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary">
                ← Back to Dashboard
            </a>

        @else

            <a href="{{ route('students.index') }}"
               class="btn btn-secondary">
                ← Back to Students
            </a>

        @endif

    </div>

</div>
    </div>


    <!-- Student Information -->

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            Student Information
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
                    <p><strong>Name:</strong> {{ $student->name }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                    <p><strong>Phone:</strong> {{ $student->phone }}</p>
                </div>

            </div>

        </div>

    </div>


    <!-- CGPA -->

    <div class="card shadow mb-4">

        <div class="card-header bg-success text-white">
            Overall CGPA
        </div>

        <div class="card-body text-center">

            <h1 class="display-3 text-success fw-bold">
                {{ number_format($cgpa, 2) }}
            </h1>

        </div>

    </div>


    <!-- Semester Summary -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Semester Summary
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                    <tr>
                        <th>Academic Year</th>
                        <th>Semester</th>
                        <th>Total Credits</th>
                        <th>Semester GPA</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($summary as $item)

                    <tr>

                        <td>{{ $item['academic_year'] }}</td>

                        <td>{{ $item['semester'] }}</td>

                        <td>{{ $item['credits'] }}</td>

                        <td>{{ number_format($item['gpa'],2) }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center text-muted">
                            No semester records found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection