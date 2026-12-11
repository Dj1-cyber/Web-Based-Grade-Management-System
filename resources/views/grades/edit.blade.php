@extends('layouts.app')

@section('content')

<div class="container mt-4">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-warning">
            Edit Grade
        </h2>

        <div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary">

                Dashboard

            </a>

            <a href="{{ route('grades.index') }}"
               class="btn btn-danger">

                Grade List

            </a>

        </div>

    </div>


    {{-- =========================================================
        SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================================
        ERROR MESSAGE
    ========================================================== --}}

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif


    {{-- =========================================================
        VALIDATION ERRORS
    ========================================================== --}}

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
        GRADE FORM
    ========================================================== --}}

    <div class="card shadow">

        <div class="card-header bg-warning">

            <strong>
                Edit Grade Information
            </strong>

        </div>


        <div class="card-body">

            <form
                action="{{ route('grades.update', $grade->id) }}"
                method="POST">

                @csrf

                @method('PUT')


                <div class="row">


                    {{-- =================================================
                        COURSE
                    ================================================== --}}

                    <div class="col-md-6 mb-3">

                        <label
                            for="course_id"
                            class="form-label">

                            Course

                        </label>


                        <select
                            name="course_id"
                            id="course_id"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Course --
                            </option>


                            @foreach($courses as $course)

                                <option
                                    value="{{ $course->id }}"
                                    {{ (string) old('course_id', $grade->course_id) === (string) $course->id
                                        ? 'selected'
                                        : ''
                                    }}>

                                    {{ $course->course_code }}
                                    -
                                    {{ $course->course_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- =================================================
                        STUDENT
                    ================================================== --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Student
                            </label>

                            <select name="student_id"
                                    id="student_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Select Course First --
                                </option>

                            </select>

                        </div>


                    {{-- =================================================
                        ACADEMIC YEAR
                    ================================================== --}}

                    <div class="col-md-6 mb-3">

                        <label
                            for="academic_year"
                            class="form-label">

                            Academic Year

                        </label>


                        <input
                            type="text"
                            name="academic_year"
                            id="academic_year"
                            class="form-control"
                            value="{{ old('academic_year', $grade->academic_year) }}"
                            required>

                    </div>


                    {{-- =================================================
                        SEMESTER
                    ================================================== --}}

                    <div class="col-md-6 mb-3">

                        <label
                            for="semester"
                            class="form-label">

                            Semester

                        </label>


                        <select
                            name="semester"
                            id="semester"
                            class="form-select"
                            required>


                            <option value="">
                                -- Select Semester --
                            </option>


                            <option
                                value="Semester I"
                                {{ old('semester', $grade->semester) == 'Semester I'
                                    ? 'selected'
                                    : ''
                                }}>

                                Semester I

                            </option>


                            <option
                                value="Semester II"
                                {{ old('semester', $grade->semester) == 'Semester II'
                                    ? 'selected'
                                    : ''
                                }}>

                                Semester II

                            </option>


                            <option
                                value="Semester III"
                                {{ old('semester', $grade->semester) == 'Semester III'
                                    ? 'selected'
                                    : ''
                                }}>

                                Semester III

                            </option>

                        </select>

                    </div>


                    {{-- =================================================
                        SCORE
                    ================================================== --}}

                    <div class="col-md-6 mb-3">

                        <label
                            for="score"
                            class="form-label">

                            Score

                        </label>


                        <input
                            type="number"
                            name="score"
                            id="score"
                            class="form-control"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('score', $grade->score) }}"
                            required>

                    </div>

                </div>


                <hr>


                {{-- =================================================
                    BUTTONS
                ================================================== --}}

                <button
                    type="submit"
                    class="btn btn-warning">

                    Update Grade

                </button>


                <a
                    href="{{ route('grades.index') }}"
                    class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>


