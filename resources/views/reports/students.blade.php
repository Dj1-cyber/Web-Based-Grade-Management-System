@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-primary">
                Student Report
            </h2>

            <p class="text-muted mb-0">
                University Grade Management System
            </p>

        </div>

        <div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary">

                ← Dashboard

            </a>

        </div>

    </div>


    <!-- Search -->

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('reports.students') }}">

                <div class="row">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search Student ID, Name, Email or Phone"
                            value="{{ $search }}">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>
    <div class="mb-3">

    <a href="{{ route('reports.students.pdf') }}"
       class="btn btn-danger">

        📄 Download PDF

    </a>

</div>



    <!-- Report Table -->

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                Student Report

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">

                    <tr>

                        <th>#</th>

                        <th>Student ID</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>CGPA</th>

                        <th width="220">

                            Action

                        </th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($students as $student)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $student->student_id }}

                            </td>

                            <td>

                                {{ $student->name }}

                            </td>

                            <td>

                                {{ $student->email }}

                            </td>

                            <td>

                                {{ $student->phone }}

                            </td>

                            <td>

                                <span class="badge bg-success">

                                    {{ number_format($student->calculateCGPA(),2) }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('students.transcript',$student->id) }}"
                                   class="btn btn-info btn-sm">

                                    Transcript

                                </a>

                                <a href="{{ route('students.cgpa',$student->id) }}"
                                   class="btn btn-success btn-sm">

                                    CGPA

                                </a>

                                <a href="{{ route('students.gpa',$student->id) }}"
                                   class="btn btn-primary btn-sm">

                                    GPA

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center text-danger">

                                No Student Found

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <div class="mt-3">

        {{ $students->links() }}

    </div>

</div>

@endsection