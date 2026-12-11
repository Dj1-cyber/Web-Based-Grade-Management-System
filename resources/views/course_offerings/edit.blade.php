@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

{{-- ============================================================
    HEADER
============================================================= --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold text-warning mb-1">
            Edit Course Offering
        </h2>

        <p class="text-muted mb-0">
            Update the course offering, section, teacher,
            and academic period.
        </p>
    </div>

    <div>
        <a href="{{ route('course-offerings.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

</div>


{{-- ============================================================
    VALIDATION ERRORS
============================================================= --}}
@if($errors->any())

    <div class="alert alert-danger">

        <strong>Please check the following:</strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


{{-- ============================================================
    COURSE OFFERING FORM
============================================================= --}}
<div class="card shadow-sm border-0">

    <div class="card-header bg-warning py-3">

        <strong>
            Edit Course Offering Information
        </strong>

    </div>


    <div class="card-body">

        <form action="{{ route('course-offerings.update', $courseOffering->id) }}"
              method="POST">

            @csrf

            @method('PUT')


            {{-- =================================================
                DEPARTMENT
            ================================================== --}}
            <div class="mb-3">

                <label for="department_id"
                       class="form-label fw-semibold">

                    Department

                </label>

                <select name="department_id"
                        id="department_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Department
                    </option>

                    @foreach($departments as $department)

                        <option value="{{ $department->id }}"
                            {{ old('department_id', $courseOffering->section->department_id) == $department->id ? 'selected' : '' }}>

                            {{ $department->name }}
                            ({{ $department->code }})

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- =================================================
                PROGRAM
            ================================================== --}}
            <div class="mb-3">

                <label for="program_id"
                       class="form-label fw-semibold">

                    Academic Program

                </label>

                <select name="program_id"
                        id="program_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Program
                    </option>

                    @foreach($programs as $program)

                        <option value="{{ $program->id }}"
                            {{ old('program_id', $courseOffering->section->program_id) == $program->id ? 'selected' : '' }}>

                            {{ $program->name }}
                            ({{ $program->code }})

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- =================================================
                SECTION
            ================================================== --}}
            <div class="mb-3">

                <label for="section_id"
                       class="form-label fw-semibold">

                    Section

                </label>

                <select name="section_id"
                        id="section_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Section
                    </option>

                    @foreach($sections as $section)

                        <option value="{{ $section->id }}"
                            {{ old('section_id', $courseOffering->section_id) == $section->id ? 'selected' : '' }}>

                            {{ $section->name }}
                            —
                            {{ $section->academic_year }}
                            —
                            {{ $section->semester }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- =================================================
                ACADEMIC PERIOD INFORMATION
            ================================================== --}}
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Academic Year
                    </label>

                    <input type="text"
                           id="academic_year"
                           class="form-control"
                           value="{{ old('academic_year', $courseOffering->academic_year) }}"
                           readonly>

                    <small class="text-muted">
                        Automatically taken from the selected section.
                    </small>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Semester
                    </label>

                    <input type="text"
                           id="semester"
                           class="form-control"
                           value="{{ old('semester', $courseOffering->semester) }}"
                           readonly>

                    <small class="text-muted">
                        Automatically taken from the selected section.
                    </small>

                </div>

            </div>


            {{-- =================================================
                COURSE
            ================================================== --}}
            <div class="mb-3">

                <label for="course_id"
                       class="form-label fw-semibold">

                    Course

                </label>

                <select name="course_id"
                        id="course_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Course
                    </option>

                    @foreach($courses as $course)

                        <option value="{{ $course->id }}"
                            {{ old('course_id', $courseOffering->course_id) == $course->id ? 'selected' : '' }}>

                            {{ $course->course_code }}
                            —
                            {{ $course->course_name }}
                            ({{ $course->credit_hours }} Credit Hours)

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- =================================================
                TEACHER
            ================================================== --}}
            <div class="mb-4">

                <label for="teacher_id"
                       class="form-label fw-semibold">

                    Teacher

                </label>

                <select name="teacher_id"
                        id="teacher_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Teacher
                    </option>

                    @foreach($teachers as $teacher)

                        <option value="{{ $teacher->id }}"
                            {{ old('teacher_id', $courseOffering->teacher_id) == $teacher->id ? 'selected' : '' }}>

                            {{ $teacher->name }}
                            ({{ $teacher->teacher_id }})

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- =================================================
                ACTION BUTTONS
            ================================================== --}}
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('course-offerings.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

                <button type="submit"
                        class="btn btn-warning">

                    Update Course Offering

                </button>

            </div>

        </form>

    </div>

</div>

</div>

{{-- ================================================================
JAVASCRIPT
================================================================ --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    console.log('EDIT COURSE OFFERING SCRIPT LOADED');

    const departmentSelect = document.getElementById('department_id');
    const programSelect = document.getElementById('program_id');
    const sectionSelect = document.getElementById('section_id');
    const courseSelect = document.getElementById('course_id');
    const teacherSelect = document.getElementById('teacher_id');

    const academicYearInput =
        document.getElementById('academic_year');

    const semesterInput =
        document.getElementById('semester');


    /*
    |--------------------------------------------------------------------------
    | Original Values
    |--------------------------------------------------------------------------
    */

    const originalProgramId =
        "{{ old('program_id', $courseOffering->section->program_id) }}";

    const originalSectionId =
        "{{ old('section_id', $courseOffering->section_id) }}";

    const originalTeacherId =
        "{{ old('teacher_id', $courseOffering->teacher_id) }}";


    /*
    |--------------------------------------------------------------------------
    | Department → Programs
    |--------------------------------------------------------------------------
    */

    departmentSelect.addEventListener('change', function () {

        const departmentId = this.value;

        console.log(
            'DEPARTMENT CHANGED:',
            departmentId
        );


        /*
        |--------------------------------------------------------------------------
        | Reset Program
        |--------------------------------------------------------------------------
        */

        programSelect.innerHTML =
            '<option value="">Loading programs...</option>';

        programSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | Reset Section
        |--------------------------------------------------------------------------
        */

        sectionSelect.innerHTML =
            '<option value="">Select Program First</option>';

        sectionSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | Reset Academic Period
        |--------------------------------------------------------------------------
        */

        academicYearInput.value = '';
        semesterInput.value = '';


        /*
        |--------------------------------------------------------------------------
        | Reset Teacher
        |--------------------------------------------------------------------------
        */

        teacherSelect.innerHTML =
            '<option value="">Select Course First</option>';

        teacherSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Department
        |--------------------------------------------------------------------------
        */

        if (!departmentId) {

            programSelect.innerHTML =
                '<option value="">Select Department First</option>';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Programs
        |--------------------------------------------------------------------------
        */

        fetch(
            "{{ url('/course-offerings/departments') }}/"
            + departmentId
            + "/programs"
        )

        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Failed to load programs.'
                );
            }

            return response.json();

        })

        .then(programs => {

            programSelect.innerHTML =
                '<option value="">Select Program</option>';


            /*
            |--------------------------------------------------------------------------
            | No Programs
            |--------------------------------------------------------------------------
            */

            if (programs.length === 0) {

                programSelect.innerHTML =
                    '<option value="">No programs found</option>';

                programSelect.disabled = true;

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Populate Programs
            |--------------------------------------------------------------------------
            */

            programs.forEach(program => {

                const option =
                    document.createElement('option');

                option.value = program.id;

                option.textContent =
                    program.name
                    + ' ('
                    + program.code
                    + ')';

                programSelect.appendChild(option);

            });


            programSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            programSelect.innerHTML =
                '<option value="">Unable to load programs</option>';

            programSelect.disabled = true;

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Program → Sections
    |--------------------------------------------------------------------------
    */

    programSelect.addEventListener('change', function () {

        const programId = this.value;

        console.log(
            'PROGRAM CHANGED:',
            programId
        );


        /*
        |--------------------------------------------------------------------------
        | Reset Section
        |--------------------------------------------------------------------------
        */

        sectionSelect.innerHTML =
            '<option value="">Loading sections...</option>';

        sectionSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | Reset Academic Period
        |--------------------------------------------------------------------------
        */

        academicYearInput.value = '';
        semesterInput.value = '';


        /*
        |--------------------------------------------------------------------------
        | Reset Teacher
        |--------------------------------------------------------------------------
        */

        teacherSelect.innerHTML =
            '<option value="">Select Course First</option>';

        teacherSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Program
        |--------------------------------------------------------------------------
        */

        if (!programId) {

            sectionSelect.innerHTML =
                '<option value="">Select Program First</option>';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Sections
        |--------------------------------------------------------------------------
        */

        fetch(
            "{{ url('/course-offerings/programs') }}/"
            + programId
            + "/sections"
        )

        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Failed to load sections.'
                );
            }

            return response.json();

        })

        .then(sections => {

            sectionSelect.innerHTML =
                '<option value="">Select Section</option>';


            /*
            |--------------------------------------------------------------------------
            | No Sections
            |--------------------------------------------------------------------------
            */

            if (sections.length === 0) {

                sectionSelect.innerHTML =
                    '<option value="">No sections found</option>';

                sectionSelect.disabled = true;

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Populate Sections
            |--------------------------------------------------------------------------
            */

            sections.forEach(section => {

                const option =
                    document.createElement('option');

                option.value = section.id;

                option.textContent =
                    section.name
                    + ' — '
                    + section.academic_year
                    + ' — '
                    + section.semester;

                option.dataset.academicYear =
                    section.academic_year;

                option.dataset.semester =
                    section.semester;

                sectionSelect.appendChild(option);

            });


            sectionSelect.disabled = false;

        })

        .catch(error => {

            console.error(error);

            sectionSelect.innerHTML =
                '<option value="">Unable to load sections</option>';

            sectionSelect.disabled = true;

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Section → Academic Year / Semester
    |--------------------------------------------------------------------------
    */

    sectionSelect.addEventListener('change', function () {

        const selectedOption =
            this.options[this.selectedIndex];


        if (!selectedOption || !selectedOption.value) {

            academicYearInput.value = '';
            semesterInput.value = '';

            return;
        }


        academicYearInput.value =
            selectedOption.dataset.academicYear || '';

        semesterInput.value =
            selectedOption.dataset.semester || '';


        console.log(
            'ACADEMIC YEAR:',
            academicYearInput.value
        );

        console.log(
            'SEMESTER:',
            semesterInput.value
        );

    });


    /*
    |--------------------------------------------------------------------------
    | Course → Assigned Teachers
    |--------------------------------------------------------------------------
    */

    courseSelect.addEventListener('change', function () {

        const courseId = this.value;

        console.log(
            'COURSE CHANGED:',
            courseId
        );


        /*
        |--------------------------------------------------------------------------
        | Reset Teacher
        |--------------------------------------------------------------------------
        */

        teacherSelect.innerHTML =
            '<option value="">Loading teachers...</option>';

        teacherSelect.disabled = true;


        /*
        |--------------------------------------------------------------------------
        | No Course
        |--------------------------------------------------------------------------
        */

        if (!courseId) {

            teacherSelect.innerHTML =
                '<option value="">Select Course First</option>';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Fetch Assigned Teachers
        |--------------------------------------------------------------------------
        */

        const teacherUrl =
            "{{ url('/course-offerings/courses') }}/"
            + courseId
            + "/teachers";


        console.log(
            'TEACHER URL:',
            teacherUrl
        );


        fetch(teacherUrl)

        .then(response => {

            if (!response.ok) {

                throw new Error(
                    'Failed to load teachers.'
                );

            }

            return response.json();

        })

        .then(teachers => {

            console.log(
                'ASSIGNED TEACHERS:',
                teachers
            );


            teacherSelect.innerHTML =
                '<option value="">Select Teacher</option>';


            /*
            |--------------------------------------------------------------------------
            | No Teachers
            |--------------------------------------------------------------------------
            */

            if (teachers.length === 0) {

                teacherSelect.innerHTML =
                    '<option value="">No Teachers Assigned</option>';

                teacherSelect.disabled = true;

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Populate Teachers
            |--------------------------------------------------------------------------
            */

            teachers.forEach(teacher => {

                const option =
                    document.createElement('option');

                option.value = teacher.id;

                option.textContent =
                    teacher.name
                    + ' ('
                    + teacher.teacher_id
                    + ')';

                teacherSelect.appendChild(option);

            });


            /*
            |--------------------------------------------------------------------------
            | Select Existing Teacher
            |--------------------------------------------------------------------------
            */

            const teacherExists =
                Array.from(
                    teacherSelect.options
                ).some(
                    option =>
                        option.value == originalTeacherId
                );


            if (teacherExists) {

                teacherSelect.value =
                    originalTeacherId;

            }


            /*
            |--------------------------------------------------------------------------
            | Enable Teacher
            |--------------------------------------------------------------------------
            */

            teacherSelect.disabled = false;


            console.log(
                'TEACHER DROPDOWN ENABLED:',
                !teacherSelect.disabled
            );

        })

        .catch(error => {

            console.error(error);

            teacherSelect.innerHTML =
                '<option value="">Unable to load teachers</option>';

            teacherSelect.disabled = true;

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Initial Edit State
    |--------------------------------------------------------------------------
    |
    | When Edit page opens, existing Department,
    | Program, Section and Teacher are already available.
    |
    | We therefore do NOT trigger Department change here.
    |
    */


    /*
    |--------------------------------------------------------------------------
    | Keep Existing Academic Period
    |--------------------------------------------------------------------------
    */

    academicYearInput.value =
        "{{ old('academic_year', $courseOffering->academic_year) }}";

    semesterInput.value =
        "{{ old('semester', $courseOffering->semester) }}";


    /*
    |--------------------------------------------------------------------------
    | Load Assigned Teachers For Existing Course
    |--------------------------------------------------------------------------
    */

    const existingCourseId =
        courseSelect.value;


    if (existingCourseId) {

        console.log(
            'LOADING EXISTING COURSE TEACHERS:',
            existingCourseId
        );

        courseSelect.dispatchEvent(
            new Event('change')
        );

    }

});
</script>

@endsection
