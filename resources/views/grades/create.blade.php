@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-danger">
            Add New Grade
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


    {{-- ===========================
        SUCCESS MESSAGE
    ============================ --}}

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif


    {{-- ===========================
        ERROR MESSAGE
    ============================ --}}

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif


    {{-- ===========================
        VALIDATION ERRORS
    ============================ --}}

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


    {{-- ===========================
        GRADE FORM
    ============================ --}}

    <div class="card shadow">

        <div class="card-header bg-danger text-white">

            Grade Information

        </div>


        <div class="card-body">

            <form action="{{ route('grades.store') }}"
                  method="POST">

                @csrf


                <div class="row">


                    {{-- ===========================
                        COURSE
                    ============================ --}}

                    <div class="col-md-6 mb-3">

                        <label for="course_id"
                               class="form-label">

                            Course

                        </label>

                        <select name="course_id"
                                id="course_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- Select Course --
                            </option>

                            @foreach($courses as $course)

                                <option value="{{ $course->id }}"
                                    {{ (string) $selectedCourse === (string) $course->id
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


                    {{-- ===========================
                        STUDENT
                    ============================ --}}

                    <div class="col-md-6 mb-3">

                        <label for="student_id"
                               class="form-label">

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


                    {{-- ===========================
                        ACADEMIC YEAR
                    ============================ --}}

                    <div class="col-md-6 mb-3">

                        <label for="academic_year"
                               class="form-label">

                            Academic Year

                        </label>

                        <input
                            type="text"
                            name="academic_year"
                            id="academic_year"
                            class="form-control"
                            placeholder="Example: 2026"
                            value="{{ old('academic_year', date('Y')) }}"
                            required>

                    </div>


                    {{-- ===========================
                        SEMESTER
                    ============================ --}}

                    <div class="col-md-6 mb-3">

                        <label for="semester"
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
                                {{ old('semester') == 'Semester I'
                                    ? 'selected'
                                    : ''
                                }}>

                                Semester I

                            </option>

                            <option
                                value="Semester II"
                                {{ old('semester', 'Semester II') == 'Semester II'
                                    ? 'selected'
                                    : ''
                                }}>

                                Semester II

                            </option>

                            <option
                                value="Semester III"
                                {{ old('semester') == 'Semester III'
                                    ? 'selected'
                                    : ''
                                }}>

                                Semester III

                            </option>

                        </select>

                    </div>


                    {{-- ===========================
                        SCORE
                    ============================ --}}

                    <div class="col-md-6 mb-3">

                        <label for="score"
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
                            value="{{ old('score') }}"
                            required>

                    </div>


                </div>


                <hr>


                {{-- ===========================
                    BUTTONS
                ============================ --}}

                <button
                    type="submit"
                    class="btn btn-danger">

                    Save Grade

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



{{-- =====================================================
    STUDENT FILTER JAVASCRIPT
===================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const courseSelect =
        document.getElementById('course_id');

    const studentSelect =
        document.getElementById('student_id');


    if (!courseSelect || !studentSelect) {

        console.error(
            'Course or Student select not found.'
        );

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | Existing selected student
    |--------------------------------------------------------------------------
    */

    const oldStudentId =
        @json(old('student_id'));


    /*
    |--------------------------------------------------------------------------
    | Load students by course
    |--------------------------------------------------------------------------
    */

    function loadStudents(courseId) {

        studentSelect.innerHTML =
            '<option value="">Loading students...</option>';


        if (!courseId) {

            studentSelect.innerHTML =
                '<option value="">-- Select Course First --</option>';

            return;

        }


const academicYear =
    document.getElementById('academic_year').value;

const semester =
    document.getElementById('semester').value;


fetch(
    "{{ url('/grades/students') }}/" + courseId
    + "?academic_year="
    + encodeURIComponent(academicYear)
    + "&semester="
    + encodeURIComponent(semester),
    {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    }
)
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
                    'HTTP ' + response.status
                );

            }

            return response.json();

        })


        .then(students => {

            studentSelect.innerHTML =
                '<option value="">-- Select Student --</option>';


            if (!students.length) {

                studentSelect.innerHTML =
                    '<option value="">No students assigned to this course</option>';

                return;

            }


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
                | Restore old student after validation error
                |--------------------------------------------------------------------------
                */

                if (
                    oldStudentId &&
                    String(oldStudentId) ===
                    String(student.id)
                ) {

                    option.selected = true;

                }


                studentSelect.appendChild(option);

            });

        })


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
    | Course changed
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

    const academicYearSelect =
    document.getElementById('academic_year');

const semesterSelect =
    document.getElementById('semester');


if (academicYearSelect) {

    academicYearSelect.addEventListener(
        'change',
        function () {

            if (courseSelect.value) {

                loadStudents(
                    courseSelect.value
                );

            }

        }
    );

}


if (semesterSelect) {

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

}


    /*
    |--------------------------------------------------------------------------
    | Load students automatically if course
    | was already selected
    |--------------------------------------------------------------------------
    */

    if (courseSelect.value) {

        loadStudents(
            courseSelect.value
        );

    }

});

</script>

@endsection