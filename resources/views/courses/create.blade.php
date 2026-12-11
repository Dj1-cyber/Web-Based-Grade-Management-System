@extends('layouts.app')

@section('content')

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold text-warning">
        Add New Course
    </h2>

    <a href="{{ route('courses.index') }}"
       class="btn btn-secondary">
        Back to Courses
    </a>

</div>


{{-- Validation Errors --}}

@if ($errors->any())

    <div class="alert alert-danger">

        <strong>Please fix the following errors:</strong>

        <ul class="mb-0 mt-2">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<div class="card shadow-sm">

    <div class="card-header bg-warning text-dark">
        <strong>Course Information</strong>
    </div>


    <div class="card-body">

        <form action="{{ route('courses.store') }}"
              method="POST">

            @csrf


            {{-- Course Code --}}

            <div class="mb-3">

                <label for="course_code"
                       class="form-label fw-semibold">

                    Course Code

                </label>

                <input type="text"
                       id="course_code"
                       name="course_code"
                       value="{{ old('course_code') }}"
                       class="form-control @error('course_code') is-invalid @enderror"
                       placeholder="Example: CS101"
                       required>

                @error('course_code')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- Course Name --}}

            <div class="mb-3">

                <label for="course_name"
                       class="form-label fw-semibold">

                    Course Name

                </label>

                <input type="text"
                       id="course_name"
                       name="course_name"
                       value="{{ old('course_name') }}"
                       class="form-control @error('course_name') is-invalid @enderror"
                       placeholder="Example: Database Systems"
                       required>

                @error('course_name')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- Credit Hours --}}

            <div class="mb-4">

                <label for="credit_hours"
                       class="form-label fw-semibold">

                    Credit Hours

                </label>

                <input type="number"
                       id="credit_hours"
                       name="credit_hours"
                       value="{{ old('credit_hours') }}"
                       class="form-control @error('credit_hours') is-invalid @enderror"
                       min="1"
                       placeholder="Example: 3"
                       required>

                @error('credit_hours')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- Buttons --}}

            <div class="d-flex gap-2">

                <button type="submit"
                        class="btn btn-warning text-dark">

                    Save Course

                </button>


                <a href="{{ route('courses.index') }}"
                   class="btn btn-outline-secondary">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

</div>

@endsection