{{-- =============================================================
    STUDENT FILTER JAVASCRIPT
============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const courseSelect =
        document.getElementById('course_id');

    const studentSelect =
        document.getElementById('student_id');

    const academicYearInput =
        document.getElementById('academic_year');

    const semesterSelect =
        document.getElementById('semester');


    /*
    |--------------------------------------------------------------------------
    | Existing Student
    |--------------------------------------------------------------------------
    |
    | This is important when editing an existing grade.
    |
    */

    const existingStudentId =
        @json(old('student_id', $grade->student_id));


    /*
    |--------------------------------------------------------------------------
    | Load Students
    |--------------------------------------------------------------------------
    */

    function loadStudents(courseId) {


        /*
        |--------------------------------------------------------------------------
        | Get Academic Year
        |--------------------------------------------------------------------------
        */

        const academicYear =
            academicYearInput
                ? academicYearInput.value
                : '';


        /*
        |--------------------------------------------------------------------------
        | Get Semester
        |--------------------------------------------------------------------------
        */

        const semester =
            semesterSelect
                ? semesterSelect.value
                : '';


        /*
        |--------------------------------------------------------------------------
        | Loading Message
        |--------------------------------------------------------------------------
        */

        studentSelect.innerHTML =
            '<option value="">Loading students...</option>';


        /*
        |--------------------------------------------------------------------------
        | Course Validation
        |--------------------------------------------------------------------------
        */

        if (!courseId) {

            studentSelect.innerHTML =
                '<option value="">-- Select Course First --</option>';

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Academic Year Validation
        |--------------------------------------------------------------------------
        */

        if (!academicYear) {

            studentSelect.innerHTML =
                '<option value="">-- Enter Academic Year First --</option>';

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Semester Validation
        |--------------------------------------------------------------------------
        */

        if (!semester) {

            studentSelect.innerHTML =
                '<option value="">-- Select Semester First --</option>';

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | API Request
        |--------------------------------------------------------------------------
        */

        fetch(
            "{{ url('/grades/students') }}/" +
            courseId +
            "?academic_year=" +
            encodeURIComponent(academicYear) +
            "&semester=" +
            encodeURIComponent(semester),
            {

                headers: {

                    'Accept':
                        'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest'

                }

            }
        )


        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        .then(async response => {

            if (!response.ok) {

                const text =
                    await response.text();

                console.error(
                    'Student API Error:',
                    response.status,
                    text
                );

                throw new Error(
                    'HTTP ' +
                    response.status
                );

            }


            return response.json();

        })


        /*
        |--------------------------------------------------------------------------
        | Students
        |--------------------------------------------------------------------------
        */

        .then(students => {


            studentSelect.innerHTML =
                '<option value="">-- Select Student --</option>';


            /*
            |--------------------------------------------------------------------------
            | No Students
            |--------------------------------------------------------------------------
            */

            if (!students.length) {

                studentSelect.innerHTML =
                    '<option value="">No students enrolled in this course for the selected academic period</option>';

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Add Students
            |--------------------------------------------------------------------------
            */

            students.forEach(student => {


                const option =
                    document.createElement('option');


                option.value =
                    student.id;


                option.textContent =
                    student.student_id +
                    ' - ' +
                    student.name;


                /*
                |--------------------------------------------------------------------------
                | Select Existing Student
                |--------------------------------------------------------------------------
                */

                if (
                    existingStudentId &&
                    String(existingStudentId) ===
                    String(student.id)
                ) {

                    option.selected =
                        true;

                }


                studentSelect.appendChild(
                    option
                );

            });

        })


        /*
        |--------------------------------------------------------------------------
        | Error
        |--------------------------------------------------------------------------
        */

        .catch(error => {

            console.error(
                'Error loading students:',
                error
            );


            studentSelect.innerHTML =
                '<option value="">Error loading students</option>';

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Course Changed
    |--------------------------------------------------------------------------
    */

    courseSelect.addEventListener(
        'change',
        function () {

            loadStudents(
                this.value
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Academic Year Changed
    |--------------------------------------------------------------------------
    */

    academicYearInput.addEventListener(
        'change',
        function () {

            if (courseSelect.value) {

                loadStudents(
                    courseSelect.value
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Semester Changed
    |--------------------------------------------------------------------------
    */

    semesterSelect.addEventListener(
        'change',
        function () {

            if (courseSelect.value) {

                loadStudents(
                    courseSelect.value
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Initial Load
    |--------------------------------------------------------------------------
    |
    | When Edit page opens, automatically load students
    | belonging to:
    |
    | Course
    | Academic Year
    | Semester
    |
    */

    if (courseSelect.value) {

        loadStudents(
            courseSelect.value
        );

    }

});

</script>

@endsection