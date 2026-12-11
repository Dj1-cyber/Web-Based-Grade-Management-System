@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="text-primary fw-bold">
            Official Academic Transcript
        </h2>

        <div>

        <a href="{{ route('students.transcript.pdf', $student->id) }}"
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


    <!-- Grade Table -->

    <div class="card shadow mb-4">

        <div class="card-header bg-success text-white">

            Course Results

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                    <tr>

                        <th>Academic Year</th>

                        <th>Semester</th>

                        <th>Course</th>

                        <th>Credit Hours</th>

                        <th>Score</th>

                        <th>Grade</th>

                        <th>Grade Point</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($grades as $grade)

                    <tr>

                        <td>{{ $grade->academic_year }}</td>

                        <td>{{ $grade->semester }}</td>

                        <td>{{ $grade->course->course_name }}</td>

                        <td>{{ $grade->course->credit_hours }}</td>

                        <td>{{ $grade->score }}</td>

                        <td>{{ $grade->grade }}</td>

                        <td>{{ number_format($grade->grade_point,2) }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center">

                            No grades found.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- Semester Summary -->

    <div class="card shadow mb-4">

        <div class="card-header bg-dark text-white">

            Semester Summary

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Academic Year</th>

                        <th>Semester</th>

                        <th>Total Credits</th>

                        <th>Semester GPA</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($summary as $item)

                    <tr>

                        <td>{{ $item['academic_year'] }}</td>

                        <td>{{ $item['semester'] }}</td>

                        <td>{{ $item['credits'] }}</td>

                        <td>{{ number_format($item['gpa'],2) }}</td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>


    <!-- Final CGPA -->

    <div class="card shadow">

        <div class="card-header bg-warning">

            Final CGPA

        </div>

        <div class="card-body text-center">

            <h1 class="display-4 text-success">

                {{ number_format($cgpa,2) }}

            </h1>

        </div>

    </div>

</div>

@endsection