@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold text-primary mb-1">
                <i class="bi bi-calculator me-2"></i>
                Student GPA Report
            </h3>

            <small class="text-muted">
                Academic Performance Report
            </small>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('students.gpa.pdf', $student->id) }}"
               class="btn btn-danger">
                <i class="bi bi-file-pdf me-1"></i>
                Download PDF
            </a>

            @if(auth()->user()->isStudent())

                <a href="{{ route('dashboard') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Dashboard
                </a>

            @else

                <a href="{{ route('students.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Students
                </a>

            @endif

        </div>

    </div>


    {{-- STUDENT INFORMATION --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">

        <div class="card-header bg-primary text-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-person-vcard me-2"></i>
                Student Information
            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <p>
                        <strong>Student ID:</strong>
                        {{ $student->student_id }}
                    </p>

                    <p>
                        <strong>Name:</strong>
                        {{ $student->name }}
                    </p>

                </div>

                <div class="col-md-6">

                    <p>
                        <strong>Email:</strong>
                        {{ $student->email }}
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        {{ $student->phone }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- COURSE RESULTS --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">

        <div class="card-header bg-success text-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-journal-check me-2"></i>
                Course Results
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover
                              align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Credit Hours</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>Grade Point</th>
                            <th>Quality Point</th>
                        </tr>

                    </thead>

                    <tbody>

                        @php
                            $totalCredits = 0;
                            $totalQualityPoints = 0;
                        @endphp

                        @forelse($grades as $grade)

                            @php
                                $credit = $grade->course->credit_hours;

                                $quality = $grade->grade_point * $credit;

                                $totalCredits += $credit;

                                $totalQualityPoints += $quality;
                            @endphp

                            <tr>

                                <td>
                                    {{ $grade->course->course_code }}
                                </td>

                                <td>
                                    {{ $grade->course->course_name }}
                                </td>

                                <td>
                                    {{ $credit }}
                                </td>

                                <td>
                                    {{ $grade->score }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $grade->grade }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($grade->grade_point, 2) }}
                                </td>

                                <td>
                                    {{ number_format($quality, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center py-4 text-muted">

                                    <i class="bi bi-journal-x fs-3 d-block mb-2"></i>

                                    No course results available.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot class="table-secondary">

                        <tr>

                            <th colspan="2">
                                Total
                            </th>

                            <th>
                                {{ $totalCredits }}
                            </th>

                            <th colspan="3"></th>

                            <th>
                                {{ number_format($totalQualityPoints, 2) }}
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>


    {{-- OVERALL GPA --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">

        <div class="card-header bg-dark text-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-award me-2"></i>
                Overall GPA
            </h5>

        </div>

        <div class="card-body text-center py-5">

            <h1 class="display-2 text-success fw-bold mb-0">

                {{ number_format($gpa, 2) }}

            </h1>

            <p class="text-muted mt-2 mb-0">
                Grade Point Average
            </p>

        </div>

    </div>


    {{-- GPA CALCULATION FORMULA --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">

        <div class="card-header bg-info text-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-calculator me-2"></i>
                GPA Calculation
            </h5>

        </div>

        <div class="card-body">

            <p>
                <strong>Formula:</strong>

                GPA = Total Quality Points ÷ Total Credit Hours
            </p>

            <h5 class="mt-3">

                {{ number_format($totalQualityPoints, 2) }}

                ÷

                {{ $totalCredits }}

                =

                <span class="text-success fw-bold">
                    {{ number_format($gpa, 2) }}
                </span>

            </h5>

        </div>

    </div>

</div>

@endsection